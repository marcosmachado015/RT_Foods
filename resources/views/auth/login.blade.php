
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RT FOOD | Acesso ao Sistema</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #111111;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #1b1b1b;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid #303030;
            box-shadow: 0 25px 80px rgba(0,0,0,.4);
        }

        /* LADO ESQUERDO */

        .brand-section {
            background:
                radial-gradient(circle at 80% 20%, #61251b 0%, transparent 40%),
                linear-gradient(145deg, #27201e, #171717);

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 55px 45px;
            position: relative;
            overflow: hidden;
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -2px;
        }

        .brand-logo span {
            color: #ed5034;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .brand-content h1 {
            font-size: 43px;
            line-height: 1.15;
            margin-bottom: 20px;
            max-width: 400px;
        }

        .brand-content h1 span {
            color: #ed5034;
        }

        .brand-content p {
            color: #b7b7b7;
            font-size: 15px;
            line-height: 1.8;
            max-width: 340px;
        }

        .pizza-art {
            position: absolute;
            right: -35px;
            bottom: 110px;
            font-size: 190px;
            opacity: .16;
            transform: rotate(-15deg);
            user-select: none;
        }

        .brand-footer {
            color: #777;
            font-size: 12px;
        }

        /* LADO DIREITO */

        .login-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 55px;
        }

        .login-header {
            margin-bottom: 35px;
        }

        .login-header h2 {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #929292;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #dedede;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 52px;
            border: 1px solid #393939;
            border-radius: 9px;
            background: #242424;
            padding: 0 15px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: .2s;
            font-family: inherit;
        }

        .form-control:focus {
            border-color: #ed5034;
            box-shadow: 0 0 0 3px rgba(237,80,52,.12);
        }

        .form-control::placeholder {
            color: #747474;
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
        }

        .toggle-password:hover {
            color: #ed5034;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #aaa;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            accent-color: #ed5034;
        }

        .btn-login {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 9px;
            background: #ed5034;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            font-family: inherit;
        }

        .btn-login:hover {
            background: #d83e25;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(237,80,52,.2);
        }

        .btn-login:disabled {
            opacity: .7;
            cursor: wait;
            transform: none;
        }

        .error-message {
            color: #ff7465;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert-error {
            background: rgba(237,80,52,.1);
            border: 1px solid rgba(237,80,52,.3);
            padding: 12px;
            border-radius: 8px;
            color: #ff897b;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-footer {
            text-align: center;
            margin-top: 35px;
            color: #777;
            font-size: 12px;
        }

        .login-footer span {
            color: #ed5034;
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
                min-height: auto;
            }

            .brand-section {
                min-height: 200px;
                padding: 28px;
            }

            .brand-content {
                margin-top: 35px;
            }

            .brand-content h1 {
                font-size: 27px;
            }

            .brand-content p {
                font-size: 12px;
            }

            .pizza-art {
                font-size: 100px;
                bottom: 20px;
                right: 0;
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

    <!-- IDENTIDADE VISUAL -->

    <section class="brand-section">

        <div class="brand-logo">
            RT <span>FOOD.</span>
        </div>

        <div class="brand-content">

            <h1>
                Sua operação mais
                <span>simples.</span>
            </h1>

            <p>
                Gerencie seus pedidos, acompanhe suas vendas
                e organize sua pizzaria em um só lugar.
            </p>

        </div>

        <div class="pizza-art">🍕</div>

        <div class="brand-footer">
            RT FOOD © 2026 - Todos os direitos reservados.
        </div>

    </section>


    <!-- FORMULÁRIO DE LOGIN -->

    <section class="login-section">

        <div class="login-header">

            <h2>Bem-vindo de volta!</h2>

            <p>
                Entre com suas credenciais para acessar o sistema.
            </p>

        </div>


        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif


        <form action="{{ route('login.authenticate') }}"
              method="POST"
              id="loginForm">

            @csrf

            <div class="form-group">

                <label for="email">E-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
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
                        id="password"
                        name="password"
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


            <button type="submit" class="btn-login" id="btnLogin">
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

    // Mostrar e ocultar senha

    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {

        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';

        togglePassword.textContent = isPassword ? 'Ocultar' : 'Mostrar';

    });


    // Validação e feedback do formulário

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
