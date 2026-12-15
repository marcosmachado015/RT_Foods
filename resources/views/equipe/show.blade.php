@extends('layouts.app')

@section('title', 'Dias e Pagamentos')
@section('subtitle', $member->name . ' • ' . $member->role)

@php
    $brl = fn ($value) => 'R$ ' . number_format((float) $value, 2, ',', '.');

    $months   = [1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    $weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

    $prevMonth = $month->copy()->subMonth()->format('Y-m');
    $nextMonth = $month->copy()->addMonth()->format('Y-m');
    $isCurrentMonth = $month->isSameMonth(now());

    $pendingTotal = $pending->sum('amount');
    $monthTotal   = $monthDays->sum('amount');

    $initials = collect(explode(' ', trim($member->name)))
        ->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('');
@endphp

@section('content')

    <!-- Cabeçalho do colaborador -->
    <div class="card form-section">
        <div class="profile-head">
            <div class="profile-avatar">{{ $initials }}</div>

            <div>
                <h2>
                    {{ $member->name }}
                    <span class="badge-type {{ $member->type }}">{{ $member->type_label }}</span>
                                    @if ($member->is_courier)
                                        <span class="badge-courier" title="Faz entregas"><x-icon name="bike" :size="13" /> Motoboy</span>
                                    @endif
                    @unless ($member->active)
                        <span class="badge-off">Inativo</span>
                    @endunless
                </h2>

                <div class="profile-meta">
                    <span><x-icon name="id-card" :size="14" /> {{ $member->role }}</span>
                    @if ($member->isPaidPerDelivery())
                        <span><x-icon name="bike" :size="14" /> Recebe por entrega (taxa do pedido)</span>
                    @else
                        <span><x-icon name="coins" :size="14" /> Diária {{ $brl($member->daily_rate) }}</span>
                    @endif
                    @if ($member->phone)
                        <span><x-icon name="phone" :size="14" /> {{ $member->phone }}</span>
                    @endif
                    @if ($member->pix_key)
                        <span><x-icon name="wallet" :size="14" /> PIX: {{ $member->pix_key }}</span>
                    @endif
                    @if ($member->started_at)
                        <span><x-icon name="calendar-days" :size="14" /> Desde {{ $member->started_at->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('equipe.index') }}" class="btn-secondary btn-sm">
                    <x-icon name="arrow-left" :size="15" /> Voltar
                </a>
                <a href="{{ route('equipe.edit', $member) }}" class="btn-secondary btn-sm">
                    <x-icon name="pencil" :size="15" /> Editar
                </a>
            </div>
        </div>
    </div>

    <div class="split">

        <!-- ================= COLUNA ESQUERDA: DIAS ================= -->

        <div class="stack">

            @if ($member->isPaidPerDelivery())
                <!-- Motoboy por entrega: entregas pendentes -->
                <div class="card">
                    <div class="card-head">
                        <h2 class="card-title">Entregas a pagar</h2>
                        <a href="{{ route('entregas.index', ['motoboy' => $member->id]) }}" class="btn-secondary btn-sm">
                            <x-icon name="bike" :size="15" /> Ver em Entregas
                        </a>
                    </div>

                    @if ($pendingDeliveries->isEmpty())
                        <div class="empty-mini">Nenhuma entrega pendente. Tudo pago!</div>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr><th>Data</th><th>Pedido</th><th class="right">Taxa de entrega</th></tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingDeliveries as $delivery)
                                        <tr>
                                            <td>{{ $delivery->created_at->format('d/m H:i') }}</td>
                                            <td class="order-id">#{{ $delivery->id }}</td>
                                            <td class="right">{{ $brl($delivery->delivery_fee) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @else

            <!-- Lançar dias -->
            <div class="card">
                <div class="form-section-title">
                    <x-icon name="calendar-check" :size="18" />
                    Lançar dia trabalhado
                </div>

                <form method="POST" action="{{ route('equipe.dias.store', $member) }}">
                    @csrf

                    <div class="form-grid">
                        <div class="col-3">
                            <label class="field-label" for="work_date">Data <span class="req">*</span></label>
                            <input type="date" id="work_date" name="work_date" required
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="input @error('work_date') is-invalid @enderror"
                                   value="{{ old('work_date', now()->format('Y-m-d')) }}">
                            @error('work_date') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-3">
                            <label class="field-label" for="work_date_end">Até (opcional)</label>
                            <input type="date" id="work_date_end" name="work_date_end"
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="input @error('work_date_end') is-invalid @enderror"
                                   value="{{ old('work_date_end') }}">
                            @error('work_date_end') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-3">
                            <label class="field-label" for="amount">Valor do dia <span class="req">*</span></label>
                            <div class="input-prefix">
                                <span>R$</span>
                                <input type="number" id="amount" name="amount" step="0.01" min="0" required
                                       class="input @error('amount') is-invalid @enderror"
                                       value="{{ old('amount', $member->daily_rate) }}">
                            </div>
                            @error('amount') <div class="field-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-3" style="display:flex; align-items:flex-start; padding-top: 23px;">
                            <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                                <x-icon name="plus" :size="17" /> Lançar
                            </button>
                        </div>

                        <div class="col-12">
                            <input type="text" name="notes" class="input" maxlength="255"
                                   value="{{ old('notes') }}"
                                   placeholder="Observação (opcional): hora extra, evento, substituição...">
                        </div>
                    </div>

                    <div class="field-hint" style="margin-top: 10px;">
                        Para lançar vários dias seguidos, preencha também o campo "Até". Dias já lançados são ignorados.
                    </div>
                </form>
            </div>

            <!-- Dias do mês -->
            <div class="card">
                <div class="card-head">
                    <h2 class="card-title">Dias trabalhados</h2>

                    <div class="month-nav">
                        <a href="{{ route('equipe.show', [$member, 'mes' => $prevMonth]) }}" class="action-btn" title="Mês anterior">‹</a>
                        <strong>{{ $months[$month->month] }} {{ $month->year }}</strong>
                        @if ($isCurrentMonth)
                            <span class="action-btn" style="opacity:.35">›</span>
                        @else
                            <a href="{{ route('equipe.show', [$member, 'mes' => $nextMonth]) }}" class="action-btn" title="Próximo mês">›</a>
                        @endif
                    </div>
                </div>

                @if ($monthDays->isEmpty())
                    <div class="empty-state" style="padding: 30px 10px;">
                        <strong>Nenhum dia lançado neste mês</strong>
                        Use o formulário acima para lançar os dias trabalhados.
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Observação</th>
                                    <th class="right">Valor</th>
                                    <th>Situação</th>
                                    <th class="right"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($monthDays as $day)
                                    <tr>
                                        <td>
                                            <strong>{{ $day->work_date->format('d/m') }}</strong>
                                            <span style="color: var(--muted); margin-left: 6px;">{{ $weekdays[$day->work_date->dayOfWeek] }}</span>
                                        </td>
                                        <td>{{ $day->notes ?: '—' }}</td>
                                        <td class="right">{{ $brl($day->amount) }}</td>
                                        <td>
                                            @if ($day->isPaid())
                                                <span class="status status-concluido" title="Pago em {{ $day->payment->paid_at->format('d/m/Y') }}">
                                                    Pago {{ $day->payment->paid_at->format('d/m') }}
                                                </span>
                                            @else
                                                <span class="status status-retirada">A pagar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="row-actions">
                                                @unless ($day->isPaid())
                                                    <form action="{{ route('equipe.dias.destroy', [$member, $day]) }}" method="POST"
                                                          data-confirm="Remover o dia {{ $day->work_date->format('d/m/Y') }}?">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn danger" title="Remover dia">
                                                            <x-icon name="trash-2" :size="15" />
                                                        </button>
                                                    </form>
                                                @endunless
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        <span>{{ $monthDays->count() }} dia(s) no mês</span>
                        <strong style="color: var(--text)">Total do mês: {{ $brl($monthTotal) }}</strong>
                    </div>
                @endif
            </div>

            @endif
        </div>

        <!-- ================= COLUNA DIREITA: PAGAMENTO ================= -->

        <div class="stack">

            @if ($member->isPaidPerDelivery())
                @php
                    $deliveryTotal = $pendingDeliveries->sum('delivery_fee');
                    $firstDay = $pendingDeliveries->first()?->created_at;
                @endphp
                <div class="card pay-box">
                    <div class="form-section-title" style="margin-bottom: 6px;">
                        <x-icon name="wallet" :size="18" />
                        Valor a pagar
                    </div>
                    <div class="pay-total">{{ $brl($deliveryTotal) }}</div>
                    <div class="pay-sub">
                        @if ($pendingDeliveries->isEmpty())
                            Nenhuma entrega pendente.
                        @else
                            {{ $pendingDeliveries->count() }} entrega(s) pendente(s) desde {{ $firstDay->format('d/m') }}
                        @endif
                    </div>
                    @if ($pendingDeliveries->isNotEmpty())
                        <a href="{{ route('entregas.index', ['motoboy' => $member->id, 'de' => $firstDay->toDateString(), 'ate' => now()->toDateString()]) }}"
                           class="btn-primary btn-success" style="width: 100%; justify-content: center;">
                            <x-icon name="check" :size="17" /> Pagar entregas
                        </a>
                    @endif
                </div>
            @else
            <div class="card pay-box">
                <div class="form-section-title" style="margin-bottom: 6px;">
                    <x-icon name="wallet" :size="18" />
                    Valor a pagar
                </div>

                <div class="pay-total">{{ $brl($pendingTotal) }}</div>

                <div class="pay-sub">
                    @if ($pending->isEmpty())
                        Nenhum dia pendente. Tudo pago!
                    @else
                        {{ $pending->count() }} dia(s) pendente(s) •
                        de {{ $pending->first()->work_date->format('d/m') }}
                        a {{ $pending->last()->work_date->format('d/m/Y') }}
                    @endif
                </div>

                @if ($pending->isNotEmpty())
                    <form method="POST" action="{{ route('equipe.pagamentos.store', $member) }}"
                          data-confirm="Confirmar o pagamento dos dias pendentes?">
                        @csrf

                        <div class="form-grid">
                            <div class="col-6">
                                <label class="field-label" for="until">Pagar dias até</label>
                                <input type="date" id="until" name="until" class="input" required
                                       value="{{ old('until', $pending->last()->work_date->format('Y-m-d')) }}">
                            </div>

                            <div class="col-6">
                                <label class="field-label" for="paid_at">Data do pagamento</label>
                                <input type="date" id="paid_at" name="paid_at" class="input" required
                                       max="{{ now()->format('Y-m-d') }}"
                                       value="{{ old('paid_at', now()->format('Y-m-d')) }}">
                            </div>

                            <div class="col-12">
                                <label class="field-label" for="method">Forma de pagamento</label>
                                <select id="method" name="method" class="input">
                                    @foreach ($methods as $key => $label)
                                        <option value="{{ $key }}" @selected(old('method', 'pix') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <input type="text" name="notes" class="input" maxlength="255"
                                       placeholder="Observação do pagamento (opcional)">
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn-primary btn-success" style="width:100%; justify-content:center;">
                                    <x-icon name="check" :size="17" />
                                    Registrar pagamento
                                </button>
                            </div>
                        </div>

                        @if ($errors->hasAny(['until', 'paid_at', 'method']))
                            <div class="field-error">{{ $errors->first() }}</div>
                        @endif
                    </form>
                @endif
            </div>
            @endif

            <div class="card">
                <h2 class="card-title">Pagamentos realizados</h2>

                @if ($payments->isEmpty())
                    <div class="empty-state" style="padding: 20px 10px;">
                        Nenhum pagamento registrado ainda.
                    </div>
                @else
                    <ul class="history">
                        @foreach ($payments as $payment)
                            <li>
                                <div class="icon-box success"><x-icon name="banknote" :size="18" /></div>

                                <div class="info">
                                    <strong>{{ $brl($payment->amount) }} • {{ $payment->method_label }}</strong>
                                    <small>
                                        Pago em {{ $payment->paid_at->format('d/m/Y') }} •
                                        {{ $payment->quantity_label }}:
                                        {{ $payment->period_start->format('d/m') }} a {{ $payment->period_end->format('d/m') }}
                                        @if ($payment->user)
                                            • por {{ $payment->user->name }}
                                        @endif
                                    </small>
                                </div>

                                <form action="{{ route('equipe.pagamentos.destroy', [$member, $payment]) }}" method="POST"
                                      data-confirm="Estornar este pagamento? Os dias voltam para 'a pagar'.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn danger" title="Estornar pagamento">
                                        <x-icon name="undo-2" :size="15" />
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>

    </div>

@endsection
