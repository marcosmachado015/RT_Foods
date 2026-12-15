<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\StaffMember;
use App\Models\StaffPayment;
use App\Models\StaffWorkDay;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('busca'));
        $type   = $request->query('tipo');
        $status = $request->query('status', 'ativos');

        $members = StaffMember::query()
            ->withCount(['workDays as pending_days' => fn ($q) => $q->whereNull('staff_payment_id')])
            ->withSum(['workDays as pending_amount' => fn ($q) => $q->whereNull('staff_payment_id')], 'amount')
            ->withCount('pendingDeliveries as pending_deliveries')
            ->withSum('pendingDeliveries as pending_delivery_amount', 'delivery_fee')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('role', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($status === 'ativos', fn ($query) => $query->where('active', true))
            ->when($status === 'inativos', fn ($query) => $query->where('active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $monthStart = now()->startOfMonth();

        return view('equipe.index', [
            'members' => $members,
            'types'   => StaffMember::TYPES,
            'filters' => compact('search', 'type', 'status'),
            'summary' => [
                'active'        => StaffMember::where('active', true)->count(),
                'freelancers'   => StaffMember::where('active', true)->where('type', 'freelancer')->count(),
                'days_month'    => StaffWorkDay::whereBetween('work_date', [$monthStart, now()->endOfMonth()])->count(),
                'pending_total' => (float) StaffWorkDay::whereNull('staff_payment_id')->sum('amount')
                    + (float) \App\Models\Order::query()
                        ->whereIn('courier_id', StaffMember::where('pay_type', 'entrega')->select('id'))
                        ->where('type', 'delivery')
                        ->whereIn('status', ['entrega', 'concluido'])
                        ->whereNull('courier_payment_id')
                        ->sum('delivery_fee'),
                'paid_month'    => (float) StaffPayment::whereBetween('paid_at', [$monthStart, now()->endOfMonth()])->sum('amount'),
            ],
        ]);
    }

    public function create()
    {
        return view('equipe.form', [
            'member'   => new StaffMember(['active' => true, 'type' => 'freelancer', 'pay_type' => 'diaria']),
            'types'    => StaffMember::TYPES,
            'roles'    => StaffMember::ROLES,
            'payTypes' => StaffMember::PAY_TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $member = StaffMember::create($this->validated($request));

        return redirect()
            ->route('equipe.show', $member)
            ->with('success', "{$member->name} cadastrado(a) com sucesso! Agora você já pode lançar os dias trabalhados.");
    }

    /**
     * Ficha do colaborador: dias trabalhados no mês, valor pendente e pagamentos.
     */
    public function show(Request $request, StaffMember $membro)
    {
        // Mês selecionado (?mes=2026-12). Padrão: mês atual.
        try {
            $month = Carbon::createFromFormat('!Y-m', (string) $request->query('mes', now()->format('Y-m')))->startOfMonth();
        } catch (\Throwable) {
            $month = now()->startOfMonth();
        }

        $monthDays = $membro->workDays()
            ->with('payment')
            ->whereBetween('work_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderByDesc('work_date')
            ->get();

        $pending = $membro->pendingWorkDays()->orderBy('work_date')->get();

        $payments = $membro->payments()
            ->with('user')
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        // Motoboy por entrega: entregas ainda não pagas
        $pendingDeliveries = $membro->pendingDeliveries()
            ->orderBy('created_at')
            ->get(['id', 'created_at', 'delivery_fee']);

        return view('equipe.show', [
            'pendingDeliveries' => $pendingDeliveries,
            'member'    => $membro,
            'month'     => $month,
            'monthDays' => $monthDays,
            'pending'   => $pending,
            'payments'  => $payments,
            'methods'   => StaffPayment::METHODS,
        ]);
    }

    public function edit(StaffMember $membro)
    {
        return view('equipe.form', [
            'member'   => $membro,
            'types'    => StaffMember::TYPES,
            'roles'    => StaffMember::ROLES,
            'payTypes' => StaffMember::PAY_TYPES,
        ]);
    }

    public function update(Request $request, StaffMember $membro)
    {
        $membro->update($this->validated($request));

        return redirect()
            ->route('equipe.show', $membro)
            ->with('success', 'Cadastro atualizado com sucesso!');
    }

    public function destroy(StaffMember $membro)
    {
        // Quem já tem dias lançados não é excluído, para não perder o histórico de pagamentos
        if ($membro->workDays()->exists()) {
            return back()->with('error', 'Este colaborador já tem dias lançados. Marque-o como inativo em vez de excluir.');
        }

        $membro->delete();

        return redirect()
            ->route('equipe.index')
            ->with('success', 'Colaborador excluído.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'type'       => ['required', Rule::in(array_keys(StaffMember::TYPES))],
            'role'       => ['required', 'string', 'max:60'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'document'   => ['nullable', 'string', 'max:20'],
            'pix_key'    => ['nullable', 'string', 'max:255'],
            'pay_type'   => ['required', Rule::in(array_keys(StaffMember::PAY_TYPES))],
            'daily_rate' => ['nullable', 'required_if:pay_type,diaria', 'numeric', 'min:0', 'max:99999'],
            'started_at' => ['nullable', 'date'],
            'notes'      => ['nullable', 'string', 'max:2000'],
        ], $this->messages(), $this->attributes());

        $data['active'] = $request->boolean('active');
        $data['is_courier'] = $request->boolean('is_courier');
        $data['daily_rate'] = $data['daily_rate'] ?? 0;

        // Quem recebe por entrega precisa aparecer na lista de motoboys
        if ($data['pay_type'] === 'entrega') {
            $data['is_courier'] = true;
        }

        return $data;
    }
}
