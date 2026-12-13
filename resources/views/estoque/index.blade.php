@extends('layouts.app')

@section('title', 'Estoque')
@section('subtitle', 'Entrada de produtos, quantidades e validades')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');

    // Valores do formulário: edição, erro de validação ou novo lançamento
    $form = [
        'name'        => old('name', $editing?->name),
        'unit'        => old('unit', $editing?->unit ?? 'un'),
        'quantity'    => old('quantity', $editing ? ($editing->unit === 'un' ? (int) $editing->quantity : (float) $editing->quantity) : null),
        'unit_price'  => old('unit_price', $editing?->unit_price),
        'entry_date'  => old('entry_date', $editing?->entry_date?->format('Y-m-d') ?? now()->format('Y-m-d')),
        'expiry_date' => old('expiry_date', $editing?->expiry_date?->format('Y-m-d')),
    ];

    $expiry = [
        'vencido'      => ['status-cancelado-red', 'Vencido'],
        'vencendo'     => ['status-retirada', 'Vence em breve'],
        'ok'           => ['status-concluido', 'No prazo'],
        'sem_validade' => ['badge-off', 'Sem validade'],
    ];
@endphp

@section('content')

    <!-- Resumo -->
    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="package" /></div>
            <div>
                <small>Lançamentos no estoque</small>
                <strong>{{ $summary['count'] }}</strong>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div>
                <small>Valor em estoque</small>
                <strong>{{ $brl($summary['value']) }}</strong>
            </div>
        </div>
        <a href="{{ route('estoque.index', ['validade' => 'vencendo']) }}" class="card mini-stat">
            <div class="icon-box" style="background: var(--warning-soft); color: var(--warning);"><x-icon name="timer" /></div>
            <div>
                <small>Vencem em até 7 dias</small>
                <strong class="{{ $summary['expiring'] ? 'warning' : '' }}">{{ $summary['expiring'] }}</strong>
            </div>
        </a>
        <a href="{{ route('estoque.index', ['validade' => 'vencidos']) }}" class="card mini-stat">
            <div class="icon-box" style="background: rgba(255,90,90,.12); color: #FF7B7B;"><x-icon name="circle-alert" /></div>
            <div>
                <small>Vencidos</small>
                <strong style="{{ $summary['expired'] ? 'color:#FF7B7B' : '' }}">{{ $summary['expired'] }}</strong>
            </div>
        </a>
    </section>

    <!-- Formulário de entrada -->
    <div class="card form-section {{ $editing ? 'editing-card' : '' }}">
        <div class="form-section-title">
            <x-icon :name="$editing ? 'pencil' : 'plus'" :size="18" />
            {{ $editing ? 'Editando: ' . $editing->name : 'Entrada de produto' }}
        </div>

        <form method="POST" action="{{ $editing ? route('estoque.update', $editing) : route('estoque.store') }}" id="stockForm">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="form-grid stock-form">
                <div class="col-4">
                    <label class="field-label" for="name">Produto <span class="req">*</span></label>
                    <input type="text" id="name" name="name" list="stockNames" maxlength="120" required
                           class="input @error('name') is-invalid @enderror" value="{{ $form['name'] }}"
                           placeholder="Ex.: Mussarela, Farinha, Coca-Cola 2L" {{ $editing ? '' : 'autofocus' }}>
                    <datalist id="stockNames">
                        @foreach ($names as $name)
                            <option value="{{ $name }}">
                        @endforeach
                    </datalist>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-2">
                    <label class="field-label">Medida <span class="req">*</span></label>
                    <div class="seg">
                        <input type="radio" name="unit" id="unit_un" value="un" @checked($form['unit'] === 'un')>
                        <label for="unit_un">Unidade</label>
                        <input type="radio" name="unit" id="unit_kg" value="kg" @checked($form['unit'] === 'kg')>
                        <label for="unit_kg">Kg</label>
                    </div>
                </div>

                <div class="col-2">
                    <label class="field-label" for="quantity">Quantidade <span class="req">*</span></label>
                    <div class="input-suffix">
                        <input type="number" id="quantity" name="quantity" min="0" required
                               class="input @error('quantity') is-invalid @enderror" value="{{ $form['quantity'] }}">
                        <span id="qtySuffix">un</span>
                    </div>
                    @error('quantity') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-2">
                    <label class="field-label" for="unit_price"><span id="priceLabel">Valor por unidade</span> <span class="req">*</span></label>
                    <div class="input-prefix">
                        <span>R$</span>
                        <input type="number" id="unit_price" name="unit_price" step="0.01" min="0" required
                               class="input @error('unit_price') is-invalid @enderror" value="{{ $form['unit_price'] }}"
                               placeholder="0,00">
                    </div>
                    @error('unit_price') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-2 total-preview">
                    <label class="field-label">Total do lançamento</label>
                    <strong id="totalPreview">R$ 0,00</strong>
                </div>

                <div class="col-3">
                    <label class="field-label" for="entry_date">Data de entrada <span class="req">*</span></label>
                    <input type="date" id="entry_date" name="entry_date" required max="{{ now()->format('Y-m-d') }}"
                           class="input @error('entry_date') is-invalid @enderror" value="{{ $form['entry_date'] }}">
                    @error('entry_date') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-3">
                    <label class="field-label" for="expiry_date">Data de validade</label>
                    <input type="date" id="expiry_date" name="expiry_date"
                           class="input @error('expiry_date') is-invalid @enderror" value="{{ $form['expiry_date'] }}">
                    @error('expiry_date') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-6 stock-actions">
                    @if ($editing)
                        <a href="{{ route('estoque.index') }}" class="btn-secondary">Cancelar</a>
                    @endif
                    <button type="submit" class="btn-primary">
                        <x-icon name="save" :size="17" />
                        {{ $editing ? 'Salvar alterações' : 'Lançar no estoque' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Lista -->
    <div class="card">
        <form class="filters" method="GET" action="{{ route('estoque.index') }}">
            <div class="field">
                <x-icon name="search" :size="17" />
                <input type="search" name="busca" class="input" value="{{ $filters['search'] }}" placeholder="Buscar produto...">
            </div>

            <select name="validade" class="input" onchange="this.form.submit()">
                <option value="">Todas as validades</option>
                <option value="vencendo" @selected($filters['filter'] === 'vencendo')>Vencem em até 7 dias</option>
                <option value="vencidos" @selected($filters['filter'] === 'vencidos')>Vencidos</option>
            </select>

            <button type="submit" class="btn-secondary">Filtrar</button>
        </form>

        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="icon-box"><x-icon name="package" :size="26" /></div>
                <strong>Nenhum produto no estoque</strong>
                @if ($filters['search'] || $filters['filter'])
                    Nenhum resultado para esse filtro.
                @else
                    Use o formulário acima para lançar a primeira entrada.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th class="right">Quantidade</th>
                            <th class="right">Valor</th>
                            <th class="right">Total</th>
                            <th>Entrada</th>
                            <th>Validade</th>
                            <th class="right">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php [$expiryClass, $expiryLabel] = $expiry[$item->expiry_status]; @endphp
                            <tr class="{{ $editing && $editing->id === $item->id ? 'row-editing' : '' }}">
                                <td><strong>{{ $item->name }}</strong></td>
                                <td class="right">{{ $item->quantity_label }}</td>
                                <td class="right">
                                    {{ $brl($item->unit_price) }}
                                    <span class="muted">por {{ $item->unit === 'kg' ? 'kg' : 'unidade' }}</span>
                                </td>
                                <td class="right"><strong>{{ $brl($item->total_value) }}</strong></td>
                                <td>{{ $item->entry_date->format('d/m/Y') }}</td>
                                <td>
                                    @if ($item->expiry_date)
                                        {{ $item->expiry_date->format('d/m/Y') }}
                                    @endif
                                    <span class="status {{ $expiryClass }}" style="margin-left: 4px;">{{ $expiryLabel }}</span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('estoque.index', array_merge(request()->query(), ['editar' => $item->id])) }}"
                                           class="action-btn" title="Editar">
                                            <x-icon name="pencil" :size="15" />
                                        </a>
                                        <form method="POST" action="{{ route('estoque.destroy', $item) }}"
                                              data-confirm="Remover {{ $item->name }} do estoque?">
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

            {{ $items->links('partials.pagination') }}
        @endif
    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const qty = document.getElementById('quantity');
        const price = document.getElementById('unit_price');
        const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

        function unit() {
            return document.querySelector('input[name=unit]:checked').value;
        }

        // Unidade: só números inteiros. Kg: aceita gramas (0,001)
        function updateUnit() {
            const isKg = unit() === 'kg';
            qty.step = isKg ? '0.001' : '1';
            qty.placeholder = isKg ? '0,000' : '0';
            document.getElementById('qtySuffix').textContent = isKg ? 'kg' : 'un';
            document.getElementById('priceLabel').textContent = isKg ? 'Valor por kg' : 'Valor por unidade';
            updateTotal();
        }

        function updateTotal() {
            const total = (parseFloat(qty.value) || 0) * (parseFloat(price.value) || 0);
            document.getElementById('totalPreview').textContent = brl(total);
        }

        document.querySelectorAll('input[name=unit]').forEach(r => r.addEventListener('change', updateUnit));
        qty.addEventListener('input', updateTotal);
        price.addEventListener('input', updateTotal);
        updateUnit();

        @if ($editing)
            document.getElementById('stockForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        @endif
    })();
</script>
@endpush
