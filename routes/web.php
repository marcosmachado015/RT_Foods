<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderMonitorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalonTableController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffPaymentController;
use App\Http\Controllers\StaffWorkDayController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;

/*
|--------------------------------------------------------------------------
| Visitantes (não logados)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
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

    // Pedidos
    Route::get('/pedidos', [OrderController::class, 'index'])
        ->name('pedidos.index');

    Route::get('/pedidos/novo', [OrderController::class, 'create'])
        ->name('pedidos.create');

    Route::post('/pedidos', [OrderController::class, 'store'])
        ->name('pedidos.store');

    Route::get('/pedidos/monitor', [OrderMonitorController::class, 'index'])
        ->name('pedidos.monitor');

    Route::patch('/pedidos/{pedido}/avancar', [OrderController::class, 'advance'])
        ->name('pedidos.avancar');

    Route::patch('/pedidos/{pedido}/cancelar', [OrderController::class, 'cancel'])
        ->name('pedidos.cancelar');

    // Impressão do cupom (Bematech MP-4200 TH)
    Route::get('/pedidos/{pedido}/cupom', [OrderController::class, 'receipt'])
        ->name('pedidos.cupom');

    Route::post('/pedidos/{pedido}/imprimir', [OrderController::class, 'reprint'])
        ->name('pedidos.imprimir');

    Route::post('/impressora/teste', [OrderController::class, 'printTest'])
        ->name('impressora.teste');

    // Clientes
    Route::resource('clientes', CustomerController::class)
        ->parameters(['clientes' => 'cliente']);

    // Mesas & Salão
    Route::get('/mesas', [SalonTableController::class, 'index'])->name('mesas.index');
    Route::post('/mesas', [SalonTableController::class, 'store'])->name('mesas.store');
    Route::put('/mesas/{mesa}', [SalonTableController::class, 'update'])->name('mesas.update');
    Route::delete('/mesas/{mesa}', [SalonTableController::class, 'destroy'])->name('mesas.destroy');
    Route::post('/mesas/{mesa}/fechar', [SalonTableController::class, 'close'])->name('mesas.fechar');

    // Cardápio
    Route::resource('cardapio', ProductController::class)
        ->parameters(['cardapio' => 'item'])
        ->except('show');

    // Estoque
    Route::resource('estoque', StockController::class)
        ->parameters(['estoque' => 'produto'])
        ->only(['index', 'store', 'update', 'destroy']);

    // Financeiro e relatórios
    Route::get('/financeiro', [FinanceController::class, 'index'])
        ->name('financeiro.index');

    Route::post('/financeiro', [FinanceController::class, 'store'])
        ->name('financeiro.store');

    Route::delete('/financeiro/{lancamento}', [FinanceController::class, 'destroy'])
        ->name('financeiro.destroy');

    Route::get('/relatorios', [ReportController::class, 'index'])
        ->name('relatorios.index');

    // Entregas por motoboy (filtro do dia/período e pagamento por entrega)
    Route::get('/entregas', [DeliveryController::class, 'index'])->name('entregas.index');
    Route::post('/entregas/pagar', [DeliveryController::class, 'pay'])->name('entregas.pagar');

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
        ['/configuracoes', 'configuracoes.index', 'Configurações', 'Usuários, loja e preferências',       'settings'],
    ];

    foreach ($modulos as [$url, $name, $title, $subtitle, $icon]) {
        Route::view($url, 'em-construcao', compact('title', 'subtitle', 'icon'))
            ->name($name);
    }

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
