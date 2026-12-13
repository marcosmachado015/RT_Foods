@extends('layouts.app')

@section('title', 'Mesas & Salão')
@section('subtitle', 'Mapa do salão em tempo real • a mesa ocupa sozinha quando recebe um pedido')

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');
@endphp

@section('content')

    <section class="mini-stats">
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="armchair" /></div>
            <div>
                <small>Mesas</small>
                <strong>{{ $summary['total'] }}</strong>
                <small style="margin: 2px 0 0">{{ $summary['seats'] }} lugares</small>
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box success"><x-icon name="circle-check" /></div>
            <div><small>Livres</small><strong style="color: var(--success)">{{ $summary['free'] }}</strong></div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="users" /></div>
            <div>
                <small>Ocupadas</small>
                <strong style="color: var(--primary)">{{ $summary['busy'] }}</strong>
                @if ($summary['total'])
                    <small style="margin: 2px 0 0">{{ round($summary['busy'] / $summary['total'] * 100) }}% do salão</small>
                @endif
            </div>
        </div>
        <div class="card mini-stat">
            <div class="icon-box"><x-icon name="coins" /></div>
            <div><small>Em aberto nas mesas</small><strong>{{ $brl($summary['open']) }}</strong></div>
        </div>
    </section>

    <!-- Barra: filtro por área + criar mesas -->
    <div class="card form-section">
        <div class="salon-bar">
            <div class="tabs" id="areaTabs">
                <button type="button" class="tab active" data-area="">Todas</button>
                @foreach ($areas as $area)
                    <button type="button" class="tab" data-area="{{ $area }}">{{ $area }}</button>
                @endforeach
                <button type="button" class="tab" data-area="__livres">Só livres</button>
            </div>

            <form method="POST" action="{{ route('mesas.store') }}" class="add-tables">
                @csrf
                <span>Nova(s) mesa(s):</span>
                <input type="number" name="from" class="input" min="1" max="999" required
                       value="{{ old('from', $nextNumber) }}" title="Número da mesa" placeholder="Nº">
                <span>até</span>
                <input type="number" name="to" class="input" min="1" max="999" value="{{ old('to') }}"
                       title="Opcional: para criar várias de uma vez" placeholder="(opc.)">
                <input type="number" name="seats" class="input" min="1" max="30" required value="{{ old('seats', 4) }}" title="Lugares">
                <span>lugares</span>
                <input type="text" name="area" class="input area" maxlength="40" list="areasList" value="{{ old('area') }}" placeholder="Área (opc.)">
                <datalist id="areasList">
                    <option value="Salão">
                    <option value="Varanda">
                    <option value="Área externa">
                    @foreach ($areas as $area)
                        <option value="{{ $area }}">
                    @endforeach
                </datalist>
                <button type="submit" class="btn-primary btn-sm"><x-icon name="plus" :size="15" /> Criar</button>
            </form>
        </div>
        @if ($errors->any())
            <div class="field-error" style="margin-top: 8px;">{{ $errors->first() }}</div>
        @endif
    </div>

    @if ($orphans->isNotEmpty())
        <div class="alert-box" style="background: var(--warning-soft); border-color: rgba(245,166,35,.35); color: var(--warning);">
            <x-icon name="circle-alert" :size="18" />
            <div>
                Pedidos de salão em mesas não cadastradas:
                @foreach ($orphans as $o)
                    <strong>Mesa {{ $o->table_number }}</strong> (#{{ $o->id }}){{ $loop->last ? '.' : ',' }}
                @endforeach
                Crie a mesa acima para vê-la no mapa.
            </div>
        </div>
    @endif

    @if ($map->isEmpty())
        <div class="card">
            <div class="empty-state">
                <div class="icon-box"><x-icon name="armchair" :size="26" /></div>
                <strong>Nenhuma mesa cadastrada</strong>
                Use "Nova(s) mesa(s)" acima. Ex.: de 1 até 10, com 4 lugares, cria as 10 mesas de uma vez.
            </div>
        </div>
    @else
        <div class="table-map" id="tableMap">
            @foreach ($map as $slot)
                @php
                    $t = $slot['table'];
                    $minutes = $slot['since'] ? (int) $slot['since']->diffInMinutes(now()) : 0;
                @endphp

                <div class="table-card {{ $slot['busy'] ? 'busy' : 'free' }} {{ $slot['ready'] ? 'ready' : '' }}"
                     data-area="{{ $t->area }}" data-busy="{{ $slot['busy'] ? 1 : 0 }}">

                    <div class="table-top">
                        <div class="table-number">
                            <small>Mesa</small>
                            <strong>{{ str_pad($t->number, 2, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="table-state">
                            @if ($slot['busy'])
                                <span class="dot"></span> Ocupada
                            @else
                                <span class="dot"></span> Livre
                            @endif
                        </div>
                    </div>

                    <div class="table-seats">
                        @for ($i = 0; $i < min($t->seats, 12); $i++)<i></i>@endfor
                        <span>{{ $t->seats }} lugares{{ $t->area ? ' • ' . $t->area : '' }}</span>
                    </div>

                    @if ($slot['busy'])
                        <div class="table-info">
                            <div><x-icon name="user" :size="14" /> {{ $slot['customer'] }}</div>
                            <div><x-icon name="timer" :size="14" /> há {{ $minutes }} min • {{ $slot['items'] }} item(ns)</div>
                            @if ($slot['ready'])
                                <div class="ready-tag">Pedido pronto para servir</div>
                            @endif
                        </div>
                        <div class="table-total">{{ $brl($slot['total']) }}</div>

                        <div class="table-actions">
                            <a href="{{ route('pedidos.create', ['mesa' => $t->number]) }}" class="btn-secondary btn-sm" title="Adicionar outro pedido na mesa">
                                <x-icon name="plus" :size="14" /> Pedido
                            </a>
                            <form method="POST" action="{{ route('mesas.fechar', $t) }}"
                                  data-confirm="Fechar a conta da mesa {{ $t->number }}? Total: {{ $brl($slot['total']) }}">
                                @csrf
                                <button type="submit" class="btn-primary btn-sm btn-success">
                                    <x-icon name="check" :size="14" /> Fechar conta
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="table-free-msg">Pronta para receber clientes</div>

                        <div class="table-actions">
                            <a href="{{ route('pedidos.create', ['mesa' => $t->number]) }}" class="btn-primary btn-sm" style="flex: 1; justify-content: center;">
                                <x-icon name="plus" :size="14" /> Abrir pedido
                            </a>
                            <details class="table-menu">
                                <summary class="action-btn" title="Editar mesa"><x-icon name="settings" :size="15" /></summary>
                                <div class="table-menu-box">
                                    <form method="POST" action="{{ route('mesas.update', $t) }}">
                                        @csrf
                                        @method('PUT')
                                        <label class="field-label">Lugares</label>
                                        <input type="number" name="seats" class="input" min="1" max="30" value="{{ $t->seats }}">
                                        <label class="field-label" style="margin-top: 8px;">Área</label>
                                        <input type="text" name="area" class="input" maxlength="40" list="areasList" value="{{ $t->area }}">
                                        <button type="submit" class="btn-primary btn-sm" style="width: 100%; justify-content: center; margin-top: 10px;">Salvar</button>
                                    </form>
                                    <form method="POST" action="{{ route('mesas.destroy', $t) }}" data-confirm="Excluir a mesa {{ $t->number }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-btn" style="margin: 10px 0 0; width: 100%;">Excluir mesa</button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        // Filtro por área / só livres
        document.querySelectorAll('#areaTabs .tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                document.querySelectorAll('#areaTabs .tab').forEach(t => t.classList.toggle('active', t === tab));
                const area = tab.dataset.area;
                document.querySelectorAll('.table-card').forEach(function (card) {
                    card.hidden = area === '__livres'
                        ? card.dataset.busy === '1'
                        : (area !== '' && card.dataset.area !== area);
                });
            });
        });

        // Atualiza o mapa a cada 60 segundos (se nenhum menu de edição estiver aberto)
        setInterval(function () {
            if (!document.querySelector('details.table-menu[open]') && !document.activeElement.matches('input')) {
                window.location.reload();
            }
        }, 60000);
    </script>
@endpush
