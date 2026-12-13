@extends('layouts.app')

@section('title', 'Dashboard Geral')
@section('subtitle', 'Visão em tempo real da sua operação • Pizzaria')

@php
    $brl = fn ($value) => 'R$ ' . number_format($value, 2, ',', '.');
    $pct = fn ($value) => ($value >= 0 ? '+' : '') . number_format($value, 1, ',', '.') . '%';

    $statusClass = [
        'recebido'  => 'status-recebido',
        'preparo'   => 'status-preparo',
        'entrega'   => 'status-entrega',
        'retirada'  => 'status-retirada',
        'concluido' => 'status-concluido',
    ];

    $totalStatus = array_sum(array_column($statusChart, 'value'));
    $prepDiff = $stats['prep_goal'] - $stats['prep_time'];
@endphp

@section('content')

    <!-- ================= INDICADORES ================= -->

    <section class="stats-grid">

        <div class="card stat-card">
            <div class="stat-head">
                <div class="icon-box"><x-icon name="trending-up" /></div>
                Faturamento Hoje
            </div>
            <div class="stat-value">
                <strong>{{ $brl($stats['revenue']) }}</strong>
                <span class="pill {{ $stats['revenue_change'] >= 0 ? 'pill-success' : 'pill-danger' }}">
                    {{ $pct($stats['revenue_change']) }}
                </span>
            </div>
            <div class="stat-foot">vs. ontem</div>
        </div>

        <div class="card stat-card">
            <div class="stat-head">
                <div class="icon-box"><x-icon name="concierge-bell" /></div>
                Pedidos Ativos
            </div>
            <div class="stat-value">
                <strong>{{ $stats['active_orders'] }}</strong>
            </div>
            <div class="stat-foot">
                {{ $stats['in_kitchen'] }} em preparo • {{ $stats['in_delivery'] }} em entrega
            </div>
        </div>

        <div class="card stat-card">
            <div class="stat-head">
                <div class="icon-box"><x-icon name="coins" /></div>
                Ticket Médio
            </div>
            <div class="stat-value">
                <strong>{{ $brl($stats['average_ticket']) }}</strong>
                <span class="pill {{ $stats['ticket_change'] >= 0 ? 'pill-success' : 'pill-danger' }}">
                    {{ $pct($stats['ticket_change']) }}
                </span>
            </div>
            <div class="stat-foot">vs. ontem</div>
        </div>

        <div class="card stat-card">
            <div class="stat-head">
                <div class="icon-box"><x-icon name="timer" /></div>
                Tempo Médio Preparo
            </div>
            <div class="stat-value">
                <strong>{{ $stats['prep_time'] }} min</strong>
            </div>
            <div>
                @if ($prepDiff >= 0)
                    <span class="pill pill-success">Dentro da meta (-{{ $prepDiff }} min)</span>
                @else
                    <span class="pill pill-danger">Acima da meta (+{{ abs($prepDiff) }} min)</span>
                @endif
            </div>
        </div>

    </section>

    <!-- ================= GRÁFICOS ================= -->

    <section class="dash-grid">

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Desempenho de Vendas (Hoje)</h2>
                <div class="legend-inline">
                    <span><i style="background:#F15A24"></i> Hoje</span>
                    <span><i style="background:#29B6D8"></i> Ontem</span>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Status dos Pedidos</h2>

            <div class="donut-area">
                <div class="donut-wrap">
                    <canvas id="statusChart"></canvas>
                    <div class="donut-center">
                        <strong>{{ $totalStatus }}</strong>
                        <small>pedidos</small>
                    </div>
                </div>

                <ul class="status-legend">
                    @foreach ($statusChart as $item)
                        <li>
                            <i style="background: {{ $item['color'] }}"></i>
                            {{ $item['label'] }}
                            <strong>{{ $item['value'] }}</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </section>

    <!-- ================= LISTAS ================= -->

    <section class="dash-grid">

        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Últimos Pedidos</h2>
                <a href="{{ route('pedidos.monitor') }}" class="legend-inline" style="color: var(--primary); font-weight: 600;">
                    Ver monitor →
                </a>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Cliente</th>
                            <th>Pedido</th>
                            <th>Status</th>
                            <th>Valor</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td class="order-id">#{{ $order['id'] }}</td>
                                <td>{{ $order['customer'] }}</td>
                                <td>{{ $order['items'] }}</td>
                                <td>
                                    <span class="status {{ $statusClass[$order['status']] }}">
                                        {{ $statusLabels[$order['status']] }}
                                    </span>
                                </td>
                                <td>{{ $brl($order['total']) }}</td>
                                <td>{{ $order['type'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color: var(--muted);">
                                    Nenhum pedido registrado hoje.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Pizzas Mais Vendidas</h2>

            <ol class="ranking">
                @foreach ($topPizzas as $index => $pizza)
                    <li>
                        <div class="ranking-row">
                            <span class="pos">{{ $index + 1 }}.</span>
                            <span class="name">{{ $pizza['name'] }}</span>
                            <span class="qty">{{ $pizza['orders'] }} ped.</span>
                            <span class="pct">{{ $pizza['percent'] }}%</span>
                        </div>
                        <div class="bar"><span style="width: {{ $pizza['percent'] }}%"></span></div>
                    </li>
                @endforeach
            </ol>
        </div>

    </section>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js"></script>

    <script>
        const sales = @json($sales);
        const statusData = @json($statusChart);

        Chart.defaults.font.family = "'DM Sans', sans-serif";
        Chart.defaults.color = '#8D98AC';

        const brl = value => value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

        // ---------- Desempenho de vendas ----------
        const salesCtx = document.getElementById('salesChart').getContext('2d');

        function gradient(color) {
            const g = salesCtx.createLinearGradient(0, 0, 0, 230);
            g.addColorStop(0, color + '55');
            g.addColorStop(1, color + '00');
            return g;
        }

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: sales.labels,
                datasets: [
                    {
                        label: 'Hoje',
                        data: sales.today,
                        borderColor: '#F15A24',
                        backgroundColor: gradient('#F15A24'),
                        fill: true,
                        tension: .45,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#fff',
                    },
                    {
                        label: 'Ontem',
                        data: sales.yesterday,
                        borderColor: '#29B6D8',
                        backgroundColor: gradient('#29B6D8'),
                        fill: true,
                        tension: .45,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#fff',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#182238',
                        borderColor: '#243049',
                        borderWidth: 1,
                        padding: 10,
                        titleColor: '#fff',
                        bodyColor: '#D5DBE5',
                        callbacks: {
                            label: ctx => {
                                const extra = ctx.datasetIndex === 0 ? ` (${sales.orders[ctx.dataIndex]} pedidos)` : '';
                                return ` ${ctx.dataset.label}: ${brl(ctx.parsed.y)}${extra}`;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,.05)' },
                        ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 7 },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,.05)' },
                        ticks: { callback: v => v.toLocaleString('pt-BR') },
                    },
                },
            },
        });

        // ---------- Status dos pedidos ----------
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusData.map(s => s.label),
                datasets: [{
                    data: statusData.map(s => s.value),
                    backgroundColor: statusData.map(s => s.color),
                    borderColor: '#121A2C',
                    borderWidth: 3,
                }],
            },
            options: {
                cutout: '68%',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#182238',
                        borderColor: '#243049',
                        borderWidth: 1,
                    },
                },
            },
        });
    </script>
@endpush
