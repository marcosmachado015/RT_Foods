<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $today = today();
        $yesterday = today()->subDay();
        $yesterdaySameTime = $now->copy()->subDay();

        $valid = fn () => Order::query()->where('status', '!=', 'cancelado');

        /*
        |------------------------------------------------------------------
        | Indicadores: hoje x ontem até o mesmo horário (comparação justa)
        |------------------------------------------------------------------
        */
        $todayRevenue = (float) $valid()->whereBetween('created_at', [$today, $now])->sum('total');
        $todayCount = $valid()->whereBetween('created_at', [$today, $now])->count();

        $yRevenue = (float) $valid()->whereBetween('created_at', [$yesterday, $yesterdaySameTime])->sum('total');
        $yCount = $valid()->whereBetween('created_at', [$yesterday, $yesterdaySameTime])->count();

        $ticket = $todayCount ? $todayRevenue / $todayCount : 0;
        $yTicket = $yCount ? $yRevenue / $yCount : 0;

        $open = Order::open()->where('created_at', '>=', $yesterday)
            ->toBase()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        // Tempo médio de preparo: do registro até sair da cozinha (pedidos prontos hoje)
        $ready = Order::whereBetween('ready_at', [$today, $now])->get(['created_at', 'ready_at']);
        $prepTime = $ready->isEmpty()
            ? null
            : (int) round($ready->avg(fn ($o) => $o->created_at->diffInMinutes($o->ready_at)));

        $stats = [
            'revenue'        => $todayRevenue,
            'revenue_change' => $this->change($todayRevenue, $yRevenue),
            'orders_today'   => $todayCount,
            'active_orders'  => (int) $open->sum(),
            'in_kitchen'     => (int) (($open['recebido'] ?? 0) + ($open['preparo'] ?? 0)),
            'in_delivery'    => (int) ($open['entrega'] ?? 0),
            'average_ticket' => $ticket,
            'ticket_change'  => $this->change($ticket, $yTicket),
            'prep_time'      => $prepTime,
            'prep_goal'      => (int) config('rtfood.meta_preparo_minutos', 30),
        ];

        /*
        |------------------------------------------------------------------
        | Gráfico: vendas por hora, hoje x ontem
        |------------------------------------------------------------------
        */
        $rows = $valid()
            ->whereBetween('created_at', [$yesterday, $now])
            ->toBase()
            ->selectRaw('DATE(created_at) as d, HOUR(created_at) as h, COUNT(*) as n, SUM(total) as t')
            ->groupByRaw('DATE(created_at), HOUR(created_at)')
            ->get();

        [$startHour, $endHour] = config('rtfood.horario_grafico', [17, 23]);
        foreach ($rows as $row) {
            $startHour = min($startHour, (int) $row->h);
            $endHour = max($endHour, (int) $row->h);
        }

        $sales = ['labels' => [], 'today' => [], 'yesterday' => [], 'orders' => []];
        $todayKey = $today->toDateString();

        foreach (range($startHour, $endHour) as $hour) {
            $sales['labels'][] = sprintf('%02d:00', $hour);
            $t = $rows->first(fn ($r) => substr((string) $r->d, 0, 10) === $todayKey && (int) $r->h === $hour);
            $y = $rows->first(fn ($r) => substr((string) $r->d, 0, 10) !== $todayKey && (int) $r->h === $hour);

            // Horas que ainda não chegaram hoje ficam vazias (a linha para no horário atual)
            $sales['today'][] = $hour <= $now->hour ? round((float) ($t->t ?? 0), 2) : null;
            $sales['yesterday'][] = round((float) ($y->t ?? 0), 2);
            $sales['orders'][] = (int) ($t->n ?? 0);
        }

        /*
        |------------------------------------------------------------------
        | Status dos pedidos de hoje
        |------------------------------------------------------------------
        */
        $byStatus = $valid()->whereDate('created_at', $today)
            ->toBase()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        $statusChart = [
            ['label' => 'Na Cozinha',          'value' => (int) (($byStatus['recebido'] ?? 0) + ($byStatus['preparo'] ?? 0)), 'color' => '#F15A24'],
            ['label' => 'Saiu para Entrega',   'value' => (int) ($byStatus['entrega'] ?? 0),   'color' => '#29B6D8'],
            ['label' => 'Aguardando Retirada', 'value' => (int) ($byStatus['retirada'] ?? 0),  'color' => '#F5A623'],
            ['label' => 'Concluídos',          'value' => (int) ($byStatus['concluido'] ?? 0), 'color' => '#34C77B'],
        ];

        return view('dashboard', [
            'stats'        => $stats,
            'sales'        => $sales,
            'statusChart'  => $statusChart,
            'latestOrders' => Order::with('items')->latest('id')->limit(6)->get(),
            'topPizzas'    => $this->topPizzas(),
            'statusLabels' => Order::STATUS,
        ]);
    }

    /**
     * Variação percentual. Null quando não há base de comparação.
     */
    private function change(float $current, float $previous): ?float
    {
        if ($previous <= 0) {
            return null;
        }

        return round(($current - $previous) / $previous * 100, 1);
    }

    /**
     * Pizzas mais vendidas hoje (meio a meio conta ½ para cada sabor).
     */
    private function topPizzas(): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelado')
            ->whereDate('orders.created_at', today())
            ->where('order_items.category', 'pizza')
            ->toBase()
            ->selectRaw('order_items.product_id as p1, order_items.second_product_id as p2, SUM(order_items.quantity) as q')
            ->groupBy('order_items.product_id', 'order_items.second_product_id')
            ->get();

        $count = [];
        foreach ($rows as $row) {
            $share = $row->p2 ? 0.5 : 1;
            foreach (array_filter([$row->p1, $row->p2]) as $id) {
                $count[$id] = ($count[$id] ?? 0) + $row->q * $share;
            }
        }

        $total = array_sum($count);
        arsort($count);
        $names = Product::whereIn('id', array_keys($count))->pluck('name', 'id');

        return collect($count)
            ->take(4)
            ->map(fn ($qty, $id) => [
                'name'    => $names[$id] ?? 'Item removido',
                'orders'  => $qty,
                'percent' => $total ? (int) round($qty / $total * 100) : 0,
            ])
            ->values()
            ->all();
    }
}
