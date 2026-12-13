<<<<<<< HEAD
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
=======

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RT FOOD | Sistema de Gestão</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --primary: #F15A24;
            --primary-hover: #D94B19;
            --background: #080D1B;
            --surface: #111827;
            --surface-light: #192235;
            --border: #293348;
            --text: #FFFFFF;
            --muted: #9BA6B8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: var(--text);
        }

        .container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,.45);
        }

        /* IDENTIDADE VISUAL */

        .brand-section {
            background:
                radial-gradient(
                    circle at 50% 45%,
                    #17233B 0%,
                    #080D1B 70%
                );

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            padding: 45px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .brand-top {
            width: 100%;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
            color: var(--primary);
        }

        .brand-main {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            z-index: 1;
        }

        .brand-logo {
            width: 260px;
            max-width: 100%;
            height: auto;
            border-radius: 25%;
            box-shadow: 0 15px 50px rgba(0,0,0,.3);
        }

        .brand-description h1 {
            font-size: 29px;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .brand-description h1 span {
            color: var(--primary);
        }

        .brand-description p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            max-width: 330px;
        }

        .brand-footer {
            font-size: 11px;
            color: #657087;
        }

        /* LOGIN */

        .login-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px;
        }

        .login-header {
            margin-bottom: 38px;
        }

        .login-header .welcome {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .login-header h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--muted);
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 53px;
            background: var(--surface-light);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 0 15px;
            color: white;
            font-size: 14px;
            outline: none;
            transition: .2s;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(241,90,36,.12);
        }

        .form-control::placeholder {
            color: #778297;
        }

        .password-input {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
        }

        .form-options {
            display: flex;
            align-items: center;
            margin-bottom: 28px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            color: var(--muted);
            cursor: pointer;
        }

        .remember input {
            accent-color: var(--primary);
        }

        .btn-login {
            width: 100%;
            height: 54px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(241,90,36,.2);
        }

        .btn-login:disabled {
            opacity: .7;
            cursor: wait;
            transform: none;
        }

        .alert-error {
            padding: 13px;
            margin-bottom: 22px;
            background: rgba(241,90,36,.10);
            border: 1px solid rgba(241,90,36,.35);
            color: #FF9A76;
            border-radius: 9px;
            font-size: 13px;
        }

        .error-message {
            color: #FF8B76;
            font-size: 12px;
            margin-top: 7px;
        }

        .login-footer {
            text-align: center;
            color: #657087;
            font-size: 11px;
            margin-top: 38px;
        }

        .login-footer span {
            color: var(--primary);
            font-weight: 700;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 768px) {

            body {
                padding: 15px;
            }

            .container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .brand-section {
                padding: 25px;
                gap: 25px;
            }

            .brand-top {
                text-align: center;
            }

            .brand-logo {
                width: 165px;
            }

            .brand-description h1 {
                font-size: 23px;
            }

            .brand-description p {
                font-size: 12px;
            }

            .brand-footer {
                display: none;
            }

            .login-section {
                padding: 35px 25px;
            }

            .login-header h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- IDENTIDADE RT FOOD -->

    <section class="brand-section">

        <div class="brand-top">
            SISTEMA DE GESTÃO
        </div>

        <div class="brand-main">

            <img
                src="{{ asset('images/rt-food-logo.webp') }}"
                alt="Logo RT FOOD"
                class="brand-logo"
            >

            <div class="brand-description">

                <h1>
                    Gestão inteligente para
                    <span>sua operação.</span>
                </h1>

                <p>
                    Organize seus pedidos, acompanhe suas vendas
                    e gerencie sua pizzaria em um só lugar.
                </p>

            </div>

        </div>

        <div class="brand-footer">
            RT FOOD © {{ date('Y') }} - Todos os direitos reservados.
        </div>

    </section>


    <!-- AUTENTICAÇÃO -->

    <section class="login-section">

        <div class="login-header">

            <div class="welcome">
                Bem-vindo ao RT FOOD
            </div>

            <h2>Acesse sua conta</h2>

            <p>
                Informe suas credenciais para continuar.
            </p>

        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            action="{{ route('login.authenticate') }}"
            method="POST"
            id="loginForm"
        >

            @csrf

            <div class="form-group">

                <label for="email">E-mail</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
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
                        class="form-control password-input"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                    >
                        Mostrar
                    </button>

                </div>

                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-options">

                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Manter conectado

                </label>

            </div>

            <button
                type="submit"
                class="btn-login"
                id="btnLogin"
            >
                Entrar no sistema
            </button>

        </form>

        <div class="login-footer">
            Desenvolvido com dedicação por
            <span>RT FOOD</span>
        </div>

    </section>

</div>

<script>

    // Exibir ou ocultar senha

    const password = document.getElementById('password');

    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {

        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';

        togglePassword.textContent = isPassword
            ? 'Ocultar'
            : 'Mostrar';

    });


    // Feedback durante autenticação

    const loginForm = document.getElementById('loginForm');

    const btnLogin = document.getElementById('btnLogin');

    loginForm.addEventListener('submit', function (event) {

        if (!loginForm.checkValidity()) {
            return;
        }

        btnLogin.disabled = true;

        btnLogin.textContent = 'Autenticando...';

    });

</script>

</body>
</html>
>>>>>>> 422fce88ea00cdfd999d2f3a84c643a78f6593eb
