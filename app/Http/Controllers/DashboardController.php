<?php

namespace App\Http\Controllers;

use App\Support\DemoData;

class DashboardController extends Controller
{
    public function index()
    {
        // TEMPORÁRIO: dados de exemplo até criarmos as tabelas de pedidos
        $latestOrders = collect(DemoData::orders())
            ->sortByDesc('id')
            ->take(6)
            ->values();

        return view('dashboard', [
            'stats'        => DemoData::stats(),
            'sales'        => DemoData::salesByHour(),
            'statusChart'  => DemoData::ordersByStatus(),
            'latestOrders' => $latestOrders,
            'topPizzas'    => DemoData::topPizzas(),
            'statusLabels' => DemoData::STATUS,
        ]);
    }
}
