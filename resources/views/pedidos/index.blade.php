@extends('layouts.app')

@section('title', 'Pedidos')
@section('subtitle', 'Histórico e andamento dos pedidos do dia')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');

    $statusClass = [
        'recebido'  => 'status-recebido',
        'preparo'   => 'status-preparo',
        'entrega'   => 'status-entrega',
        'retirada'  => 'status-retirada',
        'concluido' => 'status-concluido',
        'cancelado' => 'badge-off',
    ];

    $isToday = $filters['date']->isToday();
@endphp

@section('content')

    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="shopping-cart" /></div>
            <div>
                <small>Pedidos {{ $isToday ? 'hoje' : 'no dia' }}</small>
                <strong>{{ $summary['count'] }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="trending-up" /></div>
            <div>
                <small>Faturamento</small>
                <strong>{{ $brl($summary['revenue']) }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div>
                <small>Ticket médio</small>
                <strong>{{ $brl($summary['ticket']) }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="flame" /></div>
            <div>
                <small>Em andamento</small>
                <strong class="{{ $summary['open'] ? 'warning' : '' }}">{{ $summary['open'] }}</strong>
            </div>
        </div>
    </section>

    <div class="card">

        <div class="page-actions" style="margin-bottom: 14px;">
            <h2>Pedidos de {{ $filters['date']->format('d/m/Y') }}</h2>
            <div style="display:flex; gap:8px;">
                <form method="POST" action="{{ route('impressora.teste') }}">
                    @csrf
                    <button type="submit" class="btn-secondary" title="Imprime uma página de teste">
                        <x-icon name="printer" :size="16" /> Testar impressora
                    </button>
                </form>
                <a href="{{ route('pedidos.monitor') }}" class="btn-secondary">
                    <x-icon name="monitor" :size="16" /> Monitor
                </a>
                <a href="{{ route('pedidos.create') }}" class="btn-primary">
                    <x-icon name="plus" :size="17" /> Novo Pedido
                </a>
            </div>
        </div>

        <form class="filters" method="GET" action="{{ route('pedidos.index') }}">
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}"
                       placeholder="Buscar por nº do pedido, cliente ou telefone...">
            </div>

            <input type="date" name="data" class="input" style="width: auto;"
                   value="{{ $filters['date']->format('Y-m-d') }}" onchange="this.form.submit()">

            <select name="status" class="input" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                <option value="abertos" @selected($filters['status'] === 'abertos')>Em andamento</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-secondary">Filtrar</button>
        </form>

        @if ($orders->isEmpty())
            <div class="empty-state">
                <div class="icon-box"><x-icon name="shopping-cart" :size="26" /></div>
                <strong>Nenhum pedido encontrado</strong>
                @if ($isToday && ! $filters['search'] && ! $filters['status'])
                    Clique em "Novo Pedido" para registrar o primeiro pedido do dia.
                @else
                    Tente mudar a data ou os filtros.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Hora</th>
                            <th>Cliente</th>
                            <th>Itens</th>
                            <th>Tipo</th>
                            <th>Pagamento</th>
                            <th class="right">Total</th>
                            <th>Status</th>
                            <th class="right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="order-id">#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('H:i') }}</td>
                                <td>
                                    <strong>{{ $order->customer_name }}</strong>
                                    @if ($order->customer_phone)
                                        <span class="muted">{{ $order->customer_phone }}</span>
                                    @endif
                                </td>
                                <td style="white-space: normal; min-width: 240px;">
                                    @foreach ($order->items as $item)
                                        <div>
                                            {{ $item->summary }}
                                            @if ($item->isCustomPrice())
                                                <span class="custom-tag" title="Valor alterado manualmente">valor editado</span>
                                            @endif
                                        </div>
                                        @if ($item->notes)
                                            <span class="muted">Obs.: {{ $item->notes }}</span>
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    {{ $order->type_label }}
                                    @if ($order->courier)
                                        <span class="muted"><x-icon name="bike" :size="12" /> {{ $order->courier->name }}</span>
                                    @endif
                                    @if ($order->address)
                                        <span class="muted" title="{{ $order->address }}">{{ \Illuminate\Support\Str::limit($order->address, 28) }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $order->payment_label }}
                                    @if ($order->change_for)
                                        <span class="muted">Troco p/ {{ $brl($order->change_for) }}</span>
                                    @endif
                                </td>
                                <td class="right"><strong>{{ $brl($order->total) }}</strong></td>
                                <td><span class="status {{ $statusClass[$order->status] ?? '' }}">{{ $order->status_label }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        @include('pedidos.partials.advance', ['order' => $order, 'couriers' => $couriers, 'inline' => true])
                                        <form method="POST" action="{{ route('pedidos.imprimir', $order) }}">
                                            @csrf
                                            <button type="submit" class="action-btn" title="Reimprimir cupom">
                                                <x-icon name="printer" :size="15" />
                                            </button>
                                        </form>
                                        @if (! in_array($order->status, ['concluido', 'cancelado']))
                                            <form method="POST" action="{{ route('pedidos.cancelar', $order) }}"
                                                  data-confirm="Cancelar o pedido #{{ $order->id }} de {{ $order->customer_name }}?">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="action-btn danger" title="Cancelar pedido">
                                                    <x-icon name="x" :size="15" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $orders->links('partials.pagination') }}
        @endif

    </div>

@endsection
