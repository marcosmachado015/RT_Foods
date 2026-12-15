@extends('layouts.app')

@php
    $editing = $product->exists;

    // Ingredientes: após erro de validação, volta o que foi digitado
    $ingredients = old('ingredients', $product->ingredients ?? []);

    $placeholders = [
        'pizza'     => 'Ex.: Calabresa, Quatro Queijos, Portuguesa',
        'sanduiche' => 'Ex.: X-Bacon, Da Casa, X-Tudo',
        'outro'     => 'Ex.: Batata frita, Coca-Cola 2L, Petit gâteau',
        'adicional' => 'Ex.: Maionese extra, Coca-Cola lata, Porção de bacon',
    ];

    $suggestions = [
        'Molho de tomate', 'Mussarela', 'Calabresa', 'Cebola', 'Orégano', 'Azeitona',
        'Tomate', 'Presunto', 'Ovo', 'Catupiry', 'Cheddar', 'Frango desfiado', 'Bacon',
        'Milho', 'Ervilha', 'Palmito', 'Provolone', 'Parmesão', 'Gorgonzola', 'Manjericão',
        'Pepperoni', 'Champignon', 'Pimentão', 'Pão', 'Hambúrguer', 'Alface', 'Queijo prato',
        'Maionese da casa', 'Batata palha',
    ];
@endphp

@section('title', $editing ? 'Editar Item' : 'Adicionar Item')
@section('subtitle', $editing ? $product->name . ' • ' . $product->category_label : 'Novo item do cardápio')

@section('content')

    <form method="POST" id="productForm"
          action="{{ $editing ? route('cardapio.update', $product) : route('cardapio.store') }}">

        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="alert-box">
                <x-icon name="circle-alert" :size="18" />
                Verifique os campos destacados abaixo.
            </div>
        @endif

        <div class="split">

            <div class="stack">

                <!-- Categoria -->
                <div class="card">
                    <div class="form-section-title">
                        <x-icon name="tag" :size="18" />
                        Categoria do item <span class="req" style="color: var(--primary)">*</span>
                    </div>

                    <div class="type-options four">
                        @foreach ($categories as $key => $label)
                            <div class="type-option">
                                <input type="radio" name="category" id="cat_{{ $key }}" value="{{ $key }}"
                                       data-placeholder="{{ $placeholders[$key] }}"
                                       @checked(old('category', $product->category) === $key)>
                                <label for="cat_{{ $key }}" class="with-icon">
                                    <x-icon :name="$icons[$key]" :size="24" />
                                    <strong>{{ $label }}</strong>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('category') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <!-- Sabor e ingredientes -->
                <div class="card">
                    <div class="form-section-title">
                        <x-icon name="chef-hat" :size="18" />
                        Sabor e ingredientes
                    </div>

                    <div class="form-grid">
                        <div class="col-12">
                            <label class="field-label" for="name">Nome do sabor <span class="req">*</span></label>
                            <input type="text" id="name" name="name" maxlength="100" required autofocus
                                   class="input @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}"
                                   placeholder="{{ $placeholders[old('category', $product->category)] ?? $placeholders['pizza'] }}">
                            @error('name') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="ingredientInput">Ingredientes</label>

                            <div class="chip-input @error('ingredients') is-invalid @enderror @error('ingredients.*') is-invalid @enderror" id="chipInput">
                                @foreach ($ingredients as $ingredient)
                                    <span class="chip">
                                        {{ $ingredient }}
                                        <button type="button" aria-label="Remover {{ $ingredient }}">×</button>
                                        <input type="hidden" name="ingredients[]" value="{{ $ingredient }}">
                                    </span>
                                @endforeach

                                <input type="text" id="ingredientInput" list="ingredientSuggestions" maxlength="60"
                                       placeholder="Digite um ingrediente e aperte Enter">
                            </div>

                            <datalist id="ingredientSuggestions">
                                @foreach ($suggestions as $suggestion)
                                    <option value="{{ $suggestion }}">
                                @endforeach
                            </datalist>

                            <div class="field-hint">
                                Aperte <strong>Enter</strong> ou <strong>vírgula</strong> para adicionar. Clique no × para remover.
                                Ex.: Calabresa → Molho, Calabresa, Cebola, Mussarela.
                            </div>
                            @error('ingredients') <div class="field-error">{{ $message }}</div> @enderror
                            @error('ingredients.*') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="notes">Observação</label>
                            <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror"
                                      placeholder="Ex.: borda recheada opcional, contém lactose, tamanho 35cm...">{{ old('notes', $product->notes) }}</textarea>
                            @error('notes') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Valores -->
            <div class="stack">
                <div class="card">
                    <div class="form-section-title">
                        <x-icon name="coins" :size="18" />
                        Valores
                    </div>

                    <div class="form-grid">
                        <div class="col-12">
                            <label class="field-label" for="price">Valor do item (venda) <span class="req">*</span></label>
                            <div class="input-prefix">
                                <span>R$</span>
                                <input type="number" id="price" name="price" step="0.01" min="0" required
                                       class="input @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}" placeholder="0,00">
                            </div>
                            @error('price') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="field-label" for="cost">Custo do item</label>
                            <div class="input-prefix">
                                <span>R$</span>
                                <input type="number" id="cost" name="cost" step="0.01" min="0"
                                       class="input @error('cost') is-invalid @enderror"
                                       value="{{ old('cost', $product->cost) }}" placeholder="0,00">
                            </div>
                            <div class="field-hint">Quanto custa produzir: ingredientes, embalagem, gás...</div>
                            @error('cost') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="margin-box" id="marginBox">
                        <div>
                            <small>Lucro por item</small>
                            <strong id="profitValue">R$ 0,00</strong>
                        </div>
                        <div>
                            <small>Margem</small>
                            <strong id="marginValue">—</strong>
                        </div>
                    </div>

                    <div style="margin-top: 18px;">
                        <label class="switch">
                            <input type="hidden" name="active" value="0">
                            <input type="checkbox" name="active" value="1" @checked(old('active', $product->active))>
                            <span class="track"></span>
                            Disponível no cardápio
                        </label>
                    </div>
                </div>

                <div class="form-footer" style="justify-content: stretch;">
                    <a href="{{ route('cardapio.index') }}" class="btn-secondary" style="flex:1; justify-content:center;">Cancelar</a>
                    <button type="submit" class="btn-primary" style="flex:2; justify-content:center;">
                        <x-icon name="save" :size="17" />
                        {{ $editing ? 'Salvar alterações' : 'Adicionar ao cardápio' }}
                    </button>
                </div>
            </div>

        </div>

    </form>

