@extends('layouts.app')

@section('title', 'Ficha do Cliente')
@section('subtitle', $customer->name)

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
    $first = $stats['first'] ? \Illuminate\Support\Carbon::parse($stats['first']) : null;
    $last = $stats['last'] ? \Illuminate\Support\Carbon::parse($stats['last']) : null;

    $statusClass = [
        'recebido'  => 'status-recebido',
        'preparo'   => 'status-preparo',
        'entrega'   => 'status-entrega',
        'retirada'  => 'status-retirada',
        'concluido' => 'status-concluido',
        'cancelado' => 'badge-off',
    ];
@endphp

@section('content')

    <div class="card form-section">
        <div class="profile-head">
            <div class="profile-avatar">{{ $customer->initials }}</div>

            <div>
                <h2>
                    {{ $customer->name }}
                    @if ($stats['count'] >= 5)
                        <span class="vip-tag">Cliente VIP</span>
                    @endif
                </h2>
                <div class="profile-meta">
                    @if ($customer->phone)
                        <span><x-icon name="phone" :size="14" /> {{ $customer->phone }}</span>
                    @endif
                    @if ($customer->address)
                        <span><x-icon name="truck" :size="14" /> {{ $customer->address }}</span>
                    @endif
                    @if ($first)
                        <span><x-icon name="calendar-days" :size="14" /> Cliente desde {{ $first->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>

            <div class="actions">
                @if ($customer->whatsapp_url)
                    <a href="{{ $customer->whatsapp_url }}" target="_blank" rel="noopener" class="btn-secondary btn-sm wa">
                        <x-icon name="phone" :size="15" /> WhatsApp
                    </a>
                @endif
                <a href="{{ route('clientes.edit', $customer) }}" class="btn-secondary btn-sm">
                    <x-icon name="pencil" :size="15" /> Editar
                </a>
                <a href="{{ route('pedidos.create', ['cliente' => $customer->id]) }}" class="btn-primary btn-sm">
                    <x-icon name="plus" :size="15" /> Novo pedido
                </a>
            </div>
        </div>
    </div>

    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="shopping-cart" /></div>
            <div><small>Pedidos</small><strong>{{ $stats['count'] }}</strong></div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="trending-up" /></div>
            <div><small>Total gasto</small><strong>{{ $brl($stats['total']) }}</strong></div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div><small>Ticket médio</small><strong>{{ $brl($stats['ticket']) }}</strong></div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="clock" /></div>
            <div>
                <small>Último pedido</small>
                <strong>{{ $last ? $last->format('d/m') : '—' }}</strong>
                @if ($last)<small style="margin: 2px 0 0">{{ $last->diffForHumans() }}</small>@endif
            </div>
        </div>
    </section>

    <div class="split">
        <div class="card">
            <h2 class="card-title">Histórico de pedidos</h2>

            @if ($orders->isEmpty())
                <div class="empty-mini">Este cliente ainda não fez pedidos.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nº</th>
                                <th>Data</th>
                                <th>Itens</th>
                                <th class="right">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="order-id">#{{ $order->id }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td style="white-space: normal;">
                                        @foreach ($order->items as $item)
                                            <div>{{ $item->summary }}</div>
                                        @endforeach
                                    </td>
                                    <td class="right"><strong>{{ $brl($order->total) }}</strong></td>
                                    <td><span class="status {{ $statusClass[$order->status] ?? '' }}">{{ $order->status_label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card">
                <h2 class="card-title">Favoritos</h2>
                @forelse ($favorites as $i => $fav)
                    <div class="fav-row">
                        <span class="rank">{{ $i + 1 }}</span>
                        <strong>{{ $fav['name'] }}</strong>
                        <small>{{ number_format($fav['qty'], $fav['qty'] == floor($fav['qty']) ? 0 : 1, ',', '.') }}x</small>
                    </div>
                @empty
                    <div class="empty-mini">Ainda sem preferências registradas.</div>
                @endforelse
            </div>

            <div class="card">
                <h2 class="card-title">Observações</h2>
                <p class="product-notes" style="font-size: 13px;">
                    {{ $customer->notes ?: 'Nenhuma observação. Use "Editar" para anotar preferências, alergias ou referências de entrega.' }}
                </p>
            </div>
        </div>
    </div>

@endsection
