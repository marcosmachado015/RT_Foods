<?php

namespace App\Http\Controllers;

use App\Support\DemoData;

class OrderMonitorController extends Controller
{
    public function index()
    {
        // TEMPORÁRIO: dados de exemplo até criarmos as tabelas de pedidos
        $orders = collect(DemoData::orders());

        $columns = [
            [
                'status'   => 'recebido',
                'title'    => 'Recebidos',
                'subtitle' => 'Em espera',
                'icon'     => 'clock',
                'style'    => 'neutral',
            ],
            [
                'status'   => 'preparo',
                'title'    => 'Na Cozinha',
                'subtitle' => 'Preparando',
                'icon'     => 'flame',
                'style'    => 'info',
            ],
            [
                'status'   => 'entrega',
                'title'    => 'Saiu para Entrega',
                'subtitle' => 'Despachado',
                'icon'     => 'truck',
                'style'    => 'info',
            ],
            [
                'status'   => 'retirada',
                'title'    => 'Prontos / Retirada',
                'subtitle' => 'Aguardando cliente',
                'icon'     => 'circle-check',
                'style'    => 'success',
            ],
        ];

        foreach ($columns as &$column) {
            $column['orders'] = $orders
                ->where('status', $column['status'])
                ->sortByDesc('time')
                ->values();
        }

        return view('pedidos.monitor', compact('columns'));
    }
}
