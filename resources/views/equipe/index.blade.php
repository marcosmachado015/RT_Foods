@extends('layouts.app')

@section('title', 'Equipe')
@section('subtitle', 'Funcionários e freelancers • Dias trabalhados e valores a pagar')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
@endphp

@section('content')

    <!-- Resumo -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="users" /></div>
            <div>
                <small>Equipe ativa</small>
                <strong>{{ $summary['active'] }}</strong>
                <small style="margin: 2px 0 0">{{ $summary['freelancers'] }} freelancer(s)</small>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="calendar-check" /></div>
            <div>
                <small>Dias trabalhados no mês</small>
                <strong>{{ $summary['days_month'] }}</strong>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="wallet" /></div>
            <div>
                <small>Total a pagar</small>
                <strong class="{{ $summary['pending_total'] > 0 ? 'warning' : '' }}">{{ $brl($summary['pending_total']) }}</strong>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="banknote" /></div>
            <div>
                <small>Pago no mês</small>
                <strong>{{ $brl($summary['paid_month']) }}</strong>
            </div>
        </div>
    </section>

    <div class="card">

        <div class="page-actions" style="margin-bottom: 14px;">
            <h2>Colaboradores</h2>
            <a href="{{ route('equipe.create') }}" class="btn-primary">
                <x-icon name="user-plus" :size="17" />
                Novo Colaborador
            </a>
        </div>

        <form class="filters" method="GET" action="{{ route('equipe.index') }}">
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}"
                       placeholder="Buscar por nome, função ou telefone...">
            </div>

            <select name="tipo" class="input" onchange="this.form.submit()">
                <option value="">Funcionários e freelancers</option>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected($filters['type'] === $key)>Somente {{ mb_strtolower($label) }}s</option>
                @endforeach
            </select>

            <select name="status" class="input" onchange="this.form.submit()">
                <option value="ativos" @selected($filters['status'] === 'ativos')>Somente ativos</option>
                <option value="inativos" @selected($filters['status'] === 'inativos')>Somente inativos</option>
                <option value="todos" @selected($filters['status'] === 'todos')>Todos</option>
            </select>

            <button type="submit" class="btn-secondary">Filtrar</button>
        </form>

        @if ($members->isEmpty())

            <div class="empty-state">
                <div class="icon-box"><x-icon name="id-card" :size="26" /></div>
                <strong>Nenhum colaborador encontrado</strong>
                Cadastre funcionários e freelancers para controlar os dias trabalhados e os pagamentos.
            </div>

        @else

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Função</th>
                            <th class="right">Diária</th>
                            <th class="right">Dias a pagar</th>
                            <th class="right">Valor a pagar</th>
                            <th class="right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td>
                                    <a href="{{ route('equipe.show', $member) }}"><strong>{{ $member->name }}</strong></a>
                                    <span class="muted">
                                        {{ $member->phone ?: 'Sem telefone' }}
                                        @unless ($member->active) • Inativo @endunless
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-type {{ $member->type }}">{{ $member->type_label }}</span>
                                </td>
                                <td>{{ $member->role }}</td>
                                <td class="right">{{ $brl($member->daily_rate) }}</td>
                                <td class="right">{{ $member->pending_days }}</td>
                                <td class="right">
                                    @if ($member->pending_amount > 0)
                                        <span class="money-pending">{{ $brl($member->pending_amount) }}</span>
                                    @else
                                        <span style="color: var(--muted)">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('equipe.show', $member) }}" class="action-btn" title="Dias e pagamentos">
                                            <x-icon name="calendar-days" :size="15" />
                                        </a>
                                        <a href="{{ route('equipe.edit', $member) }}" class="action-btn" title="Editar cadastro">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $members->links('partials.pagination') }}

        @endif

    </div>

@endsection
