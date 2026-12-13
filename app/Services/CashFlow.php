<?php

namespace App\Services;

use App\Models\CashEntry;
use App\Models\Order;
use App\Models\StaffPayment;
use App\Models\StockItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Fluxo de caixa de um período.
 *
 * Entradas: vendas (pedidos não cancelados) + lançamentos manuais de entrada.
 * Saídas:   lançamentos manuais de saída + pagamentos da equipe + compras de estoque.
 */
class CashFlow
{
    public Carbon $start;
    public Carbon $end;

    public function __construct(Carbon $start, Carbon $end)
    {
        $this->start = $start->copy()->startOfDay();
        $this->end   = $end->copy()->endOfDay();
    }

    public static function day(Carbon $date): self
    {
        return new self($date, $date);
    }

    public static function month(Carbon $date): self
    {
        return new self($date->copy()->startOfMonth(), $date->copy()->endOfMonth());
    }

    public static function year(int $year): self
    {
        return new self(Carbon::create($year)->startOfYear(), Carbon::create($year)->endOfYear());
    }

    /*
    |--------------------------------------------------------------------------
    | Consultas base
    |--------------------------------------------------------------------------
    */

    private function dates(): array
    {
        return [$this->start->toDateString(), $this->end->toDateString()];
    }

    private function orders()
    {
        return Order::query()
            ->where('status', '!=', 'cancelado')
            ->whereBetween('created_at', [$this->start, $this->end]);
    }

    private function entries()
    {
        return CashEntry::query()->whereBetween('date', $this->dates());
    }

    private function staffPayments()
    {
        return StaffPayment::query()->whereBetween('paid_at', $this->dates());
    }

    private function stockPurchases()
    {
        return StockItem::query()->whereBetween('entry_date', $this->dates());
    }

    /*
    |--------------------------------------------------------------------------
    | Totais por dia
    |--------------------------------------------------------------------------
    */

    /**
     * ['2026-12-01' => ['in' => 0.0, 'out' => 0.0], ...] com todos os dias do período.
     */
    public function daily(): array
    {
        $days = [];

        for ($d = $this->start->copy(); $d->lte($this->end); $d->addDay()) {
            $days[$d->toDateString()] = ['in' => 0.0, 'out' => 0.0];
        }

        $add = function ($rows, string $type) use (&$days) {
            foreach ($rows as $row) {
                $key = substr((string) $row->d, 0, 10);
                if (isset($days[$key])) {
                    $days[$key][$type] += (float) $row->t;
                }
            }
        };

        $add($this->orders()->toBase()
            ->selectRaw('DATE(created_at) as d, SUM(total) as t')
            ->groupByRaw('DATE(created_at)')->get(), 'in');

        foreach (['in', 'out'] as $type) {
            $add($this->entries()->where('type', $type)->toBase()
                ->selectRaw('date as d, SUM(amount) as t')
                ->groupBy('date')->get(), $type);
        }

        $add($this->staffPayments()->toBase()
            ->selectRaw('paid_at as d, SUM(amount) as t')
            ->groupBy('paid_at')->get(), 'out');

        $add($this->stockPurchases()->toBase()
            ->selectRaw('entry_date as d, SUM(quantity * unit_price) as t')
            ->groupBy('entry_date')->get(), 'out');

        return $days;
    }

    /**
     * Agrupa os totais diários por mês: ['2026-01' => ['in' => .., 'out' => ..], ...]
     */
    public function monthly(): array
    {
        $months = [];

        foreach ($this->daily() as $day => $values) {
            $key = substr($day, 0, 7);
            $months[$key] ??= ['in' => 0.0, 'out' => 0.0];
            $months[$key]['in']  += $values['in'];
            $months[$key]['out'] += $values['out'];
        }

        return $months;
    }

