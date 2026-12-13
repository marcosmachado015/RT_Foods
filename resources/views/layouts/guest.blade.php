<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistema de Gestão') | RT FOOD</title>

    <!-- Ícone da aba (logo RT FOOD) -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#080D1B">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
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

    <!-- CONTEÚDO (LOGIN / CADASTRO) -->

    <section class="login-section">

        @yield('content')

        <div class="login-footer">
            Desenvolvido com dedicação por
            <span>RT FOOD</span>
        </div>

    </section>

</div>

<script>
    // Mostrar/ocultar senha: qualquer botão com data-toggle-password="id-do-input"
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        const input = document.getElementById(button.dataset.togglePassword);

        button.addEventListener('click', function () {
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Ocultar' : 'Mostrar';
        });
    });

    // Feedback de carregamento: formulários com data-loading-text no botão de envio
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) {
                return;
            }

            const button = form.querySelector('button[type="submit"]');

            button.disabled = true;
            button.textContent = button.dataset.loadingText || 'Enviando...';
        });
    });
</script>

@stack('scripts')

</body>
</html>
