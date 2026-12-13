@extends('layouts.app')

@php
    $editing = $supplier->exists;
@endphp

@section('title', $editing ? 'Editar Fornecedor' : 'Novo Fornecedor')
@section('subtitle', $editing ? $supplier->display_name : 'Preencha os dados do fornecedor')

@section('content')

    <form method="POST"
          action="{{ $editing ? route('fornecedores.update', $supplier) : route('fornecedores.store') }}">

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
                <x-icon name="handshake" :size="18" />
                Dados do fornecedor
            </div>

            <div class="form-grid">

                <div class="col-6">
                    <label class="field-label" for="name">Razão social / Nome <span class="req">*</span></label>
                    <input type="text" id="name" name="name" class="input @error('name') is-invalid @enderror"
                           value="{{ old('name', $supplier->name) }}" maxlength="255" required autofocus>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-6">
                    <label class="field-label" for="trade_name">Nome fantasia</label>
                    <input type="text" id="trade_name" name="trade_name" class="input @error('trade_name') is-invalid @enderror"
                           value="{{ old('trade_name', $supplier->trade_name) }}" maxlength="255">
                    @error('trade_name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label" for="document">CNPJ / CPF</label>
                    <input type="text" id="document" name="document" class="input @error('document') is-invalid @enderror"
                           value="{{ old('document', $supplier->document) }}" maxlength="20" data-mask="document"
                           placeholder="00.000.000/0000-00">
                    @error('document') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label" for="category">Categoria <span class="req">*</span></label>
                    <select id="category" name="category" class="input @error('category') is-invalid @enderror" required>
                        <option value="">Selecione...</option>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $supplier->category) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4" style="display:flex; align-items:flex-end; padding-bottom: 10px;">
                    <label class="switch">
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" @checked(old('active', $supplier->active))>
                        <span class="track"></span>
                        Fornecedor ativo
                    </label>
                </div>

            </div>
        </div>

        <div class="card form-section">
            <div class="form-section-title">
                <x-icon name="phone" :size="18" />
                Contato e endereço
            </div>

            <div class="form-grid">

                <div class="col-4">
                    <label class="field-label" for="contact_name">Pessoa de contato</label>
                    <input type="text" id="contact_name" name="contact_name" class="input @error('contact_name') is-invalid @enderror"
                           value="{{ old('contact_name', $supplier->contact_name) }}" maxlength="255">
                    @error('contact_name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label" for="phone">Telefone / WhatsApp</label>
                    <input type="text" id="phone" name="phone" class="input @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $supplier->phone) }}" maxlength="20" data-mask="phone"
                           placeholder="(00) 00000-0000">
                    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label" for="email">E-mail</label>
                    <input type="email" id="email" name="email" class="input @error('email') is-invalid @enderror"
                           value="{{ old('email', $supplier->email) }}" maxlength="255">
                    @error('email') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-8">
                    <label class="field-label" for="address">Endereço</label>
                    <input type="text" id="address" name="address" class="input @error('address') is-invalid @enderror"
                           value="{{ old('address', $supplier->address) }}" maxlength="255"
                           placeholder="Rua, número, bairro">
                    @error('address') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-4">
                    <label class="field-label" for="city">Cidade</label>
                    <input type="text" id="city" name="city" class="input @error('city') is-invalid @enderror"
                           value="{{ old('city', $supplier->city) }}" maxlength="255">
                    @error('city') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="field-label" for="notes">Observações</label>
                    <textarea id="notes" name="notes" class="input @error('notes') is-invalid @enderror"
                              placeholder="Prazos de entrega, condições de pagamento, produtos fornecidos...">{{ old('notes', $supplier->notes) }}</textarea>
                    @error('notes') <div class="field-error">{{ $message }}</div> @enderror
                </div>

            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('fornecedores.index') }}" class="btn-secondary">Cancelar</a>
            <button type="submit" class="btn-primary">
                <x-icon name="save" :size="17" />
                {{ $editing ? 'Salvar alterações' : 'Cadastrar fornecedor' }}
            </button>
        </div>

    </form>

@endsection

@push('scripts')
    @include('partials.masks')
@endpush
