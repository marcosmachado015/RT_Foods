@extends('layouts.app')

@section('title', 'Clientes')
@section('subtitle', 'Cadastrados automaticamente a cada pedido • histórico e preferências')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
@endphp

@section('content')

    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="users" /></div>
            <div>
                <small>Clientes cadastrados</small>
                <strong>{{ number_format($summary['total'], 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="user-plus" /></div>
            <div>
                <small>Novos neste mês</small>
                <strong>{{ $summary['new_month'] }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="trending-up" /></div>
            <div>
                <small>Recorrentes (2+ pedidos)</small>
                <strong>{{ $summary['recurring'] }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box" style="background: var(--warning-soft); color: var(--warning);"><x-icon name="timer" /></div>
            <div>
                <small>Sumidos há +30 dias</small>
                <strong class="{{ $summary['inactive'] ? 'warning' : '' }}">{{ $summary['inactive'] }}</strong>
                <small style="margin: 2px 0 0">Bom público para promoção</small>
            </div>
        </div>
    </section>

    <div class="card">
        <div class="page-actions" style="margin-bottom: 14px;">
            <h2>Clientes</h2>
            <a href="{{ route('clientes.create') }}" class="btn-primary">
                <x-icon name="user-plus" :size="17" /> Novo Cliente
            </a>
        </div>

        <form class="filters" method="GET" action="{{ route('clientes.index') }}">
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}"
                       placeholder="Buscar por nome, telefone ou endereço...">
            </div>

            <select name="ordem" class="input" onchange="this.form.submit()">
                @foreach ($sorts as $key => $label)
                    <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-secondary">Buscar</button>
        </form>

        @if ($customers->isEmpty())
            <div class="empty-state">
                <div class="icon-box"><x-icon name="users" :size="26" /></div>
                <strong>Nenhum cliente encontrado</strong>
                Os clientes são cadastrados automaticamente quando você registra um pedido.
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Endereço</th>
                            <th class="right">Pedidos</th>
                            <th class="right">Total gasto</th>
                            <th>Último pedido</th>
                            <th class="right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            @php
                                $last = $customer->last_order_at ? \Illuminate\Support\Carbon::parse($customer->last_order_at) : null;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('clientes.show', $customer) }}" class="customer-cell">
                                        <span class="mini-avatar">{{ $customer->initials }}</span>
                                        <span>
                                            <strong>{{ $customer->name }}</strong>
                                            <span class="muted">{{ $customer->phone ?: 'Sem telefone' }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td style="white-space: normal; max-width: 260px;">
                                    {{ $customer->address ? \Illuminate\Support\Str::limit($customer->address, 45) : '—' }}
                                </td>
                                <td class="right">
                                    {{ $customer->orders_count }}
                                    @if ($customer->orders_count >= 5)
                                        <span class="vip-tag">VIP</span>
                                    @endif
                                </td>
                                <td class="right"><strong>{{ $brl($customer->orders_total) }}</strong></td>
                                <td>
                                    @if ($last)
                                        {{ $last->format('d/m/Y') }}
                                        <span class="muted">{{ $last->diffForHumans() }}</span>
                                    @else
                                        <span style="color: var(--muted)">Nunca pediu</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        @if ($customer->whatsapp_url)
                                            <a href="{{ $customer->whatsapp_url }}" target="_blank" rel="noopener" class="action-btn wa" title="Abrir WhatsApp">
                                                <x-icon name="phone" :size="15" />
                                            </a>
                                        @endif
                                        <a href="{{ route('pedidos.create', ['cliente' => $customer->id]) }}" class="action-btn" title="Novo pedido para este cliente">
                                            <x-icon name="plus" :size="15" />
                                        </a>
                                        <a href="{{ route('clientes.show', $customer) }}" class="action-btn" title="Ver ficha">
                                            <x-icon name="eye" :size="15" />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $customers->links('partials.pagination') }}
        @endif
    </div>

@endsection