@endsection

@push('scripts')
<script>
    // ---------- Ingredientes em etiquetas ----------
    (function () {
        const box = document.getElementById('chipInput');
        const input = document.getElementById('ingredientInput');

        function existing() {
            return [...box.querySelectorAll('input[type=hidden]')].map(i => i.value.toLowerCase());
        }

        function addChip(value) {
            value = value.trim().replace(/\s+/g, ' ');
            if (!value || value.length > 60 || existing().includes(value.toLowerCase())) return;

            const chip = document.createElement('span');
            chip.className = 'chip';
            chip.textContent = value + ' ';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Remover ' + value);

            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'ingredients[]';
            hidden.value = value;

            chip.append(remove, hidden);
            box.insertBefore(chip, input);
        }

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addChip(input.value);
                input.value = '';
            } else if (e.key === 'Backspace' && !input.value) {
                const chips = box.querySelectorAll('.chip');
                if (chips.length) chips[chips.length - 1].remove();
            }
        });

        // Colar "molho, calabresa, cebola" adiciona tudo de uma vez
        input.addEventListener('paste', function (e) {
            const text = (e.clipboardData || window.clipboardData).getData('text');
            if (text.includes(',')) {
                e.preventDefault();
                text.split(',').forEach(addChip);
            }
        });

        // Escolher uma sugestão da lista já adiciona
        input.addEventListener('change', function () {
            if (input.value.trim()) {
                addChip(input.value);
                input.value = '';
            }
        });

        box.addEventListener('click', function (e) {
            if (e.target.tagName === 'BUTTON') {
                e.target.closest('.chip').remove();
            } else {
                input.focus();
            }
        });

        // Se digitou e não apertou Enter, adiciona ao salvar
        document.getElementById('productForm').addEventListener('submit', function () {
            if (input.value.trim()) {
                addChip(input.value);
                input.value = '';
            }
        });
    })();

    // ---------- Exemplo do nome conforme a categoria ----------
    document.querySelectorAll('input[name=category]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.getElementById('name').placeholder = radio.dataset.placeholder;
        });
    });

    // ---------- Lucro e margem em tempo real ----------
    (function () {
        const price = document.getElementById('price');
        const cost = document.getElementById('cost');
        const box = document.getElementById('marginBox');
        const brl = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

        function update() {
            const p = parseFloat(price.value) || 0;
            const c = parseFloat(cost.value) || 0;
            const profit = p - c;

            document.getElementById('profitValue').textContent = brl(profit);
            document.getElementById('marginValue').textContent = p > 0
                ? (profit / p * 100).toLocaleString('pt-BR', { maximumFractionDigits: 1 }) + '%'
                : '—';

            box.classList.toggle('negative', profit < 0);
            box.classList.toggle('low', profit >= 0 && p > 0 && profit / p < 0.3);
        }

        price.addEventListener('input', update);
        cost.addEventListener('input', update);
        update();
    })();
</script>
@endpush
