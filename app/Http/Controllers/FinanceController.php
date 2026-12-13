<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\CashEntry;
use App\Services\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class FinanceController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        $period = $request->query('periodo') === 'mes' ? 'mes' : 'dia';

        try {
            $date = $period === 'mes'
                ? Carbon::createFromFormat('!Y-m', (string) $request->query('mes', now()->format('Y-m')))->startOfMonth()
                : Carbon::parse((string) $request->query('data', now()->toDateString()));
        } catch (\Throwable) {
            $date = now();
        }

        $flow = $period === 'mes' ? CashFlow::month($date) : CashFlow::day($date);

        // Navegação anterior / próximo
        $prev = $period === 'mes'
            ? ['periodo' => 'mes', 'mes' => $date->copy()->subMonthNoOverflow()->format('Y-m')]
            : ['periodo' => 'dia', 'data' => $date->copy()->subDay()->toDateString()];

        $next = $period === 'mes'
            ? ['periodo' => 'mes', 'mes' => $date->copy()->addMonthNoOverflow()->format('Y-m')]
            : ['periodo' => 'dia', 'data' => $date->copy()->addDay()->toDateString()];

        $isCurrent = $period === 'mes' ? $date->isSameMonth(now()) : $date->isToday();

        return view('financeiro.index', [
            'period'     => $period,
            'date'       => $date,
            'prev'       => $prev,
            'next'       => $isCurrent ? null : $next,
            'totals'     => $flow->totals(),
            'drawer'     => $flow->cashDrawer(),
            'byMethod'   => $flow->incomeByMethod(),
            'byCategory' => $flow->expensesByCategory(),
            'daily'      => $period === 'mes' ? $flow->daily() : null,
            'statement'  => $flow->statement(),
            'outCategories' => CashEntry::OUT_CATEGORIES,
            'inCategories'  => CashEntry::IN_CATEGORIES,
            'methods'       => CashEntry::METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $type = $request->input('type') === 'in' ? 'in' : 'out';
        $categories = $type === 'in' ? CashEntry::IN_CATEGORIES : CashEntry::OUT_CATEGORIES;

        $data = $request->validate([
            'type'           => ['required', Rule::in(['in', 'out'])],
            'category'       => ['required', Rule::in(array_keys($categories))],
            'description'    => ['required', 'string', 'max:150'],
            'amount'         => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'date'           => ['required', 'date'],
            'payment_method' => ['nullable', Rule::in(array_keys(CashEntry::METHODS))],
        ], $this->messages(), array_merge($this->attributes(), [
            'description'    => 'a descrição',
            'amount'         => 'o valor',
            'date'           => 'a data',
            'category'       => 'a categoria',
            'payment_method' => 'a forma de pagamento',
        ]));

        $entry = CashEntry::create($data + ['user_id' => $request->user()->id]);

        $valor = 'R$ ' . number_format((float) $entry->amount, 2, ',', '.');

        return back()->with('success', ($type === 'in' ? 'Entrada' : 'Saída') . " de {$valor} lançada.");
    }

    public function destroy(CashEntry $lancamento)
    {
        $lancamento->delete();

        return back()->with('success', 'Lançamento excluído.');
    }
}
