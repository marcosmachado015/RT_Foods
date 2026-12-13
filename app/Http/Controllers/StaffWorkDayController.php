<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\StaffMember;
use App\Models\StaffWorkDay;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StaffWorkDayController extends Controller
{
    use ValidatesInPortuguese;

    /**
     * Lança um dia trabalhado, ou um intervalo de dias (data inicial + data final).
     * Dias que já estavam lançados são ignorados.
     */
    public function store(Request $request, StaffMember $membro)
    {
        $data = $request->validate([
            'work_date'     => ['required', 'date', 'before_or_equal:today'],
            'work_date_end' => ['nullable', 'date', 'after_or_equal:work_date', 'before_or_equal:today'],
            'amount'        => ['required', 'numeric', 'min:0', 'max:99999'],
            'notes'         => ['nullable', 'string', 'max:255'],
        ], $this->messages(), $this->attributes());

        $start = Carbon::parse($data['work_date']);
        $end   = Carbon::parse($data['work_date_end'] ?? $data['work_date']);

        if ($start->diffInDays($end) > 30) {
            return back()->withInput()->with('error', 'Lance no máximo 31 dias de uma vez.');
        }

        $existing = $membro->workDays()
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->pluck('work_date')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->all();

        $created = 0;

        foreach (CarbonPeriod::create($start, $end) as $date) {
            if (in_array($date->toDateString(), $existing, true)) {
                continue;
            }

            $membro->workDays()->create([
                'work_date' => $date->toDateString(),
                'amount'    => $data['amount'],
                'notes'     => $data['notes'] ?? null,
            ]);

            $created++;
        }

        $skipped = count($existing);

        if ($created === 0) {
            return back()->withInput()->with('error', 'Esse(s) dia(s) já estava(m) lançado(s).');
        }

        $message = $created === 1 ? '1 dia lançado.' : "{$created} dias lançados.";

        if ($skipped > 0) {
            $message .= " {$skipped} já existia(m) e foi(ram) ignorado(s).";
        }

        return redirect()
            ->route('equipe.show', [$membro, 'mes' => $end->format('Y-m')])
            ->with('success', $message);
    }

    public function destroy(StaffMember $membro, StaffWorkDay $dia)
    {
        abort_unless((int) $dia->staff_member_id === (int) $membro->id, 404);

        if ($dia->isPaid()) {
            return back()->with('error', 'Este dia já foi pago. Estorne o pagamento antes de remover.');
        }

        $dia->delete();

        return back()->with('success', 'Dia removido.');
    }
}
