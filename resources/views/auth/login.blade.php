@extends('layouts.guest')

@section('title', 'Entrar')

@section('content')

    <div class="login-header">

        <div class="welcome">
            Bem-vindo ao RT FOOD
        </div>

        <h2>Acesse sua conta</h2>

        <p>
            Informe suas credenciais para continuar.
        </p>

    </div>

    <form
        action="{{ route('login.authenticate') }}"
        method="POST"
        data-loading
    >

        @csrf

        <div class="form-group">

            <label for="email">E-mail</label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="seuemail@exemplo.com"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror

        </div>

        <div class="form-group">

            <label for="password">Senha</label>

            <div class="input-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control password-input @error('password') is-invalid @enderror"
                    placeholder="Digite sua senha"
                    autocomplete="current-password"
                    required
                >

                <button type="button" class="toggle-password" data-toggle-password="password">
                    Mostrar
                </button>

            </div>

            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror

        </div>

        <div class="form-options">

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Manter conectado
            </label>

        </div>

        <button type="submit" class="btn-login" data-loading-text="Autenticando...">
            Entrar no sistema
        </button>

    </form>

    <div class="auth-switch">
        Ainda não tem acesso?
        <a href="{{ route('register') }}">Criar novo usuário</a>
    </div>

@endsection
