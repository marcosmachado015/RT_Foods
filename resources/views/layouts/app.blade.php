<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Painel') | RT FOOD</title>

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

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body>

@php
    $user = auth()->user();

    // Iniciais do usuário para o avatar (ex.: "Admin RT Food" -> "AR")
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    // Itens do menu lateral: [rota, rótulo, ícone, padrão de rota ativa]
    $menu = [
        ['dashboard',          'Dashboard',          'layout-grid',        'dashboard'],
        ['pedidos.index',      'Pedidos',            'shopping-cart',      'pedidos.index'],
        ['pedidos.monitor',    'Monitor de Pedidos', 'monitor',            'pedidos.monitor'],
        ['mesas.index',        'Mesas & Salão',      'armchair',           'mesas.*'],
        ['cardapio.index',     'Cardápio',           'book-open',          'cardapio.*'],
        ['clientes.index',     'Clientes',           'users',              'clientes.*'],
        ['fornecedores.index', 'Fornecedores',       'handshake',          'fornecedores.*'],
        ['equipe.index',       'Equipe',             'id-card',            'equipe.*'],
        ['entregas.index',     'Entregas',           'bike',               'entregas.*'],
        ['estoque.index',      'Estoque',            'archive',            'estoque.*'],
        ['financeiro.index',   'Financeiro',         'circle-dollar-sign', 'financeiro.*'],
        ['relatorios.index',   'Relatórios',         'chart-column',       'relatorios.*'],
    ];

    // Pedidos de hoje ainda em andamento (badge do menu "Pedidos")
    $openOrders = \App\Models\Order::open()->whereDate('created_at', today())->count();
@endphp

<div class="app">

    <!-- ================= MENU LATERAL ================= -->

    <aside class="sidebar" id="sidebar">

        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/rt-food-logo.webp') }}" alt="Logo RT FOOD">
            <span>SISTEMA DE GESTÃO</span>
        </a>

        <nav class="sidebar-nav">
            @foreach ($menu as [$route, $label, $icon, $pattern])
                <a href="{{ route($route) }}"
                   class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <x-icon :name="$icon" />
                    {{ $label }}

                    @if ($route === 'pedidos.index' && $openOrders > 0)
                        <span class="nav-badge">{{ $openOrders }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="sidebar-bottom">

            <a href="{{ route('configuracoes.index') }}"
               class="nav-link {{ request()->routeIs('configuracoes.*') ? 'active' : '' }}">
                <x-icon name="settings" />
                Configurações
            </a>

            <div class="user-card">
                <div class="avatar">{{ $initials }}</div>

                <div class="user-info">
                    <strong>{{ $user->name }}</strong>
                    <small>Filial Centro</small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout" title="Sair do sistema">
                        <x-icon name="log-out" :size="18" />
                    </button>
                </form>
            </div>

        </div>

    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- ================= ÁREA PRINCIPAL ================= -->

    <div class="main">

        <header class="topbar">

            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir menu">
                <x-icon name="menu" />
            </button>

            <div class="page-title">
                <h1>@yield('title', 'Painel')</h1>
                <p>@yield('subtitle')</p>
            </div>

            <div class="topbar-actions">

                <form class="search-box" action="{{ route('pedidos.index') }}" method="GET">
                    <x-icon name="search" :size="17" />
                    <input type="search" name="busca" placeholder="Buscar pedido, cliente..."
                           value="{{ request('busca') }}">
                </form>

                <a href="{{ route('pedidos.create') }}" class="btn-primary">
                    <x-icon name="plus" :size="17" />
                    <span>Novo Pedido</span>
                </a>

                <button type="button" class="btn-icon" title="Notificações">
                    <x-icon name="bell" :size="19" />
                    <span class="dot"></span>
                </button>

                <div class="store-status">
                    <span class="status-chip">Loja Aberta • Recebendo Pedidos</span>
                    <span class="clock" id="clock">{{ now()->translatedFormat('\H\o\j\e, d M • H:i') }}</span>
                </div>

            </div>

        </header>

        <main class="content">
            @yield('content')
        </main>

    </div>

</div>

@if (session('success'))
    <div class="toast">
        <x-icon name="circle-check" :size="18" />
        {{ session('success') }}
    </div>
@endif

@if (session('print_url'))
    {{-- Impressão pelo navegador: o cupom carrega aqui e chama a impressão sozinho --}}
    <iframe src="{{ session('print_url') }}" title="Cupom" style="position:fixed; width:0; height:0; border:0; visibility:hidden;"></iframe>
@endif

@if (session('error'))
    <div class="toast toast-error">
        <x-icon name="circle-alert" :size="18" />
        {{ session('error') }}
    </div>
@endif

<script>
    // Relógio do topo (atualiza a cada 30s)
    (function () {
        const clock = document.getElementById('clock');
        const months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

        function update() {
            const d = new Date();
            const pad = n => String(n).padStart(2, '0');
            clock.textContent = `Hoje, ${pad(d.getDate())} ${months[d.getMonth()]} • ${pad(d.getHours())}:${pad(d.getMinutes())}`;
        }

        update();
        setInterval(update, 30000);
    })();

    // Menu lateral no celular
    (function () {
        const toggle = document.getElementById('menuToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        toggle.addEventListener('click', () => document.body.classList.add('sidebar-open'));
        backdrop.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
    })();
</script>

<script>
    // Confirmação antes de excluir: <form data-confirm="Mensagem">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
