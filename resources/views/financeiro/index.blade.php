@extends('layouts.app')

@section('title', 'Financeiro')
@section('subtitle', 'Entradas, saídas e caixa • vendas, equipe e estoque entram automaticamente')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');

    $monthNames = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $weekdays = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];

    $periodLabel = $period === 'mes'
        ? $monthNames[$date->month] . ' de ' . $date->year
        : ($date->isToday() ? 'Hoje' : $weekdays[$date->dayOfWeek]) . ', ' . $date->format('d/m/Y');

    $maxMethod = max([1, ...array_values($byMethod)]);
    $maxCategory = max([1, ...array_values($byCategory)]);

    $sourceIcons = [
        'vendas'  => ['shopping-cart', 'Automático • pedidos'],
        'equipe'  => ['id-card', 'Automático • equipe'],
        'estoque' => ['package', 'Automático • estoque'],
        'manual'  => ['pencil', 'Lançamento manual'],
    ];

    $defaultDate = $period === 'dia' ? $date->toDateString() : now()->toDateString();
@endphp

@section('content')

    <!-- Período -->
    <div class="period-bar">
        <div class="seg period-seg">
            <a href="{{ route('financeiro.index', ['periodo' => 'dia']) }}" class="{{ $period === 'dia' ? 'on' : '' }}">Dia</a>
            <a href="{{ route('financeiro.index', ['periodo' => 'mes']) }}" class="{{ $period === 'mes' ? 'on' : '' }}">Mês</a>
        </div>

        <div class="month-nav">
            <a href="{{ route('financeiro.index', $prev) }}" class="action-btn" title="Anterior">‹</a>
            <strong style="min-width: 200px;">{{ $periodLabel }}</strong>
            @if ($next)
                <a href="{{ route('financeiro.index', $next) }}" class="action-btn" title="Próximo">›</a>
            @else
                <span class="action-btn" style="opacity: .35">›</span>
            @endif
        </div>

        <form method="GET" action="{{ route('financeiro.index') }}" class="period-pick">
            <input type="hidden" name="periodo" value="{{ $period }}">
            @if ($period === 'mes')
                <input type="month" name="mes" class="input" value="{{ $date->format('Y-m') }}" max="{{ now()->format('Y-m') }}" onchange="this.form.submit()">
            @else
                <input type="date" name="data" class="input" value="{{ $date->toDateString() }}" max="{{ now()->toDateString() }}" onchange="this.form.submit()">
            @endif
        </form>
    </div>

    <!-- Indicadores -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="trending-up" /></div>
            <div>
                <small>Entradas</small>
                <strong style="color: var(--success)">{{ $brl($totals['in']) }}</strong>
                <small style="margin: 2px 0 0">{{ $totals['orders'] }} pedido(s) • vendas {{ $brl($totals['sales']) }}</small>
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
                <small>Saldo {{ $period === 'mes' ? 'do mês' : 'do dia' }}</small>
                <strong>{{ $brl($totals['balance']) }}</strong>
                @if ($totals['in'] > 0)
                    <small style="margin: 2px 0 0">Sobra {{ number_format($totals['balance'] / $totals['in'] * 100, 1, ',', '.') }}% do que entrou</small>
                @endif
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="banknote" /></div>
            <div>
                <small>Dinheiro na gaveta</small>
                <strong>{{ $brl($drawer) }}</strong>
                <small style="margin: 2px 0 0">Vendas e lançamentos em espécie</small>
            </div>
        </div>
    </section>

    <div class="split" style="margin-bottom: 18px;">

        <div class="stack">
            @if ($period === 'mes')
                <!-- Gráfico diário -->
                <div class="card">
                    <div class="card-head">
                        <h2 class="card-title">Entradas x Saídas por dia</h2>
                        <div class="legend-inline">
                            <span><i style="background:#34C77B"></i> Entradas</span>
                            <span><i style="background:#FF6B6B"></i> Saídas</span>
                            <span><i style="background:#F15A24"></i> Saldo acumulado</span>
                        </div>
                    </div>
                    <div class="chart-wrap" style="height: 250px;">
                        <canvas id="dailyChart"></canvas>
                    </div>
                </div>
            @endif

            <div class="fin-grid">
                <!-- Entradas por forma de pagamento -->
                <div class="card">
                    <h2 class="card-title">Entradas por forma de pagamento</h2>
                    @forelse ($byMethod as $label => $value)
                        <div class="hbar">
                            <div class="hbar-head"><span>{{ $label }}</span><strong>{{ $brl($value) }}</strong></div>
                            <div class="bar"><span style="width: {{ $value / $maxMethod * 100 }}%; background: var(--success)"></span></div>
                        </div>
                    @empty
                        <div class="empty-mini">Nenhuma entrada no período.</div>
                    @endforelse
                </div>

                <!-- Saídas por categoria -->
                <div class="card">
                    <h2 class="card-title">Para onde foi o dinheiro</h2>
                    @forelse ($byCategory as $label => $value)
                        <div class="hbar">
                            <div class="hbar-head">
                                <span>{{ $label }}</span>
                                <strong>{{ $brl($value) }}
                                    @if ($totals['out'] > 0)
                                        <small>{{ number_format($value / $totals['out'] * 100, 0) }}%</small>
                                    @endif
                                </strong>
                            </div>
                            <div class="bar"><span style="width: {{ $value / $maxCategory * 100 }}%; background: #FF6B6B"></span></div>
                        </div>
                    @empty
                        <div class="empty-mini">Nenhuma saída no período.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Lançamento rápido -->
        <div class="card quick-entry">
            <div class="form-section-title">
                <x-icon name="plus" :size="18" />
                Lançamento rápido
            </div>

            <form method="POST" action="{{ route('financeiro.store') }}" id="entryForm">
                @csrf

                <div class="seg type-seg" style="margin-bottom: 14px;">
                    <input type="radio" name="type" id="t_out" value="out" @checked(old('type', 'out') === 'out')>
                    <label for="t_out">Saída (despesa)</label>
                    <input type="radio" name="type" id="t_in" value="in" @checked(old('type') === 'in')>
                    <label for="t_in">Entrada</label>
                </div>

                <div class="form-grid">
                    <div class="col-12">
                        <label class="field-label" for="description">Descrição <span class="req">*</span></label>
                        <input type="text" id="description" name="description" class="input @error('description') is-invalid @enderror"
                               maxlength="150" required value="{{ old('description') }}" placeholder="Ex.: Conta de luz, Gás P45, Aluguel">
                        @error('description') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="field-label" for="category">Categoria <span class="req">*</span></label>
                        <select id="catOut" class="input" name="category">
                            @foreach ($outCategories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <select id="catIn" class="input" name="category" hidden disabled>
                            @foreach ($inCategories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6">
                        <label class="field-label" for="amount">Valor <span class="req">*</span></label>
                        <div class="input-prefix">
                            <span>R$</span>
                            <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                                   class="input @error('amount') is-invalid @enderror" value="{{ old('amount') }}" placeholder="0,00">
                        </div>
                        @error('amount') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-6">
                        <label class="field-label" for="date">Data <span class="req">*</span></label>
                        <input type="date" id="date" name="date" required class="input @error('date') is-invalid @enderror"
                               value="{{ old('date', $defaultDate) }}">
                        @error('date') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="field-label" for="payment_method">Pago / recebido em</label>
                        <select id="payment_method" name="payment_method" class="input">
                            <option value="">Não informar</option>
                            @foreach ($methods as $key => $label)
                                <option value="{{ $key }}" @selected(old('payment_method') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn-primary" id="entryBtn" style="width: 100%; justify-content: center; height: 46px;">
                            <x-icon name="check" :size="18" />
                            <span id="entryBtnText">Lançar saída</span>
                        </button>
                    </div>
                </div>

                <div class="auto-hint">
                    <x-icon name="circle-check" :size="15" />
                    <span>Não precisa lançar <strong>vendas</strong>, <strong>pagamentos da equipe</strong> nem <strong>compras do estoque</strong>: eles entram sozinhos.</span>
                </div>
            </form>
        </div>
    </div>

    <!-- Extrato -->
    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Extrato {{ $period === 'mes' ? 'do mês' : 'do dia' }}</h2>
            <span class="legend-inline">{{ $statement->count() }} movimentação(ões)</span>
        </div>

        @if ($statement->isEmpty())
            <div class="empty-state" style="padding: 30px;">
                <strong>Nenhuma movimentação no período</strong>
                As vendas aparecem aqui assim que os pedidos forem registrados.
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            @if ($period === 'mes')<th>Data</th>@endif
                            <th>Descrição</th>
                            <th>Origem</th>
                            <th class="right">Valor</th>
                            <th class="right"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($statement as $line)
                            @php [$srcIcon, $srcLabel] = $sourceIcons[$line['source']]; @endphp
                            <tr>
                                @if ($period === 'mes')<td>{{ $line['date']->format('d/m') }}</td>@endif
                                <td>
                                    <strong>{{ $line['label'] }}</strong>
                                    <span class="muted">{{ $line['detail'] }}</span>
                                </td>
                                <td>
                                    <span class="source-tag {{ $line['source'] }}">
                                        <x-icon :name="$srcIcon" :size="13" /> {{ $srcLabel }}
                                    </span>
                                </td>
                                <td class="right">
                                    <strong class="{{ $line['type'] === 'in' ? 'amount-in' : 'amount-out' }}">
                                        {{ $line['type'] === 'in' ? '+' : '−' }} {{ $brl($line['amount']) }}
                                    </strong>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        @if ($line['source'] === 'manual')
                                            <form method="POST" action="{{ route('financeiro.destroy', $line['id']) }}"
                                                  data-confirm="Excluir o lançamento &quot;{{ $line['label'] }}&quot;?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn danger" title="Excluir">
                                                    <x-icon name="trash-2" :size="15" />
                                                </button>
                                            </form>
                                        @elseif ($line['source'] === 'equipe')
                                            <a href="{{ route('equipe.show', $line['id']) }}" class="action-btn" title="Ver na Equipe">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        @elseif ($line['source'] === 'estoque')
                                            <a href="{{ route('estoque.index', ['editar' => $line['id']]) }}" class="action-btn" title="Ver no Estoque">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        @elseif ($line['source'] === 'vendas')
                                            <a href="{{ route('pedidos.index', ['data' => $line['date']->toDateString()]) }}" class="action-btn" title="Ver pedidos">
                                                <x-icon name="eye" :size="15" />
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script>
        // Troca as categorias e o texto do botão conforme Entrada / Saída
        (function () {
            const catOut = document.getElementById('catOut');
            const catIn = document.getElementById('catIn');

            function update() {
                const isIn = document.getElementById('t_in').checked;
                catIn.hidden = catIn.disabled = !isIn;
                catOut.hidden = catOut.disabled = isIn;
                document.getElementById('entryBtnText').textContent = isIn ? 'Lançar entrada' : 'Lançar saída';
                document.getElementById('entryBtn').classList.toggle('btn-success', isIn);
            }

            document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', update));
            update();
        })();
    </script>

    @if ($daily)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const daily = @json($daily);
                const labels = Object.keys(daily).map(d => d.slice(8, 10));
                const ins = Object.values(daily).map(v => v.in);
                const outs = Object.values(daily).map(v => v.out);
                let acc = 0;
                const balance = Object.values(daily).map(v => (acc += v.in - v.out));
                const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

                Chart.defaults.font.family = "'DM Sans', sans-serif";
                Chart.defaults.color = '#8D98AC';

                new Chart(document.getElementById('dailyChart'), {
                    data: {
                        labels,
                        datasets: [
                            { type: 'bar', label: 'Entradas', data: ins, backgroundColor: '#34C77B', borderRadius: 4, maxBarThickness: 14 },
                            { type: 'bar', label: 'Saídas', data: outs, backgroundColor: '#FF6B6B', borderRadius: 4, maxBarThickness: 14 },
                            { type: 'line', label: 'Saldo acumulado', data: balance, borderColor: '#F15A24', borderWidth: 2.5,
                              pointRadius: 0, pointHoverRadius: 5, tension: .35, yAxisID: 'y' },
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
                                callbacks: {
                                    title: items => 'Dia ' + items[0].label,
                                    label: ctx => ` ${ctx.dataset.label}: ${brl(ctx.parsed.y)}`,
                                },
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
    @endif
@endpush
