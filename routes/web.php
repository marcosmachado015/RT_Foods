<<<<<<< HEAD
=======

>>>>>>> 422fce88ea00cdfd999d2f3a84c643a78f6593eb
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderMonitorController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffPaymentController;
use App\Http\Controllers\StaffWorkDayController;
use App\Http\Controllers\SupplierController;

/*
|--------------------------------------------------------------------------
| Visitantes (não logados)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
=======

Route::middleware('guest')->group(function () {
>>>>>>> 422fce88ea00cdfd999d2f3a84c643a78f6593eb
    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
<<<<<<< HEAD
        ->middleware('throttle:5,1') // máx. 5 tentativas por minuto
        ->name('login.authenticate');

    // Cadastro de usuário
    Route::get('/cadastro', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/cadastro', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Área interna (logados)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/pedidos/monitor', [OrderMonitorController::class, 'index'])
        ->name('pedidos.monitor');

    // Fornecedores
    Route::resource('fornecedores', SupplierController::class)
        ->parameters(['fornecedores' => 'fornecedor'])
        ->except('show');

    // Equipe: funcionários e freelancers
    Route::resource('equipe', StaffController::class)
        ->parameters(['equipe' => 'membro']);

    Route::post('/equipe/{membro}/dias', [StaffWorkDayController::class, 'store'])
        ->name('equipe.dias.store');

    Route::delete('/equipe/{membro}/dias/{dia}', [StaffWorkDayController::class, 'destroy'])
        ->name('equipe.dias.destroy');

    Route::post('/equipe/{membro}/pagamentos', [StaffPaymentController::class, 'store'])
        ->name('equipe.pagamentos.store');

    Route::delete('/equipe/{membro}/pagamentos/{pagamento}', [StaffPaymentController::class, 'destroy'])
        ->name('equipe.pagamentos.destroy');

    /*
    | Módulos ainda em construção.
    | Cada linha vira um controller próprio quando o módulo for desenvolvido.
    | Formato: [url, nome da rota, título, subtítulo, ícone]
    */
    $modulos = [
        ['/pedidos',       'pedidos.index',       'Pedidos',       'Lista e histórico de pedidos',        'shopping-cart'],
        ['/pedidos/novo',  'pedidos.create',      'Novo Pedido',   'Registrar um novo pedido',            'plus'],
        ['/mesas',         'mesas.index',         'Mesas & Salão', 'Ocupação das mesas e comandas',       'armchair'],
        ['/cardapio',      'cardapio.index',      'Cardápio',      'Produtos, sabores, tamanhos e preços','book-open'],
        ['/clientes',      'clientes.index',      'Clientes',      'Cadastro e histórico de clientes',    'users'],
        ['/estoque',       'estoque.index',       'Estoque',       'Insumos e movimentações',             'archive'],
        ['/financeiro',    'financeiro.index',    'Financeiro',    'Caixa, entradas e saídas',            'circle-dollar-sign'],
        ['/relatorios',    'relatorios.index',    'Relatórios',    'Vendas e desempenho por período',     'chart-column'],
        ['/configuracoes', 'configuracoes.index', 'Configurações', 'Usuários, loja e preferências',       'settings'],
    ];

    foreach ($modulos as [$url, $name, $title, $subtitle, $icon]) {
        Route::view($url, 'em-construcao', compact('title', 'subtitle', 'icon'))
            ->name($name);
    }
=======
        ->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return 'Bem-vindo ao painel RT FOOD!';
    })->name('dashboard');
>>>>>>> 422fce88ea00cdfd999d2f3a84c643a78f6593eb

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
