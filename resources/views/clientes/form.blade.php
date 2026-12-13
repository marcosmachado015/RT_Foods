@extends('layouts.app')

@php
    $editing = $customer->exists;
@endphp

@section('title', $editing ? 'Editar Cliente' : 'Novo Cliente')
@section('subtitle', $editing ? $customer->name : 'Os clientes também são cadastrados sozinhos ao registrar um pedido')

@section('content')

    <form method="POST" action="{{ $editing ? route('clientes.update', $customer) : route('clientes.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="card form-section">
            <div class="form-section-title">
                <x-icon name="user" :size="18" />
                Dados do cliente
            </div>

            <div class="form-grid">
                <div class="col-6">
                    <label class="field-label" for="name">Nome <span class="req">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') is-invalid @enderror"
                           value="{{ old('name', $customer->name) }}" maxlength="100" required autofocus>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-6">
                    <label class="field-label" for="phone">Telefone / WhatsApp</label>
                    <input type="text" id="phone" name="phone" class="input @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $customer->phone) }}" maxlength="20" data-mask="phone" placeholder="(00) 00000-0000">
                    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="field-label" for="address">Endereço</label>
                    <input type="text" id="address" name="address" class="input @error('address') is-invalid @enderror"
                           value="{{ old('address', $customer->address) }}" maxlength="255" placeholder="Rua, número, bairro e referência">
                    @error('address') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="field-label" for="notes">Observações</label>
                    <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror"
                              placeholder="Preferências, alergias, referência para entrega...">{{ old('notes', $customer->notes) }}</textarea>
                    @error('notes') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ $editing ? route('clientes.show', $customer) : route('clientes.index') }}" class="btn-secondary">Cancelar</a>
            <button type="submit" class="btn-primary">
                <x-icon name="save" :size="17" />
                {{ $editing ? 'Salvar alterações' : 'Cadastrar cliente' }}
            </button>
        </div>
    </form>

    @if ($editing)
        <form action="{{ route('clientes.destroy', $customer) }}" method="POST" style="margin-top: 26px; text-align: right;"
              data-confirm="Excluir {{ $customer->name }}? Os pedidos continuam no histórico.">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-secondary btn-sm" style="color:#FF7B7B">
                <x-icon name="trash-2" :size="15" /> Excluir cliente
            </button>
        </form>
    @endif

@endsection

@push('scripts')
    @include('partials.masks')
@endpush
