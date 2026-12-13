<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderMonitorController extends Controller
{
    public function index()
    {
        // Pedidos em andamento (de hoje e de ontem, para pegar quem virou a meia-noite)
        $orders = Order::query()
            ->with('items')
            ->open()
            ->where('created_at', '>=', today()->subDay())
            ->orderBy('id')
            ->get();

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
            $column['orders'] = $orders->where('status', $column['status'])->values();
        }

        return view('pedidos.monitor', compact('columns'));
    }
}
