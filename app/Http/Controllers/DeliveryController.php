<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Order;
use App\Models\StaffMember;
use App\Models\StaffPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Entregas por motoboy: quantas entregas cada um fez no período e quanto recebe
 * (a soma das taxas de entrega dos pedidos que levou).
 */
class DeliveryController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        [$from, $to] = $this->period($request);
        $courierId = $request->integer('motoboy') ?: null;

        $orders = $this->deliveries($from, $to)
            ->when($courierId, fn ($q) => $q->where('courier_id', $courierId))
            ->with('courier')
            ->orderBy('created_at')
            ->get(['id', 'courier_id', 'courier_payment_id', 'customer_name', 'address', 'delivery_fee', 'total', 'status', 'created_at']);

        // Um bloco por motoboy
        $rows = $orders->groupBy('courier_id')->map(function ($list) {
            $courier = $list->first()->courier;
            $pending = $list->whereNull('courier_payment_id');

            return [
                'courier'       => $courier,
                'orders'        => $list,
                'count'         => $list->count(),
                'fees'          => (float) $list->sum('delivery_fee'),
                'paid'          => (float) $list->whereNotNull('courier_payment_id')->sum('delivery_fee'),
                'pending'       => (float) $pending->sum('delivery_fee'),
                'pending_count' => $pending->count(),
                'per_delivery'  => $courier?->isPaidPerDelivery() ?? false,
            ];
        })->sortByDesc('count')->values();

        return view('entregas.index', [
            'rows'     => $rows,
            'from'     => $from,
            'to'       => $to,
            'courierId' => $courierId,
            'couriers' => StaffMember::where('is_courier', true)->orderBy('name')->get(['id', 'name', 'active']),
            'methods'  => StaffPayment::METHODS,
            'summary'  => [
                'count'   => $orders->count(),
                'fees'    => (float) $orders->sum('delivery_fee'),
                'pending' => (float) $rows->where('per_delivery', true)->sum('pending'),
                'couriers' => $rows->count(),
            ],
        ]);
    }

    /**
     * Paga ao motoboy as entregas pendentes do período (soma das taxas de entrega).
     */
    public function pay(Request $request)
    {
        $data = $request->validate([
            'courier_id' => ['required', 'integer', Rule::exists('staff_members', 'id')],
            'from'       => ['required', 'date'],
            'to'         => ['required', 'date', 'after_or_equal:from'],
            'paid_at'    => ['required', 'date', 'before_or_equal:today'],
            'method'     => ['required', Rule::in(array_keys(StaffPayment::METHODS))],
        ], $this->messages(), $this->attributes() + ['courier_id' => 'o motoboy', 'from' => 'a data inicial', 'to' => 'a data final']);

        $courier = StaffMember::findOrFail($data['courier_id']);

        $payment = DB::transaction(function () use ($courier, $data, $request) {
            $orders = $this->deliveries(Carbon::parse($data['from']), Carbon::parse($data['to']))
                ->where('courier_id', $courier->id)
                ->whereNull('courier_payment_id')
                ->orderBy('created_at')
                ->lockForUpdate()
                ->get(['id', 'delivery_fee', 'created_at']);

            if ($orders->isEmpty()) {
                return null;
            }

            $payment = StaffPayment::create([
                'staff_member_id'  => $courier->id,
                'user_id'          => $request->user()->id,
                'paid_at'          => $data['paid_at'],
                'period_start'     => $orders->first()->created_at->toDateString(),
                'period_end'       => $orders->last()->created_at->toDateString(),
                'days_count'       => $orders->map(fn ($o) => $o->created_at->toDateString())->unique()->count(),
                'deliveries_count' => $orders->count(),
                'amount'           => round((float) $orders->sum('delivery_fee'), 2),
                'method'           => $data['method'],
                'notes'            => 'Pagamento por entrega',
            ]);

            Order::whereIn('id', $orders->pluck('id'))->update(['courier_payment_id' => $payment->id]);

            return $payment;
        });

        if (! $payment) {
            return back()->with('error', "{$courier->name} não tem entregas pendentes nesse período.");
        }

        $valor = 'R$ ' . number_format((float) $payment->amount, 2, ',', '.');

        return back()->with('success', "Pagamento de {$valor} para {$courier->name} registrado ({$payment->deliveries_count} entrega(s)).");
    }

    /**
     * Entregas válidas: pedidos delivery que saíram com motoboy (em entrega ou concluídos).
     */
    private function deliveries(Carbon $from, Carbon $to)
    {
        return Order::query()
            ->where('type', 'delivery')
            ->whereNotNull('courier_id')
            ->whereIn('status', ['entrega', 'concluido'])
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);
    }

    /**
     * Período do filtro: ?data=AAAA-MM-DD (um dia) ou ?de=...&ate=... (padrão: hoje).
     */
    private function period(Request $request): array
    {
        try {
            if ($request->filled('de') || $request->filled('ate')) {
                $from = Carbon::parse((string) $request->query('de', $request->query('ate')));
                $to = Carbon::parse((string) $request->query('ate', $request->query('de')));
            } else {
                $from = $to = Carbon::parse((string) $request->query('data', now()->toDateString()));
            }
        } catch (\Throwable) {
            $from = $to = now();
        }

        return $from->lte($to) ? [$from->copy(), $to->copy()] : [$to->copy(), $from->copy()];
    }
}
