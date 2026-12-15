@extends('layouts.app')

@section('title', 'Novo Pedido')
@section('subtitle', 'Registre o pedido em poucos cliques • F2 finaliza • Alt+4 adicionais')

@section('content')

    @if ($errors->any())
        <div class="alert-box">
            <x-icon name="circle-alert" :size="18" />
            <div>
                <strong>Não foi possível registrar o pedido:</strong>
                <ul style="margin: 4px 0 0 18px;">
                    @foreach ($errors->unique() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if ($products->isEmpty())
        <div class="alert-box">
            <x-icon name="circle-alert" :size="18" />
            <div>
                Nenhum item ativo no cardápio.
                <a href="{{ route('cardapio.create') }}" style="text-decoration: underline;">Cadastre os sabores</a>
                para começar a registrar pedidos.
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('pedidos.store') }}" id="orderForm" autocomplete="off">
        @csrf
        <input type="hidden" name="items" id="itemsInput" value="{{ old('items', '[]') }}">

        <div class="pdv">

            <!-- ======================= COLUNA ESQUERDA ======================= -->
            <div class="stack">

                <!-- CLIENTE -->
                <div class="card">
                    <div class="pos-step"><span>1</span> Cliente</div>

                    <div class="form-grid">
                        <div class="col-5">
                            <label class="field-label" for="customer_name">Nome do cliente <span class="req">*</span></label>
                            <input type="text" id="customer_name" name="customer_name" list="customersList"
                                   class="input @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name', $prefill['name'] ?? '') }}" maxlength="100" required autofocus
                                   placeholder="Digite o nome (clientes anteriores aparecem na lista)">
                            <datalist id="customersList">
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer['name'] }}">{{ $customer['phone'] }}</option>
                                @endforeach
                            </datalist>
                        </div>

                        <div class="col-3">
                            <label class="field-label" for="customer_phone">Telefone</label>
                            <input type="text" id="customer_phone" name="customer_phone" class="input"
                                   value="{{ old('customer_phone', $prefill['phone'] ?? '') }}" maxlength="20" data-mask="phone"
                                   placeholder="(00) 00000-0000">
                        </div>

                        <div class="col-4">
                            <label class="field-label">Tipo</label>
                            <div class="seg" id="typeSeg">
                                @foreach ($types as $key => $label)
                                    <input type="radio" name="type" id="type_{{ $key }}" value="{{ $key }}"
                                           @checked(old('type', $prefill['type'] ?? 'delivery') === $key)>
                                    <label for="type_{{ $key }}">{{ $label }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12" id="addressRow">
                            <label class="field-label" for="address">Endereço de entrega <span class="req">*</span></label>
                            <input type="text" id="address" name="address" maxlength="255"
                                   class="input @error('address') is-invalid @enderror"
                                   value="{{ old('address', $prefill['address'] ?? '') }}" placeholder="Rua, número, bairro e referência">
                        </div>

                        <div class="col-3" id="tableRow" hidden>
                            <label class="field-label" for="table_number">Mesa</label>
                            <input type="text" id="table_number" name="table_number" maxlength="10" list="tablesList"
                                   class="input" value="{{ old('table_number', $prefill['table'] ?? '') }}" placeholder="Nº da mesa">
                            <datalist id="tablesList">
                                @foreach ($tables as $number)
                                    <option value="{{ $number }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                </div>

                <!-- ITENS -->
                <div class="card">
                    <div class="pos-step">
                        <span>2</span> Itens do pedido
                        <div class="cat-tabs" id="catTabs">
                            <button type="button" class="cat-tab active" data-cat="pizza">
                                <x-icon name="pizza" :size="20" /> Pizza <kbd>Alt+1</kbd>
                            </button>
                            <button type="button" class="cat-tab" data-cat="sanduiche">
                                <x-icon name="sandwich" :size="20" /> Sanduíche <kbd>Alt+2</kbd>
                            </button>
                            <button type="button" class="cat-tab" data-cat="outro">
                                <x-icon name="utensils-crossed" :size="20" /> Outros <kbd>Alt+3</kbd>
                            </button>
                            <button type="button" class="cat-tab" data-cat="adicional">
                                <x-icon name="circle-plus" :size="20" /> Adicionais <kbd>Alt+4</kbd>
                            </button>
                        </div>
                    </div>

                    <!-- MONTADOR DE PIZZA -->
                    <div id="pizzaPanel">

                        <div class="pizza-builder">

                            <div class="pizza-visual-wrap">
                                <div class="pizza-visual whole" id="pizzaVisual">
                                    <div class="half left"><span id="visualLeft">Escolha o sabor</span></div>
                                    <div class="half right"><span id="visualRight"></span></div>
                                </div>
                                <div class="pizza-border-tag" id="visualBorder">Sem borda</div>
                            </div>

                            <div class="pizza-fields">
                                <div class="half-row">
                                    <div class="half-field">
                                        <label class="field-label" for="half1">1ª metade (ou pizza inteira) <span class="req">*</span></label>
                                        <select id="half1" class="input"></select>
                                        <div class="ing-hint" id="half1Hint"></div>
                                    </div>

                                    <button type="button" class="swap-btn" id="swapHalves" title="Trocar as metades">⇄</button>

                                    <div class="half-field">
                                        <label class="field-label" for="half2">2ª metade</label>
                                        <select id="half2" class="input"></select>
                                        <div class="ing-hint" id="half2Hint"></div>
                                    </div>
                                </div>

                                <label class="field-label" style="margin-top: 4px;">Borda</label>
                                <div class="border-chips" id="borderChips">
                                    <button type="button" class="border-chip active" data-border="">Sem borda</button>
                                    @foreach ($borders as $name => $price)
                                        <button type="button" class="border-chip" data-border="{{ $name }}" data-price="{{ $price }}">
                                            {{ $name }}
                                            @if ($price > 0)<small>+{{ number_format($price, 2, ',', '.') }}</small>@endif
                                        </button>
                                    @endforeach
                                    <button type="button" class="border-chip" data-border="__outro">Outro…</button>
                                </div>

                                <div class="form-grid" id="borderExtra" hidden style="margin-top: 10px;">
                                    <div class="col-8" id="borderOtherWrap" hidden>
                                        <input type="text" id="borderOther" class="input" maxlength="60"
                                               placeholder="Qual borda? Ex.: Cream cheese, Doce de leite...">
                                    </div>
                                    <div class="col-4">
                                        <div class="input-prefix">
                                            <span>+R$</span>
                                            <input type="number" id="borderPrice" class="input" step="0.01" min="0" value="0"
                                                   title="Valor da borda" style="padding-left: 46px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="builder-foot">
                            <div class="price-field">
                                <label class="field-label" for="pizzaPrice">
                                    Valor da pizza
                                    <span class="custom-tag" id="customTag" hidden>personalizado</span>
                                </label>
                                <div class="input-prefix">
                                    <span>R$</span>
                                    <input type="number" id="pizzaPrice" class="input" step="0.01" min="0" value="0">
                                </div>
                                <div class="field-hint" id="priceHint">Meio a meio: vale o sabor de maior valor.</div>
                            </div>

                            <div class="qty-field">
                                <label class="field-label">Qtd.</label>
                                <div class="stepper">
                                    <button type="button" data-step="-1">−</button>
                                    <input type="number" id="pizzaQty" value="1" min="1" max="99">
                                    <button type="button" data-step="1">+</button>
                                </div>
                            </div>

                            <div class="notes-field">
                                <label class="field-label" for="pizzaNotes">Observação</label>
                                <input type="text" id="pizzaNotes" class="input" maxlength="255"
                                       placeholder="Ex.: sem cebola, bem assada">
                            </div>

                            <button type="button" class="btn-primary add-btn" id="addPizza">
                                <x-icon name="plus" :size="18" />
                                <span id="addPizzaText">Adicionar</span>
                            </button>
                        </div>
                        <div class="shortcut-hint"><kbd>Ctrl</kbd>+<kbd>Enter</kbd> adiciona a pizza</div>
                    </div>

                    <!-- SANDUÍCHES / OUTROS -->
                    <div id="productsPanel" hidden>
                        <div class="filters" style="margin-bottom: 12px;">
                            <div class="field">
                                <x-icon name="search" :size="17" />
                                <input type="search" id="productSearch" class="input" placeholder="Filtrar itens...">
                            </div>
                        </div>
                        <div class="tile-grid" id="productTiles"></div>
                        <div class="shortcut-hint">Clique no item para adicionar. Clique de novo para somar a quantidade.</div>
                    </div>
                </div>
            </div>

            <!-- ======================= COLUNA DIREITA: RESUMO ======================= -->
            <aside class="pos-summary">
                <div class="card">
                    <div class="pos-step" style="margin-bottom: 12px;">
                        <span>3</span> Resumo do pedido
                        <button type="button" class="link-btn" id="clearCart">Limpar</button>
                    </div>

                    <div class="cart" id="cart"></div>

                    <div class="totals">
                        <div class="row"><span>Subtotal</span><strong id="subtotalText">R$ 0,00</strong></div>

                        <div class="row" id="feeRow">
                            <span>Taxa de entrega</span>
                            <div class="input-prefix mini">
                                <span>R$</span>
                                <input type="number" name="delivery_fee" id="deliveryFee" class="input" step="0.01" min="0"
                                       value="{{ old('delivery_fee', number_format($deliveryFee, 2, '.', '')) }}">
                            </div>
                        </div>

                        <div class="row">
                            <span>Desconto</span>
                            <div class="input-prefix mini">
                                <span>R$</span>
                                <input type="number" name="discount" id="discount" class="input" step="0.01" min="0"
                                       value="{{ old('discount', '0.00') }}">
                            </div>
                        </div>

                        <div class="row total"><span>Total</span><strong id="totalText">R$ 0,00</strong></div>
                    </div>

                    <label class="field-label" style="margin-top: 16px;">Pagamento <span class="req">*</span></label>
                    <div class="pay-grid">
                        @foreach ($payments as $key => $label)
                            <input type="radio" name="payment_method" id="pay_{{ $key }}" value="{{ $key }}"
                                   @checked(old('payment_method', 'pix') === $key)>
                            <label for="pay_{{ $key }}">{{ ['credito' => 'Crédito', 'debito' => 'Débito'][$key] ?? $label }}</label>
                        @endforeach
                    </div>

                    <div id="changeRow" hidden style="margin-top: 10px;">
                        <div class="row-inline">
                            <div class="input-prefix" style="flex:1">
                                <span>R$</span>
                                <input type="number" name="change_for" id="changeFor" class="input" step="0.01" min="0"
                                       value="{{ old('change_for') }}" placeholder="Troco para quanto?">
                            </div>
                            <div class="change-result" id="changeResult"></div>
                        </div>
                    </div>

                    <input type="text" name="notes" class="input" style="margin-top: 12px;" maxlength="500"
                           value="{{ old('notes') }}" placeholder="Observação geral do pedido (opcional)">

                    @php $defaultCopies = (string) old('print_copies', config('rtfood.impressora.vias_padrao', 2)); @endphp
                    <div class="print-row">
                        <span><x-icon name="printer" :size="15" /> Imprimir</span>
                        <div class="seg print-seg">
                            <input type="radio" name="print_copies" id="pc0" value="0" @checked($defaultCopies === '0')>
                            <label for="pc0">Não</label>
                            <input type="radio" name="print_copies" id="pc1" value="1" @checked($defaultCopies === '1')>
                            <label for="pc1">1 via</label>
                            <input type="radio" name="print_copies" id="pc2" value="2" @checked($defaultCopies === '2')>
                            <label for="pc2">2 vias</label>
                        </div>
                    </div>
                    <div class="field-hint" id="printHint"></div>

                    <button type="submit" class="btn-primary finish-btn" id="finishBtn">
                        <x-icon name="check" :size="20" />
                        <span id="finishText">Finalizar pedido</span>
                        <kbd>F2</kbd>
                    </button>

                    <div class="cart-error" id="cartError" hidden></div>
                </div>
            </aside>

        </div>
    </form>

@endsection

@push('scripts')
    @include('partials.masks')

    <script>
    (function () {
        const PRODUCTS  = @json($products);
        const BORDERS   = @json($borders);
        const CUSTOMERS = @json($customers);

        const pizzas = PRODUCTS.filter(p => p.category === 'pizza');
        const byId   = Object.fromEntries(PRODUCTS.map(p => [p.id, p]));
        const brl    = v => (Number(v) || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        const $      = id => document.getElementById(id);

        let cart = [];
        try { cart = JSON.parse($('itemsInput').value) || []; } catch (e) { cart = []; }

        // =============================================================
        // CLIENTE
        // =============================================================
        $('customer_name').addEventListener('change', function () {
            const name = this.value.trim().toLowerCase();
            const found = CUSTOMERS.find(c => c.name.toLowerCase() === name);
            if (!found) return;
            if (found.phone && !$('customer_phone').value) $('customer_phone').value = found.phone;
            if (found.address && !$('address').value) $('address').value = found.address;
        });

        function currentType() {
            return document.querySelector('input[name=type]:checked')?.value;
        }

        function updateType() {
            const type = currentType();
            $('addressRow').hidden = type !== 'delivery';
            $('address').required = type === 'delivery';
            $('tableRow').hidden = type !== 'salao';
            $('feeRow').hidden = type !== 'delivery';
            renderTotals();
        }

        document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', updateType));

        // =============================================================
        // ABAS DE CATEGORIA
        // =============================================================
        let currentCat = 'pizza';

        function showCategory(cat) {
            currentCat = cat;
            document.querySelectorAll('.cat-tab').forEach(t => t.classList.toggle('active', t.dataset.cat === cat));
            $('pizzaPanel').hidden = cat !== 'pizza';
            $('productsPanel').hidden = cat === 'pizza';
            if (cat === 'pizza') {
                $('half1').focus();
            } else {
                $('productSearch').value = '';
                renderTiles();
            }
        }

        document.querySelectorAll('.cat-tab').forEach(t => t.addEventListener('click', () => showCategory(t.dataset.cat)));

        // =============================================================
        // MONTADOR DE PIZZA
        // =============================================================
        const optionHtml = p => `<option value="${p.id}">${escapeHtml(p.name)} — ${brl(p.price)}</option>`;

        $('half1').innerHTML = '<option value="">Escolha o sabor...</option>' + pizzas.map(optionHtml).join('');
        $('half2').innerHTML = '<option value="">— Pizza inteira (1 sabor) —</option>' + pizzas.map(optionHtml).join('');

        let border = '';          // nome da borda ('' = sem borda, '__outro' = outra)
        let priceEdited = false;  // atendente mudou o valor manualmente?

        function selectedPizza(n) {
            return byId[$('half' + n).value] || null;
        }

        function autoPrice() {
            const a = selectedPizza(1), b = selectedPizza(2);
            return Math.max(a ? a.price : 0, b ? b.price : 0);
        }

        function borderName() {
            return border === '__outro' ? $('borderOther').value.trim() : border;
        }

        function borderPrice() {
            return border ? (parseFloat($('borderPrice').value) || 0) : 0;
        }

        function updatePizza() {
            const a = selectedPizza(1), b = selectedPizza(2);
            const half = b && (!a || a.id !== b.id);

            // Visual
            $('pizzaVisual').classList.toggle('whole', !half);
            $('pizzaVisual').classList.toggle('empty', !a && !b);
            $('pizzaVisual').classList.toggle('has-border', !!border);
            $('visualLeft').textContent = a ? a.name : (b ? '?' : 'Escolha o sabor');
            $('visualRight').textContent = half ? b.name : '';
            $('visualBorder').textContent = border ? 'Borda ' + (borderName() || '...') : 'Sem borda';

            // Ingredientes
            $('half1Hint').textContent = a ? a.ingredients.join(', ') : '';
            $('half2Hint').textContent = b ? b.ingredients.join(', ') : '';

            // Preço: maior valor entre as metades (a menos que tenha sido editado)
            const auto = autoPrice();
            if (!priceEdited) $('pizzaPrice').value = auto.toFixed(2);

            const price = parseFloat($('pizzaPrice').value) || 0;
            $('customTag').hidden = !priceEdited || price === auto;

            if (priceEdited && price !== auto) {
                $('priceHint').innerHTML = `Automático seria ${brl(auto)} • <a href="#" id="resetPrice">usar automático</a>`;
                $('resetPrice').addEventListener('click', e => { e.preventDefault(); priceEdited = false; updatePizza(); });
            } else if (half) {
                $('priceHint').textContent = `Meio a meio: cobrado o maior valor (${brl(auto)}).`;
            } else {
                $('priceHint').textContent = 'Meio a meio: vale o sabor de maior valor.';
            }

            const qty = Math.max(1, parseInt($('pizzaQty').value) || 1);
            $('addPizzaText').textContent = a || b ? `Adicionar • ${brl((price + borderPrice()) * qty)}` : 'Adicionar';
        }

        ['half1', 'half2'].forEach(id => $(id).addEventListener('change', updatePizza));

        $('swapHalves').addEventListener('click', function () {
            const v1 = $('half1').value;
            $('half1').value = $('half2').value;
            $('half2').value = v1;
            updatePizza();
        });

        $('pizzaPrice').addEventListener('input', function () { priceEdited = true; updatePizza(); });
        $('pizzaQty').addEventListener('input', updatePizza);
        $('borderPrice').addEventListener('input', updatePizza);
        $('borderOther').addEventListener('input', updatePizza);

        document.querySelectorAll('.stepper button').forEach(btn => btn.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input');
            input.value = Math.min(99, Math.max(1, (parseInt(input.value) || 1) + parseInt(this.dataset.step)));
            input.dispatchEvent(new Event('input'));
        }));

        function setBorder(name) {
            border = name;
            document.querySelectorAll('.border-chip').forEach(c => c.classList.toggle('active', c.dataset.border === name));
            $('borderExtra').hidden = !name;
            $('borderOtherWrap').hidden = name !== '__outro';
            $('borderPrice').value = (name && name !== '__outro' ? (BORDERS[name] || 0) : 0).toFixed(2);
            if (name === '__outro') $('borderOther').focus();
            updatePizza();
        }

        document.querySelectorAll('.border-chip').forEach(chip => chip.addEventListener('click', () => setBorder(chip.dataset.border)));

        function addPizza() {
            const a = selectedPizza(1) || selectedPizza(2);
            let b = selectedPizza(1) ? selectedPizza(2) : null;
            if (b && b.id === a.id) b = null;

            if (!a) {
                flash($('half1'));
                $('half1').focus();
                return;
            }

            if (border === '__outro' && !borderName()) {
                flash($('borderOther'));
                $('borderOther').focus();
                return;
            }

            addToCart({
                category: 'pizza',
                product_id: a.id,
                second_product_id: b ? b.id : null,
                label: b ? `Pizza ½ ${a.name} + ½ ${b.name}` : `Pizza ${a.name}`,
                border: borderName() || null,
                border_price: borderPrice(),
                base_price: Math.max(a.price, b ? b.price : 0),
                price: parseFloat($('pizzaPrice').value) || 0,
                quantity: Math.max(1, parseInt($('pizzaQty').value) || 1),
                notes: $('pizzaNotes').value.trim() || null,
            });

            // Prepara para a próxima pizza
            $('half1').value = '';
            $('half2').value = '';
            $('pizzaQty').value = 1;
            $('pizzaNotes').value = '';
            $('borderOther').value = '';
            priceEdited = false;
            setBorder('');
            $('half1').focus();
        }

        $('addPizza').addEventListener('click', addPizza);

        // =============================================================
        // SANDUÍCHES E OUTROS (clique para adicionar)
        // =============================================================
        function renderTiles() {
            const term = $('productSearch').value.trim().toLowerCase();
            const items = PRODUCTS.filter(p => p.category === currentCat &&
                (!term || p.name.toLowerCase().includes(term) || p.ingredients.join(' ').toLowerCase().includes(term)));

            $('productTiles').innerHTML = items.length
                ? items.map(p => `
                    <button type="button" class="tile" data-id="${p.id}">
                        <strong>${escapeHtml(p.name)}</strong>
                        <small>${escapeHtml(p.ingredients.slice(0, 4).join(', '))}</small>
                        <span>${brl(p.price)}</span>
                    </button>`).join('')
                : `<div class="empty-state" style="grid-column: 1/-1; padding: 24px;">${currentCat === 'adicional'
                    ? 'Nenhum adicional cadastrado. No Cardápio, cadastre itens na categoria <strong>Adicional</strong> (bebidas, maionese extra, bacon...).'
                    : 'Nenhum item nesta categoria. Cadastre no Cardápio.'}</div>`;
        }

        $('productSearch').addEventListener('input', renderTiles);

        $('productTiles').addEventListener('click', function (e) {
            const tile = e.target.closest('.tile');
            if (!tile) return;
            const p = byId[tile.dataset.id];

            addToCart({
                category: p.category,
                product_id: p.id,
                second_product_id: null,
                label: p.name,
                border: null,
                border_price: 0,
                base_price: p.price,
                price: p.price,
                quantity: 1,
                notes: null,
            }, true);

            tile.classList.add('pop');
            setTimeout(() => tile.classList.remove('pop'), 250);
        });

        // =============================================================
        // CARRINHO
        // =============================================================
        function addToCart(item, merge = false) {
            if (merge) {
                const same = cart.find(i => i.product_id === item.product_id && !i.second_product_id &&
                    !i.notes && !i.border && i.price === item.price);
                if (same) {
                    same.quantity = Math.min(99, same.quantity + 1);
                    renderCart(cart.indexOf(same));
                    return;
                }
            }
            item.key = Date.now() + Math.random();
            cart.push(item);
            renderCart(cart.length - 1);
        }

        function lineTotal(i) {
            return ((Number(i.price) || 0) + (Number(i.border_price) || 0)) * i.quantity;
        }

        function renderCart(highlight = null) {
            $('cartError').hidden = true;

            if (!cart.length) {
                $('cart').innerHTML = `
                    <div class="cart-empty">
                        <div class="icon-box"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg></div>
                        Nenhum item ainda.<br>Monte a pizza ou escolha um item.
                    </div>`;
            } else {
                $('cart').innerHTML = cart.map((i, idx) => `
                    <div class="cart-item ${idx === highlight ? 'new' : ''}" data-idx="${idx}">
                        <div class="cart-qty">
                            <button type="button" data-act="plus">+</button>
                            <strong>${i.quantity}</strong>
                            <button type="button" data-act="minus">−</button>
                        </div>
                        <div class="cart-info">
                            <strong>${escapeHtml(i.label)}</strong>
                            ${i.border ? `<small>Borda ${escapeHtml(i.border)}${i.border_price ? ' (+' + brl(i.border_price) + ')' : ''}</small>` : ''}
                            ${i.notes ? `<small class="note">Obs.: ${escapeHtml(i.notes)}</small>` : ''}
                            <div class="cart-price">
                                <span>un.</span>
                                <input type="number" step="0.01" min="0" value="${Number(i.price).toFixed(2)}" data-act="price"
                                       class="${Number(i.price) !== Number(i.base_price) ? 'edited' : ''}" title="Editar valor">
                            </div>
                        </div>
                        <div class="cart-right">
                            <strong>${brl(lineTotal(i))}</strong>
                            <button type="button" class="remove" data-act="remove" title="Remover">×</button>
                        </div>
                    </div>`).join('');
            }

            $('itemsInput').value = JSON.stringify(cart);
            renderTotals();
        }

        $('cart').addEventListener('click', function (e) {
            const btn = e.target.closest('button');
            if (!btn) return;
            const idx = +btn.closest('.cart-item').dataset.idx;
            const act = btn.dataset.act;

            if (act === 'plus') cart[idx].quantity = Math.min(99, cart[idx].quantity + 1);
            if (act === 'minus') cart[idx].quantity > 1 ? cart[idx].quantity-- : cart.splice(idx, 1);
            if (act === 'remove') cart.splice(idx, 1);
            renderCart();
        });

        $('cart').addEventListener('change', function (e) {
            if (e.target.dataset.act !== 'price') return;
            const idx = +e.target.closest('.cart-item').dataset.idx;
            cart[idx].price = Math.max(0, parseFloat(e.target.value) || 0);
            renderCart();
        });

        $('clearCart').addEventListener('click', function () {
            if (cart.length && confirm('Remover todos os itens do pedido?')) {
                cart = [];
                renderCart();
            }
        });

        // =============================================================
        // TOTAIS E PAGAMENTO
        // =============================================================
        function totals() {
            const subtotal = cart.reduce((s, i) => s + lineTotal(i), 0);
            const fee = currentType() === 'delivery' ? (parseFloat($('deliveryFee').value) || 0) : 0;
            const discount = parseFloat($('discount').value) || 0;
            return { subtotal, total: Math.max(0, subtotal + fee - discount) };
        }

        function renderTotals() {
            const t = totals();
            $('subtotalText').textContent = brl(t.subtotal);
            $('totalText').textContent = brl(t.total);

            const cash = document.querySelector('input[name=payment_method]:checked')?.value === 'dinheiro';
            $('changeRow').hidden = !cash;

            const changeFor = parseFloat($('changeFor').value) || 0;
            $('changeResult').innerHTML = cash && changeFor > 0
                ? (changeFor >= t.total ? `Troco: <strong>${brl(changeFor - t.total)}</strong>` : '<span style="color:#FF7B7B">Valor menor que o total</span>')
                : '';
        }

        ['deliveryFee', 'discount', 'changeFor'].forEach(id => $(id).addEventListener('input', renderTotals));
        document.querySelectorAll('input[name=payment_method]').forEach(r => r.addEventListener('change', renderTotals));

        // =============================================================
        // FINALIZAR
        // =============================================================
        $('orderForm').addEventListener('submit', function (e) {
            if (!cart.length) {
                e.preventDefault();
                $('cartError').textContent = 'Adicione pelo menos um item ao pedido.';
                $('cartError').hidden = false;
                return;
            }
            $('itemsInput').value = JSON.stringify(cart);
            $('finishBtn').disabled = true;
            $('finishText').textContent = 'Registrando...';
        });

        // =============================================================
        // ATALHOS DE TECLADO
        // =============================================================
        document.addEventListener('keydown', function (e) {
            if (e.key === 'F2') {
                e.preventDefault();
                $('orderForm').requestSubmit();
            }
            if (e.altKey && ['1', '2', '3', '4'].includes(e.key)) {
                e.preventDefault();
                showCategory({ 1: 'pizza', 2: 'sanduiche', 3: 'outro', 4: 'adicional' }[e.key]);
            }
            if (e.ctrlKey && e.key === 'Enter' && currentCat === 'pizza') {
                e.preventDefault();
                addPizza();
            }
        });

        // Enter nos campos não envia o formulário por engano
        $('orderForm').addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.ctrlKey && e.target.tagName === 'INPUT') {
                e.preventDefault();
                if (['pizzaNotes', 'pizzaQty', 'pizzaPrice', 'borderOther', 'borderPrice'].includes(e.target.id)) addPizza();
            }
        });

        // =============================================================
        // UTILITÁRIOS
        // =============================================================
        function escapeHtml(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function flash(el) {
            el.classList.add('is-invalid');
            setTimeout(() => el.classList.remove('is-invalid'), 1500);
        }

        // =============================================================
        // IMPRESSÃO: lembra a última escolha de vias neste computador
        // =============================================================
        (function () {
            const key = 'rtfood.print_copies';
            try {
                const saved = localStorage.getItem(key);
                if (saved !== null && !@json(old('print_copies') !== null)) {
                    const radio = document.getElementById('pc' + saved);
                    if (radio) radio.checked = true;
                }
            } catch (e) {}

            function hint() {
                const copies = document.querySelector('input[name=print_copies]:checked')?.value;
                const second = currentType() === 'delivery' ? 'motoboy' : 'cozinha';
                document.getElementById('printHint').textContent =
                    copies === '2' ? `Via da loja + via ${second === 'motoboy' ? 'do motoboy' : 'da cozinha'}.`
                    : copies === '1' ? 'Só a via da loja.' : 'O cupom não será impresso.';
            }

            document.querySelectorAll('input[name=print_copies]').forEach(r => r.addEventListener('change', function () {
                try { localStorage.setItem(key, r.value); } catch (e) {}
                hint();
            }));
            document.querySelectorAll('input[name=type]').forEach(r => r.addEventListener('change', hint));
            hint();
        })();

        // Início
        updateType();
        updatePizza();
        renderCart();
    })();
    </script>
@endpush