    public function totals(): array
    {
        $in  = (float) $this->orders()->sum('total') + (float) $this->entries()->where('type', 'in')->sum('amount');
        $out = (float) $this->entries()->where('type', 'out')->sum('amount')
             + (float) $this->staffPayments()->sum('amount')
             + (float) $this->stockPurchases()->toBase()->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as t')->value('t');

        return [
            'in'      => round($in, 2),
            'out'     => round($out, 2),
            'balance' => round($in - $out, 2),
            'sales'   => (float) $this->orders()->sum('total'),
            'orders'  => $this->orders()->count(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Detalhamentos
    |--------------------------------------------------------------------------
    */

    /**
     * Entradas por forma de pagamento: ['PIX' => 1200.0, 'Dinheiro' => 300.0, ...]
     */
    public function incomeByMethod(): array
    {
        $labels = CashEntry::METHODS + Order::PAYMENTS;
        $result = [];

        $rows = $this->orders()->toBase()
            ->selectRaw('payment_method as m, SUM(total) as t')->groupBy('payment_method')->get()
            ->concat($this->entries()->where('type', 'in')->toBase()
                ->selectRaw('payment_method as m, SUM(amount) as t')->groupBy('payment_method')->get());

        foreach ($rows as $row) {
            $label = $labels[$row->m] ?? 'Não informado';
            $label = str_replace('Cartão de ', '', $label);
            $result[ucfirst($label)] = ($result[ucfirst($label)] ?? 0) + (float) $row->t;
        }

        arsort($result);

        return $result;
    }

    /**
     * Saídas por categoria: ['Compras de estoque' => 800.0, 'Aluguel' => 2500.0, ...]
     */
    public function expensesByCategory(): array
    {
        $result = [];

        $rows = $this->entries()->where('type', 'out')->toBase()
            ->selectRaw('category as c, SUM(amount) as t')->groupBy('category')->get();

        foreach ($rows as $row) {
            $label = CashEntry::OUT_CATEGORIES[$row->c] ?? $row->c;
            $result[$label] = ($result[$label] ?? 0) + (float) $row->t;
        }

        $staff = (float) $this->staffPayments()->sum('amount');
        $stock = (float) $this->stockPurchases()->toBase()->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as t')->value('t');

        if ($staff > 0) {
            $result['Pagamentos da equipe'] = ($result['Pagamentos da equipe'] ?? 0) + $staff;
        }
        if ($stock > 0) {
            $result['Compras de estoque'] = $stock;
        }

        arsort($result);

        return $result;
    }

    /**
     * Dinheiro físico que deveria estar na gaveta no período:
     * vendas em dinheiro + entradas em dinheiro - saídas pagas em dinheiro.
     */
    public function cashDrawer(): float
    {
        return round(
            (float) $this->orders()->where('payment_method', 'dinheiro')->sum('total')
            + (float) $this->entries()->where('type', 'in')->where('payment_method', 'dinheiro')->sum('amount')
            - (float) $this->entries()->where('type', 'out')->where('payment_method', 'dinheiro')->sum('amount')
            - (float) $this->staffPayments()->where('method', 'dinheiro')->sum('amount'),
            2
        );
    }

    /**
     * Extrato do período (vendas agrupadas para não poluir a lista).
     */
    public function statement(): Collection
    {
        $lines = collect();
        $singleDay = $this->start->isSameDay($this->end);

        // Vendas: no dia, agrupadas por forma de pagamento; no mês, agrupadas por dia
        $sales = $this->orders()->toBase()
            ->selectRaw($singleDay
                ? 'payment_method as g, COUNT(*) as n, SUM(total) as t'
                : 'DATE(created_at) as g, COUNT(*) as n, SUM(total) as t')
            ->groupByRaw($singleDay ? 'payment_method' : 'DATE(created_at)')
            ->get();

        foreach ($sales as $row) {
            $lines->push([
                'date'   => $singleDay ? $this->start->copy() : Carbon::parse($row->g),
                'type'   => 'in',
                'label'  => $singleDay
                    ? 'Vendas • ' . str_replace('Cartão de ', '', Order::PAYMENTS[$row->g] ?? $row->g)
                    : 'Vendas do dia',
                'detail' => $row->n . ' pedido(s)',
                'amount' => (float) $row->t,
                'source' => 'vendas',
                'id'     => null,
            ]);
        }

        foreach ($this->entries()->get() as $entry) {
            $lines->push([
                'date'   => $entry->date,
                'type'   => $entry->type,
                'label'  => $entry->description,
                'detail' => $entry->category_label . ($entry->payment_method ? ' • ' . (CashEntry::METHODS[$entry->payment_method] ?? $entry->payment_method) : ''),
                'amount' => (float) $entry->amount,
                'source' => 'manual',
                'id'     => $entry->id,
            ]);
        }

        foreach ($this->staffPayments()->with('staffMember')->get() as $payment) {
            $lines->push([
                'date'   => $payment->paid_at,
                'type'   => 'out',
                'label'  => 'Pagamento • ' . ($payment->staffMember?->name ?? 'Colaborador'),
                'detail' => $payment->days_count . ' dia(s) • ' . $payment->method_label,
                'amount' => (float) $payment->amount,
                'source' => 'equipe',
                'id'     => $payment->staff_member_id,
            ]);
        }

        foreach ($this->stockPurchases()->get() as $item) {
            $lines->push([
                'date'   => $item->entry_date,
                'type'   => 'out',
                'label'  => 'Compra • ' . $item->name,
                'detail' => $item->quantity_label,
                'amount' => $item->total_value,
                'source' => 'estoque',
                'id'     => $item->id,
            ]);
        }

        return $lines
            ->sortBy([
                fn ($a, $b) => $b['date']->toDateString() <=> $a['date']->toDateString(),
                fn ($a, $b) => $a['type'] <=> $b['type'], // entradas antes das saídas no mesmo dia
            ])
            ->values();
    }
}
