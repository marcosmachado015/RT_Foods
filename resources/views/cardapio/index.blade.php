@extends('layouts.app')

@section('title', 'Cardápio')
@section('subtitle', 'Sabores, ingredientes, valores e custos dos itens')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
@endphp

@section('content')

    <!-- Resumo -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="book-open" /></div>
            <div>
                <small>Itens no cardápio</small>
                <strong>{{ $activeCount }}</strong>
                <small style="margin: 2px 0 0">{{ $total }} cadastrado(s)</small>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="pizza" /></div>
            <div>
                <small>Pizzas</small>
                <strong>{{ $counts['pizza'] ?? 0 }}</strong>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="sandwich" /></div>
            <div>
                <small>Sanduíches</small>
                <strong>{{ $counts['sanduiche'] ?? 0 }}</strong>
            </div>
        </div>

        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="percent" /></div>
            <div>
                <small>Margem média</small>
                <strong>{{ $averageMargin !== null ? number_format($averageMargin, 1, ',', '.') . '%' : '—' }}</strong>
            </div>
        </div>
    </section>

    <div class="card">

        <div class="page-actions" style="margin-bottom: 14px;">
            <nav class="tabs">
                <a href="{{ route('cardapio.index', array_filter(['busca' => $filters['search']])) }}"
                   class="tab {{ ! $filters['category'] ? 'active' : '' }}">
                    Todos <span>{{ $total }}</span>
                </a>
                @foreach ($categories as $key => $label)
                    <a href="{{ route('cardapio.index', array_filter(['categoria' => $key, 'busca' => $filters['search']])) }}"
                       class="tab {{ $filters['category'] === $key ? 'active' : '' }}">
                        <x-icon :name="$icons[$key]" :size="15" />
                        {{ \App\Models\Product::CATEGORY_PLURALS[$key] ?? $label }}
                        <span>{{ $counts[$key] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('cardapio.create', array_filter(['categoria' => $filters['category']])) }}" class="btn-primary">
                <x-icon name="plus" :size="17" />
                Adicionar Item
            </a>
        </div>

        <form class="filters" method="GET" action="{{ route('cardapio.index') }}">
            @if ($filters['category'])
                <input type="hidden" name="categoria" value="{{ $filters['category'] }}">
            @endif
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}"
                       placeholder="Buscar por sabor ou ingrediente (ex.: calabresa, catupiry)...">
            </div>
            <button type="submit" class="btn-secondary">Buscar</button>
        </form>

        @if ($products->isEmpty())

            <div class="empty-state">
                <div class="icon-box"><x-icon name="chef-hat" :size="26" /></div>
                <strong>Nenhum item encontrado</strong>
                @if ($filters['search'])
                    Nenhum sabor ou ingrediente corresponde a "{{ $filters['search'] }}".
                @else
                    Clique em "Adicionar Item" para cadastrar o primeiro sabor.
                @endif
            </div>

        @else

            <div class="product-grid">
                @foreach ($products as $product)
                    <article class="product-card {{ $product->active ? '' : 'inactive' }}">

                        <div class="product-top">
                            <div class="icon-box"><x-icon :name="$product->category_icon" :size="19" /></div>
                            <div class="product-title">
                                <h3>{{ $product->name }}</h3>
                                <small>
                                    {{ $product->category_label }}
                                    @unless ($product->active) • <span style="color:#FF7B7B">Fora do cardápio</span> @endunless
                                </small>
                            </div>
                            <div class="product-price">{{ $brl($product->price) }}</div>
                        </div>

                        <div class="ingredients">
                            @forelse ($product->ingredients ?? [] as $ingredient)
                                <span class="chip">{{ $ingredient }}</span>
                            @empty
                                <span class="no-ingredients">Sem ingredientes cadastrados</span>
                            @endforelse
                        </div>

                        @if ($product->notes)
                            <p class="product-notes">{{ \Illuminate\Support\Str::limit($product->notes, 110) }}</p>
                        @endif

                        <div class="product-foot">
                            <div class="product-numbers">
                                <span>Custo <strong>{{ $brl($product->cost) }}</strong></span>
                                <span>Lucro <strong class="{{ $product->profit < 0 ? 'neg' : 'pos' }}">{{ $brl($product->profit) }}</strong></span>
                                @if ($product->margin !== null)
                                    <span class="margin-badge {{ $product->margin < 30 ? 'low' : '' }}">
                                        {{ number_format($product->margin, 1, ',', '.') }}%
                                    </span>
                                @endif
                            </div>

                            <div class="row-actions">
                                <a href="{{ route('cardapio.edit', $product) }}" class="action-btn" title="Editar">
                                    <x-icon name="pencil" :size="15" />
                                </a>
                                <form action="{{ route('cardapio.destroy', $product) }}" method="POST"
                                      data-confirm="Remover {{ $product->name }} do cardápio?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn danger" title="Excluir">
                                        <x-icon name="trash-2" :size="15" />
                                    </button>
                                </form>
                            </div>
                        </div>

                    </article>
                @endforeach
            </div>

        @endif

    </div>

@endsection
