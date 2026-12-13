@extends('layouts.app')

@section('title', 'Relatórios')
@section('subtitle', 'Visão do ano mês a mês • o que vende mais e para onde vai o dinheiro')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
    $pct = fn ($part, $total) => $total > 0 ? number_format($part / $total * 100, 0) . '%' : '—';

    $past = array_values(array_filter($months, fn ($m) => ! $m['future']));
    $withSales = array_values(array_filter($past, fn ($m) => $m['in'] > 0));

    // Destaques automáticos
    $insights = [];

    if ($withSales) {
        $best = collect($withSales)->sortByDesc('in')->first();
        $insights[] = ['trending-up', "Melhor mês em entradas: <strong>{$best['label']}</strong> com " . $brl($best['in']) . '.'];

        $avg = collect($withSales)->avg('in');
        $insights[] = ['coins', 'Média de entradas por mês: <strong>' . $brl($avg) . '</strong>.'];

        $negatives = collect($past)->filter(fn ($m) => $m['balance'] < 0)->pluck('label');
        if ($negatives->isNotEmpty()) {
            $insights[] = ['circle-alert', 'Meses com saldo negativo: <strong>' . e($negatives->implode(', ')) . '</strong>. Vale olhar as saídas desses meses.'];
        } else {
            $insights[] = ['circle-check', 'Nenhum mês fechou no negativo até agora. 👏'];
        }
    }

    if ($topItems) {
        $insights[] = ['pizza', 'Campeão de vendas: <strong>' . e($topItems[0]['name']) . '</strong> (' . number_format($topItems[0]['qty'], 1, ',', '.') . ' vendidos).'];
    }

    if ($byType) {
        $mainType = array_key_first($byType);
        $totalType = array_sum(array_column($byType, 'total'));
        $insights[] = ['truck', '<strong>' . e($mainType) . '</strong> responde por ' . $pct($byType[$mainType]['total'], $totalType) . ' do faturamento.'];
    }

    if ($byCategory) {
        $mainExpense = array_key_first($byCategory);
        $insights[] = ['wallet', 'Maior despesa do ano: <strong>' . e($mainExpense) . '</strong> (' . $pct($byCategory[$mainExpense], $totals['out']) . ' das saídas).'];
    }

    $maxTop = $topItems ? max(array_column($topItems, 'qty')) : 1;
    $totalSaleCat = array_sum(array_column($bySaleCategory, 'total'));
    $totalType = array_sum(array_column($byType, 'total'));
    $maxCategory = max([1, ...array_values($byCategory)]);
@endphp

