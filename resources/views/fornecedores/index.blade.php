@extends('layouts.app')

@section('title', 'Fornecedores')
@section('subtitle', 'Cadastro dos seus fornecedores de insumos, bebidas e serviços')

@section('content')

    <div class="page-actions">
        <div>
            <h2>{{ $totalActive }} fornecedor(es) ativo(s)</h2>
            <p>{{ $total }} cadastrado(s) no total</p>
        </div>

        <a href="{{ route('fornecedores.create') }}" class="btn-primary">
            <x-icon name="plus" :size="17" />
            Novo Fornecedor
        </a>
    </div>

    <div class="card">

        <form class="filters" method="GET" action="{{ route('fornecedores.index') }}">
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}"
                       placeholder="Buscar por nome, CNPJ ou contato...">
            </div>

            <select name="categoria" class="input" onchange="this.form.submit()">
                <option value="">Todas as categorias</option>
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected($filters['category'] === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="status" class="input" onchange="this.form.submit()">
                <option value="ativos" @selected($filters['status'] === 'ativos')>Somente ativos</option>
                <option value="inativos" @selected($filters['status'] === 'inativos')>Somente inativos</option>
                <option value="todos" @selected($filters['status'] === 'todos')>Todos</option>
            </select>

            <button type="submit" class="btn-secondary">Filtrar</button>
        </form>

        @if ($suppliers->isEmpty())

            <div class="empty-state">
                <div class="icon-box"><x-icon name="handshake" :size="26" /></div>
                <strong>Nenhum fornecedor encontrado</strong>
                @if ($filters['search'] || $filters['category'])
                    Tente mudar os filtros da busca.
                @else
                    Cadastre o primeiro fornecedor clicando em "Novo Fornecedor".
                @endif
            </div>

        @else

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fornecedor</th>
                            <th>Categoria</th>
                            <th>Contato</th>
                            <th>Telefone</th>
                            <th>Cidade</th>
                            <th>Status</th>
                            <th class="right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td>
                                    <strong>{{ $supplier->display_name }}</strong>
                                    @if ($supplier->trade_name || $supplier->document)
                                        <span class="muted">
                                            {{ $supplier->trade_name ? $supplier->name : '' }}
                                            {{ $supplier->trade_name && $supplier->document ? '•' : '' }}
                                            {{ $supplier->document }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $supplier->category_label }}</td>
                                <td>
                                    {{ $supplier->contact_name ?: '—' }}
                                    @if ($supplier->email)
                                        <span class="muted">{{ $supplier->email }}</span>
                                    @endif
                                </td>
                                <td>{{ $supplier->phone ?: '—' }}</td>
                                <td>{{ $supplier->city ?: '—' }}</td>
                                <td>
                                    @if ($supplier->active)
                                        <span class="status status-concluido">Ativo</span>
                                    @else
                                        <span class="badge-off">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('fornecedores.edit', $supplier) }}" class="action-btn" title="Editar">
                                            <x-icon name="pencil" :size="15" />
                                        </a>

                                        <form action="{{ route('fornecedores.destroy', $supplier) }}" method="POST"
                                              data-confirm="Excluir o fornecedor {{ $supplier->display_name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn danger" title="Excluir">
                                                <x-icon name="trash-2" :size="15" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $suppliers->links('partials.pagination') }}

        @endif

    </div>

@endsection
