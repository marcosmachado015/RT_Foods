<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\StaffMember;
use App\Models\StaffPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StaffPaymentController extends Controller
{
    use ValidatesInPortuguese;

    /**
     * Paga todos os dias pendentes até a data informada.
     */
    public function store(Request $request, StaffMember $membro)
    {
        $data = $request->validate([
            'until'   => ['required', 'date'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'method'  => ['required', Rule::in(array_keys(StaffPayment::METHODS))],
            'notes'   => ['nullable', 'string', 'max:255'],
        ], $this->messages(), $this->attributes());

        $payment = DB::transaction(function () use ($membro, $data, $request) {
            $days = $membro->pendingWorkDays()
                ->where('work_date', '<=', $data['until'])
                ->orderBy('work_date')
                ->lockForUpdate()
                ->get();

            if ($days->isEmpty()) {
                return null;
            }

            $payment = $membro->payments()->create([
                'user_id'      => $request->user()->id,
                'paid_at'      => $data['paid_at'],
                'period_start' => $days->first()->work_date,
                'period_end'   => $days->last()->work_date,
                'days_count'   => $days->count(),
                'amount'       => $days->sum('amount'),
                'method'       => $data['method'],
                'notes'        => $data['notes'] ?? null,
            ]);

            $membro->workDays()
                ->whereIn('id', $days->pluck('id'))
                ->update(['staff_payment_id' => $payment->id]);

            return $payment;
        });

        if (! $payment) {
            return back()->with('error', 'Não há dias pendentes até a data informada.');
        }

        $valor = 'R$ ' . number_format((float) $payment->amount, 2, ',', '.');

        return back()->with('success', "Pagamento de {$valor} registrado ({$payment->days_count} dia(s)).");
    }

    /**
     * Estorna um pagamento: os dias voltam a ficar pendentes.
     */
    public function destroy(StaffMember $membro, StaffPayment $pagamento)
    {
        abort_unless((int) $pagamento->staff_member_id === (int) $membro->id, 404);

        DB::transaction(function () use ($pagamento) {
            $pagamento->workDays()->update(['staff_payment_id' => null]);
            $pagamento->deliveries()->update(['courier_payment_id' => null]);
            $pagamento->delete();
        });

        return back()->with('success', 'Pagamento estornado. Os dias/entregas voltaram para "a pagar".');
    }
}
