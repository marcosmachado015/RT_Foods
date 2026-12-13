@extends('layouts.guest')

@section('title', 'Novo usuário')

@section('content')

    <div class="login-header compact">

        <div class="welcome">
            Novo usuário
        </div>

        <h2>Crie sua conta</h2>

        <p>
            Preencha os dados abaixo para cadastrar um novo acesso.
        </p>

    </div>

    <form
        action="{{ route('register.store') }}"
        method="POST"
        data-loading
    >

        @csrf

        <div class="form-group tight">

            <label for="name">Nome completo</label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Digite seu nome"
                value="{{ old('name') }}"
                autocomplete="name"
                maxlength="255"
                required
                autofocus
            >

            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror

        </div>

        <div class="form-group tight">

            <label for="email">E-mail</label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="seuemail@exemplo.com"
                value="{{ old('email') }}"
                autocomplete="email"
                maxlength="255"
                required
            >

            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror

        </div>

        <div class="form-row">

            <div class="form-group tight">

                <label for="password">Senha</label>

                <div class="input-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control password-input @error('password') is-invalid @enderror"
                        placeholder="Mín. 8 caracteres"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >

                    <button type="button" class="toggle-password" data-toggle-password="password">
                        Mostrar
                    </button>

                </div>

            </div>

            <div class="form-group tight">

                <label for="password_confirmation">Confirmar senha</label>

                <div class="input-wrapper">

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control password-input @error('password') is-invalid @enderror"
                        placeholder="Repita a senha"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >

                    <button type="button" class="toggle-password" data-toggle-password="password_confirmation">
                        Mostrar
                    </button>

                </div>

            </div>

        </div>

        @error('password')
            <div class="error-message" style="margin-top: -8px; margin-bottom: 18px;">{{ $message }}</div>
        @else
            <div class="form-hint" style="margin-top: -8px; margin-bottom: 18px;">
                Use pelo menos 8 caracteres, com letras e números.
            </div>
        @enderror

        <button type="submit" class="btn-login" data-loading-text="Cadastrando...">
            Cadastrar usuário
        </button>

    </form>

    <div class="auth-switch">
        Já tem uma conta?
        <a href="{{ route('login') }}">Entrar</a>
    </div>

@endsection
