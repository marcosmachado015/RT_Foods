@extends('layouts.app')

@php
    $editing = $member->exists;
@endphp

@section('title', $editing ? 'Editar Colaborador' : 'Novo Colaborador')
@section('subtitle', $editing ? $member->name : 'Cadastre um funcionário ou freelancer')

@section('content')

    <form method="POST"
          action="{{ $editing ? route('equipe.update', $member) : route('equipe.store') }}">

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

        <div class="card form-section">
            <div class="form-section-title">
                <x-icon name="id-card" :size="18" />
                Tipo de vínculo
            </div>

            <div class="type-options">
                @foreach ($types as $key => $label)
                    <div class="type-option">
                        <input type="radio" name="type" id="type_{{ $key }}" value="{{ $key }}"
                               @checked(old('type', $member->type) === $key)>
                        <label for="type_{{ $key }}">
                            <strong>{{ $label }}</strong>
                            <small>
                                @if ($key === 'funcionario')
                                    Faz parte da equipe fixa da pizzaria.
                                @else
                                    Trabalha por diária, em dias de movimento ou eventos.
                                @endif
                            </small>
                        </label>
                    </div>
                @endforeach
            </div>
            @error('type') <div class="field-error">{{ $message }}</div> @enderror
        </div>

        <div class="card form-section">
            <div class="form-section-title">
                <x-icon name="user" :size="18" />
                Dados pessoais
            </div>

            <div class="form-grid">

                <div class="col-6">
                    <label class="field-label" for="name">Nome completo <span class="req">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') is-invalid @enderror"
                           value="{{ old('name', $member->name) }}" maxlength="255" required autofocus>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-3">
                    <label class="field-label" for="phone">Telefone / WhatsApp</label>
                    <input type="text" id="phone" name="phone" class="input @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $member->phone) }}" maxlength="20" data-mask="phone"
                           placeholder="(00) 00000-0000">
                    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-3">
                    <label class="field-label" for="document">CPF</label>
                    <input type="text" id="document" name="document" class="input @error('document') is-invalid @enderror"
                           value="{{ old('document', $member->document) }}" maxlength="20" data-mask="cpf"
                           placeholder="000.000.000-00">
                    <div class="field-hint">Opcional.</div>
                    @error('document') <div class="field-error">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>

        <div class="card form-section">
            <div class="form-section-title">
                <x-icon name="wallet" :size="18" />
                Função e pagamento
            </div>

            <div class="form-grid">

                <div class="col-4">
                    <label class="field-label" for="role">Função <span class="req">*</span></label>
                    <input type="text" id="role" name="role" list="roles" class="input @error('role') is-invalid @enderror"
                           value="{{ old('role', $member->role) }}" maxlength="60" required
                           placeholder="Ex.: Pizzaiolo, Motoboy...">
                    <datalist id="roles">
                        @foreach ($roles as $role)
                            <option value="{{ $role }}">
                        @endforeach
                    </datalist>
                    @error('role') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label">Forma de pagamento <span class="req">*</span></label>
                    <div class="seg">
                        @foreach ($payTypes as $key => $label)
                            <input type="radio" name="pay_type" id="pay_{{ $key }}" value="{{ $key }}"
                                   @checked(old('pay_type', $member->pay_type ?? 'diaria') === $key)>
                            <label for="pay_{{ $key }}">{{ $label }}</label>
                        @endforeach
                    </div>
                    @error('pay_type') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4" id="dailyRateField">
                    <label class="field-label" for="daily_rate">Valor da diária <span class="req">*</span></label>
                    <div class="input-prefix">
                        <span>R$</span>
                        <input type="number" id="daily_rate" name="daily_rate" step="0.01" min="0"
                               class="input @error('daily_rate') is-invalid @enderror"
                               value="{{ old('daily_rate', $member->daily_rate) }}" placeholder="0,00">
                    </div>
                    <div class="field-hint">Sugerido automaticamente ao lançar cada dia.</div>
                    @error('daily_rate') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4" id="perDeliveryInfo" hidden>
                    <label class="field-label">Valor por entrega</label>
                    <div class="per-delivery-info">
                        <x-icon name="bike" :size="16" />
                        <span>Recebe a <strong>taxa de entrega</strong> de cada pedido que levar.</span>
                    </div>
                </div>

                <div class="col-4">
                    <label class="field-label" for="started_at">Data de início</label>
                    <input type="date" id="started_at" name="started_at" class="input @error('started_at') is-invalid @enderror"
                           value="{{ old('started_at', $member->started_at?->format('Y-m-d')) }}">
                    @error('started_at') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-8">
                    <label class="field-label" for="pix_key">Chave PIX</label>
                    <input type="text" id="pix_key" name="pix_key" class="input @error('pix_key') is-invalid @enderror"
                           value="{{ old('pix_key', $member->pix_key) }}" maxlength="255"
                           placeholder="CPF, telefone, e-mail ou chave aleatória">
                    @error('pix_key') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-12" style="display:flex; flex-wrap:wrap; gap: 28px;">
                    <label class="switch">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" @checked(old('active', $member->active))>
                        <span class="track"></span>
                        Colaborador ativo
                    </label>
                    <label class="switch" title="Aparece na lista de motoboys ao enviar um pedido para entrega">
                        <input type="hidden" name="is_courier" value="0">
                        <input type="checkbox" name="is_courier" value="1" id="isCourier"
                               @checked(old('is_courier', $member->is_courier))>
                        <span class="track"></span>
                        Faz entregas (motoboy)
                    </label>
                </div>

                <div class="col-12">
                    <label class="field-label" for="notes">Observações</label>
                    <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror"
                              placeholder="Dias de folga, horários, combinados...">{{ old('notes', $member->notes) }}</textarea>
                    @error('notes') <div class="field-error">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>

        <div class="form-footer">
            @if ($editing)
                <a href="{{ route('equipe.show', $member) }}" class="btn-secondary">Cancelar</a>
            @else
                <a href="{{ route('equipe.index') }}" class="btn-secondary">Cancelar</a>
            @endif

            <button type="submit" class="btn-primary">
                <x-icon name="save" :size="17" />
                {{ $editing ? 'Salvar alterações' : 'Cadastrar colaborador' }}
            </button>
        </div>

    </form>

    @if ($editing)
        <form action="{{ route('equipe.destroy', $member) }}" method="POST" style="margin-top: 26px; text-align: right;"
              data-confirm="Excluir {{ $member->name }}? Só é possível se não houver dias lançados.">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-secondary btn-sm" style="color:#FF7B7B">
                <x-icon name="trash-2" :size="15" />
                Excluir colaborador
            </button>
        </form>
    @endif

@endsection

@push('scripts')
    @include('partials.masks')
    <script>
        // Ao digitar a função "Motoboy" ou "Entregador", já marca "Faz entregas"
        document.getElementById('role').addEventListener('change', function () {
            if (/motoboy|entregador/i.test(this.value)) {
                document.getElementById('isCourier').checked = true;
            }
        });

        // Por entrega: esconde a diária e marca "Faz entregas"
        (function () {
            function updatePayType() {
                const perDelivery = document.getElementById('pay_entrega').checked;
                document.getElementById('dailyRateField').hidden = perDelivery;
                document.getElementById('perDeliveryInfo').hidden = !perDelivery;
                document.getElementById('daily_rate').required = !perDelivery;
                if (perDelivery) document.getElementById('isCourier').checked = true;
            }

            document.querySelectorAll('input[name=pay_type]').forEach(r => r.addEventListener('change', updatePayType));
            updatePayType();
        })();
    </script>
@endpush
