<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CashFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    private const MONTHS = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

    public function index(Request $request)
    {
        $year = (int) $request->query('ano', now()->year);
        $year = max(2020, min($year, now()->year));

        $flow = CashFlow::year($year);
        $start = Carbon::create($year)->startOfYear();
        $end = Carbon::create($year)->endOfYear();

        // Mês a mês
        $monthly = $flow->monthly();
        $months = [];
        foreach (range(1, 12) as $m) {
            $key = sprintf('%d-%02d', $year, $m);
            $in  = $monthly[$key]['in'] ?? 0;
            $out = $monthly[$key]['out'] ?? 0;
            $months[] = [
                'label'   => self::MONTHS[$m - 1],
                'key'     => $key,
                'in'      => round($in, 2),
                'out'     => round($out, 2),
                'balance' => round($in - $out, 2),
                'future'  => Carbon::create($year, $m)->isAfter(now()->endOfMonth()),
            ];
        }

        $totals = $flow->totals();

        return view('relatorios.index', [
            'year'       => $year,
            'years'      => range(now()->year, max(2020, now()->year - 4)),
            'months'     => $months,
            'totals'     => $totals,
            'byCategory' => $flow->expensesByCategory(),
            'topItems'   => $this->topItems($start, $end),
            'bySaleCategory' => $this->salesByCategory($start, $end),
            'byType'     => $this->salesByType($start, $end),
        ]);
    }

    /**
     * Sabores / itens mais vendidos. Pizza meio a meio conta ½ para cada sabor.
     */
    private function topItems(Carbon $start, Carbon $end): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelado')
            ->whereBetween('orders.created_at', [$start, $end])
            ->toBase()
            ->selectRaw('order_items.product_id as p1, order_items.second_product_id as p2, SUM(order_items.quantity) as q, SUM(order_items.total) as t')
            ->groupBy('order_items.product_id', 'order_items.second_product_id')
            ->get();

        $items = [];
        foreach ($rows as $row) {
            $share = $row->p2 ? 0.5 : 1;
            foreach (array_filter([$row->p1, $row->p2]) as $id) {
                $items[$id]['qty'] = ($items[$id]['qty'] ?? 0) + $row->q * $share;
                $items[$id]['revenue'] = ($items[$id]['revenue'] ?? 0) + $row->t * $share;
            }
        }

        $products = Product::whereIn('id', array_keys($items))->get(['id', 'name', 'category'])->keyBy('id');

        return collect($items)
            ->map(fn ($v, $id) => $v + [
                'name'     => $products[$id]->name ?? 'Item removido',
                'category' => $products[$id]->category ?? 'outro',
            ])
            ->sortByDesc('qty')
            ->take(10)
            ->values()
            ->all();
    }

    private function salesByCategory(Carbon $start, Carbon $end): array
    {
        $labels = Product::CATEGORIES;

        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelado')
            ->whereBetween('orders.created_at', [$start, $end])
            ->toBase()
            ->selectRaw('order_items.category as c, SUM(order_items.total) as t, SUM(order_items.quantity) as q')
            ->groupBy('order_items.category')
            ->get()
            ->mapWithKeys(fn ($r) => [($labels[$r->c] ?? $r->c) => ['total' => (float) $r->t, 'qty' => (int) $r->q]])
            ->sortByDesc('total')
            ->all();
    }

    private function salesByType(Carbon $start, Carbon $end): array
    {
        return Order::query()
            ->where('status', '!=', 'cancelado')
            ->whereBetween('created_at', [$start, $end])
            ->toBase()
            ->selectRaw('type as t, COUNT(*) as n, SUM(total) as v')
            ->groupBy('type')
            ->get()
            ->mapWithKeys(fn ($r) => [(Order::TYPES[$r->t] ?? $r->t) => ['count' => (int) $r->n, 'total' => (float) $r->v]])
            ->sortByDesc('total')
            ->all();
    }
}
