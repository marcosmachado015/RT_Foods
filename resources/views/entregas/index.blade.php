@extends('layouts.app')

@section('title', 'Entregas')
@section('subtitle', 'Entregas por motoboy • o motoboy por entrega recebe a taxa de entrega de cada pedido')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
    $singleDay = $from->isSameDay($to);
    $weekdays = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];

    $periodLabel = $singleDay
        ? ($from->isToday() ? 'Hoje' : $weekdays[$from->dayOfWeek]) . ', ' . $from->format('d/m/Y')
        : $from->format('d/m') . ' a ' . $to->format('d/m/Y');

    // Atalhos de período
    $quick = [
        'Hoje'         => ['data' => now()->toDateString()],
        'Ontem'        => ['data' => now()->subDay()->toDateString()],
        'Últimos 7 dias' => ['de' => now()->subDays(6)->toDateString(), 'ate' => now()->toDateString()],
        'Este mês'     => ['de' => now()->startOfMonth()->toDateString(), 'ate' => now()->toDateString()],
    ];
    $base = array_filter(['motoboy' => $courierId]);
@endphp

@section('content')

    <!-- Filtro -->
    <div class="card form-section">
        <form method="GET" action="{{ route('entregas.index') }}" class="delivery-filter">
            <div class="tabs">
                @foreach ($quick as $label => $params)
                    @php
                        $active = isset($params['data'])
                            ? $singleDay && $from->toDateString() === $params['data']
                            : ! $singleDay && $from->toDateString() === $params['de'] && $to->toDateString() === $params['ate'];
                    @endphp
                    <a href="{{ route('entregas.index', $params + $base) }}" class="tab {{ $active ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="delivery-filter-fields">
                <label>De <input type="date" name="de" class="input" value="{{ $from->toDateString() }}" max="{{ now()->toDateString() }}"></label>
                <label>até <input type="date" name="ate" class="input" value="{{ $to->toDateString() }}" max="{{ now()->toDateString() }}"></label>
                <select name="motoboy" class="input">
                    <option value="">Todos os motoboys</option>
                    @foreach ($couriers as $c)
                        <option value="{{ $c->id }}" @selected($courierId === $c->id)>{{ $c->name }}{{ $c->active ? '' : ' (inativo)' }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary">Filtrar</button>
            </div>
        </form>
    </div>

    <!-- Resumo -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="bike" /></div>
            <div>
                <small>Entregas</small>
                <strong>{{ $summary['count'] }}</strong>
                <small style="margin: 2px 0 0">{{ $periodLabel }}</small>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div>
                <small>Total em taxas de entrega</small>
                <strong>{{ $brl($summary['fees']) }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="users" /></div>
            <div>
                <small>Motoboys no período</small>
                <strong>{{ $summary['couriers'] }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box" style="background: var(--warning-soft); color: var(--warning);"><x-icon name="wallet" /></div>
            <div>
                <small>A pagar (por entrega)</small>
                <strong class="{{ $summary['pending'] > 0 ? 'warning' : '' }}">{{ $brl($summary['pending']) }}</strong>
            </div>
        </div>
    </section>

    @if ($rows->isEmpty())
        <div class="card">
            <div class="empty-state">
                <div class="icon-box"><x-icon name="bike" :size="26" /></div>
                <strong>Nenhuma entrega no período</strong>
                As entregas aparecem aqui quando um pedido delivery sai com motoboy
                (botão "Saiu p/ entrega" no Monitor ou em Pedidos).
            </div>
        </div>
    @else
        <div class="stack">
            @foreach ($rows as $row)
                @php $c = $row['courier']; @endphp

                <div class="card courier-card">
                    <div class="courier-head">
                        <div class="mini-avatar">
                            {{ collect(explode(' ', trim($c?->name ?? '?')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}
                        </div>

                        <div class="courier-name">
                            <a href="{{ $c ? route('equipe.show', $c) : '#' }}"><strong>{{ $c?->name ?? 'Motoboy removido' }}</strong></a>
                            <small>
                                @if ($row['per_delivery'])
                                    <span class="badge-courier"><x-icon name="bike" :size="12" /> Por entrega</span>
                                @else
                                    <span class="badge-off">Por diária</span>
                                @endif
                            </small>
                        </div>

                        <div class="courier-numbers">
                            <div><small>Entregas</small><strong>{{ $row['count'] }}</strong></div>
                            <div><small>Taxas</small><strong>{{ $brl($row['fees']) }}</strong></div>
                            <div><small>Já pago</small><strong style="color: var(--success)">{{ $brl($row['paid']) }}</strong></div>
                            <div>
                                <small>A pagar</small>
                                <strong class="{{ $row['per_delivery'] && $row['pending'] > 0 ? 'money-pending' : '' }}">
                                    {{ $row['per_delivery'] ? $brl($row['pending']) : '—' }}
                                </strong>
                            </div>
                        </div>

                        @if ($row['per_delivery'] && $row['pending_count'] > 0 && $c)
                            <form method="POST" action="{{ route('entregas.pagar') }}" class="courier-pay"
                                  data-confirm="Pagar {{ $brl($row['pending']) }} para {{ $c->name }} ({{ $row['pending_count'] }} entrega(s))?">
                                @csrf
                                <input type="hidden" name="courier_id" value="{{ $c->id }}">
                                <input type="hidden" name="from" value="{{ $from->toDateString() }}">
                                <input type="hidden" name="to" value="{{ $to->toDateString() }}">
                                <input type="hidden" name="paid_at" value="{{ now()->toDateString() }}">
                                <select name="method" class="courier-select" title="Forma de pagamento">
                                    @foreach ($methods as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary btn-success btn-sm">
                                    <x-icon name="check" :size="15" /> Pagar {{ $brl($row['pending']) }}
                                </button>
                            </form>
                        @elseif ($row['per_delivery'])
                            <span class="paid-tag"><x-icon name="circle-check" :size="15" /> Tudo pago</span>
                        @endif
                    </div>

                    <details class="courier-details" {{ $courierId ? 'open' : '' }}>
                        <summary>Ver as {{ $row['count'] }} entrega(s)</summary>
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        @unless ($singleDay)<th>Data</th>@endunless
                                        <th>Hora</th>
                                        <th>Pedido</th>
                                        <th>Cliente / endereço</th>
                                        <th class="right">Valor do pedido</th>
                                        <th class="right">Taxa de entrega</th>
                                        <th>Situação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($row['orders'] as $order)
                                        <tr>
                                            @unless ($singleDay)<td>{{ $order->created_at->format('d/m') }}</td>@endunless
                                            <td>{{ $order->created_at->format('H:i') }}</td>
                                            <td class="order-id">#{{ $order->id }}</td>
                                            <td style="white-space: normal;">
                                                <strong>{{ $order->customer_name }}</strong>
                                                <span class="muted">{{ \Illuminate\Support\Str::limit($order->address, 50) }}</span>
                                            </td>
                                            <td class="right">{{ $brl($order->total) }}</td>
                                            <td class="right"><strong>{{ $brl($order->delivery_fee) }}</strong></td>
                                            <td>
                                                @if ($order->courier_payment_id)
                                                    <span class="status status-concluido">Pago</span>
                                                @elseif ($row['per_delivery'])
                                                    <span class="status status-retirada">A pagar</span>
                                                @else
                                                    <span class="badge-off">Diarista</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>
    @endif

@endsection