@section('content')

    <div class="period-bar">
        <form method="GET" action="{{ route('relatorios.index') }}">
            <select name="ano" class="input" style="width: auto; min-width: 130px;" onchange="this.form.submit()">
                @foreach ($years as $y)
                    <option value="{{ $y }}" @selected($y === $year)>Ano {{ $y }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('financeiro.index', ['periodo' => 'mes']) }}" class="btn-secondary" style="margin-left: auto;">
            <x-icon name="circle-dollar-sign" :size="16" /> Ver financeiro do mês
        </a>
    </div>

    <!-- Indicadores do ano -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="shopping-cart" /></div>
            <div>
                <small>Vendas no ano</small>
                <strong>{{ $brl($totals['sales']) }}</strong>
                <small style="margin: 2px 0 0">{{ number_format($totals['orders'], 0, ',', '.') }} pedidos • ticket {{ $brl($totals['orders'] ? $totals['sales'] / $totals['orders'] : 0) }}</small>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="trending-up" /></div>
            <div>
                <small>Entradas</small>
                <strong style="color: var(--success)">{{ $brl($totals['in']) }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box" style="background: rgba(255,90,90,.12); color: #FF7B7B;"><x-icon name="wallet" /></div>
            <div>
                <small>Saídas</small>
                <strong style="color: #FF7B7B">{{ $brl($totals['out']) }}</strong>
            </div>
        </div>
        <div class="card mini-stat balance-card {{ $totals['balance'] < 0 ? 'neg' : '' }}">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div>
                <small>Resultado do ano</small>
                <strong>{{ $brl($totals['balance']) }}</strong>
                <small style="margin: 2px 0 0">Margem {{ $pct($totals['balance'], $totals['in']) }}</small>
            </div>
        </div>
    </section>

    <div class="split" style="margin-bottom: 18px;">
        <!-- Gráfico mensal -->
        <div class="card">
            <div class="card-head">
                <h2 class="card-title">Entradas x Saídas • {{ $year }}</h2>
                <div class="legend-inline">
                    <span><i style="background:#34C77B"></i> Entradas</span>
                    <span><i style="background:#FF6B6B"></i> Saídas</span>
                    <span><i style="background:#F15A24"></i> Saldo</span>
                </div>
            </div>
            <div class="chart-wrap" style="height: 270px;">
                <canvas id="yearChart"></canvas>
            </div>
        </div>

        <!-- Destaques -->
        <div class="card">
            <h2 class="card-title">Destaques do ano</h2>
            @if ($insights)
                <ul class="insights">
                    @foreach ($insights as [$icon, $text])
                        <li><x-icon :name="$icon" :size="16" /> <span>{!! $text !!}</span></li>
                    @endforeach
                </ul>
            @else
                <div class="empty-mini">Os destaques aparecem quando houver pedidos registrados neste ano.</div>
            @endif
        </div>
    </div>

    <div class="split" style="margin-bottom: 18px;">
        <!-- Mês a mês -->
        <div class="card">
            <h2 class="card-title">Mês a mês</h2>
            <div class="table-wrap">
                <table class="table report-table">
                    <thead>
                        <tr>
                            <th>Mês</th>
                            <th class="right">Entradas</th>
                            <th class="right">Saídas</th>
                            <th class="right">Saldo</th>
                            <th class="right">Margem</th>
                            <th class="right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($months as $m)
                            <tr class="{{ $m['future'] ? 'future' : '' }}">
                                <td><strong>{{ $m['label'] }}</strong></td>
                                <td class="right">{{ $brl($m['in']) }}</td>
                                <td class="right">{{ $brl($m['out']) }}</td>
                                <td class="right {{ $m['balance'] < 0 ? 'neg' : ($m['balance'] > 0 ? 'pos' : '') }}">{{ $brl($m['balance']) }}</td>
                                <td class="right">{{ $pct($m['balance'], $m['in']) }}</td>
                                <td>
                                    @unless ($m['future'])
                                        <div class="row-actions">
                                            <a href="{{ route('financeiro.index', ['periodo' => 'mes', 'mes' => $m['key']]) }}" class="action-btn" title="Abrir no financeiro">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        </div>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td class="right">{{ $brl($totals['in']) }}</td>
                            <td class="right">{{ $brl($totals['out']) }}</td>
                            <td class="right {{ $totals['balance'] < 0 ? 'neg' : 'pos' }}">{{ $brl($totals['balance']) }}</td>
                            <td class="right">{{ $pct($totals['balance'], $totals['in']) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Mais vendidos -->
        <div class="card">
            <h2 class="card-title">Mais vendidos</h2>
            @if ($topItems)
                <ol class="top-list">
                    @foreach ($topItems as $i => $item)
                        <li>
                            <span class="rank">{{ $i + 1 }}</span>
                            <div class="info">
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <small>{{ number_format($item['qty'], $item['qty'] == floor($item['qty']) ? 0 : 1, ',', '.') }} un • {{ $brl($item['revenue']) }}</small>
                                </div>
                                <div class="bar"><span style="width: {{ $item['qty'] / $maxTop * 100 }}%"></span></div>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <div class="field-hint" style="margin-top: 12px;">Pizza meio a meio conta ½ para cada sabor.</div>
            @else
                <div class="empty-mini">Sem vendas neste ano.</div>
            @endif
        </div>
    </div>

    <section class="fin-grid three">
        <div class="card">
            <h2 class="card-title">Vendas por categoria</h2>
            @forelse ($bySaleCategory as $label => $row)
                <div class="hbar">
                    <div class="hbar-head"><span>{{ $label }} <small>{{ $row['qty'] }} un</small></span><strong>{{ $brl($row['total']) }} <small>{{ $pct($row['total'], $totalSaleCat) }}</small></strong></div>
                    <div class="bar"><span style="width: {{ $totalSaleCat ? $row['total'] / $totalSaleCat * 100 : 0 }}%"></span></div>
                </div>
            @empty
                <div class="empty-mini">Sem vendas neste ano.</div>
            @endforelse
        </div>

        <div class="card">
            <h2 class="card-title">Vendas por tipo de pedido</h2>
            @forelse ($byType as $label => $row)
                <div class="hbar">
                    <div class="hbar-head"><span>{{ $label }} <small>{{ $row['count'] }} pedidos</small></span><strong>{{ $brl($row['total']) }} <small>{{ $pct($row['total'], $totalType) }}</small></strong></div>
                    <div class="bar"><span style="width: {{ $totalType ? $row['total'] / $totalType * 100 : 0 }}%; background: var(--info)"></span></div>
                </div>
            @empty
                <div class="empty-mini">Sem vendas neste ano.</div>
            @endforelse
        </div>

        <div class="card">
            <h2 class="card-title">Despesas por categoria</h2>
            @forelse ($byCategory as $label => $value)
                <div class="hbar">
                    <div class="hbar-head"><span>{{ $label }}</span><strong>{{ $brl($value) }} <small>{{ $pct($value, $totals['out']) }}</small></strong></div>
                    <div class="bar"><span style="width: {{ $value / $maxCategory * 100 }}%; background: #FF6B6B"></span></div>
                </div>
            @empty
                <div class="empty-mini">Nenhuma despesa neste ano.</div>
            @endforelse
        </div>
    </section>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const months = @json($months);
            const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

            Chart.defaults.font.family = "'DM Sans', sans-serif";
            Chart.defaults.color = '#8D98AC';

            new Chart(document.getElementById('yearChart'), {
                data: {
                    labels: months.map(m => m.label),
                    datasets: [
                        { type: 'bar', label: 'Entradas', data: months.map(m => m.in), backgroundColor: '#34C77B', borderRadius: 5, maxBarThickness: 22 },
                        { type: 'bar', label: 'Saídas', data: months.map(m => m.out), backgroundColor: '#FF6B6B', borderRadius: 5, maxBarThickness: 22 },
                        { type: 'line', label: 'Saldo', data: months.map(m => m.future ? null : m.balance), borderColor: '#F15A24',
                          backgroundColor: '#F15A24', borderWidth: 2.5, pointRadius: 3, tension: .35 },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#182238', borderColor: '#243049', borderWidth: 1, padding: 10,
                            callbacks: { label: ctx => ` ${ctx.dataset.label}: ${brl(ctx.parsed.y ?? 0)}` },
                        },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: 'rgba(255,255,255,.05)' }, ticks: { callback: v => v.toLocaleString('pt-BR') } },
                    },
                },
            });
        })();
    </script>
@endpush
