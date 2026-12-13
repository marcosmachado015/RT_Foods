<?php

namespace App\Support;

/**
 * DADOS DE EXEMPLO (TEMPORÁRIO)
 *
 * Alimenta o Dashboard e o Monitor de Pedidos enquanto as tabelas
 * de pedidos, produtos e clientes ainda não existem.
 *
 * Quando criarmos os models (Order, Product, Customer...), os controllers
 * passam a buscar no banco e esta classe pode ser apagada.
 */
class DemoData
{
    /**
     * Status possíveis de um pedido.
     */
    public const STATUS = [
        'recebido' => 'Recebido',
        'preparo'  => 'Em Preparo',
        'entrega'  => 'Em Entrega',
        'retirada' => 'Aguardando Retirada',
        'concluido' => 'Concluído',
    ];

    public static function orders(): array
    {
        return [
            // Recebidos
            ['id' => 1050, 'customer' => 'Rodrigo Almeida',  'items' => '1x Pizza Frango c/ Catupiry',            'time' => '20:45', 'status' => 'recebido', 'total' => 52.00,  'type' => 'Delivery'],
            ['id' => 1049, 'customer' => 'Ana Beatriz Rocha','items' => '2x Pizza Marguerita + Coca-Cola',        'time' => '20:44', 'status' => 'recebido', 'total' => 104.00, 'type' => 'Delivery'],
            ['id' => 1048, 'customer' => 'Carlos Eduardo',   'items' => '1x Pizza Quatro Queijos',                'time' => '20:42', 'status' => 'recebido', 'total' => 62.00,  'type' => 'Retirada'],
            ['id' => 1047, 'customer' => 'Mariana Costa',    'items' => '1x Pizza Portuguesa',                    'time' => '20:39', 'status' => 'recebido', 'total' => 56.00,  'type' => 'Salão (Mesa 02)'],

            // Na cozinha
            ['id' => 1046, 'customer' => 'João Silva',       'items' => '2x Pizza Calabresa Grande',              'time' => '20:35', 'status' => 'preparo',  'total' => 94.00,  'type' => 'Delivery'],
            ['id' => 1045, 'customer' => 'Fernanda Lima',    'items' => '1x Pizza Pepperoni Especial',            'time' => '20:32', 'status' => 'preparo',  'total' => 64.00,  'type' => 'Delivery'],
            ['id' => 1044, 'customer' => 'Juliana Santos',   'items' => '2x Pizza Portuguesa + 1x Pizza Doce',    'time' => '20:28', 'status' => 'preparo',  'total' => 148.00, 'type' => 'Salão (Mesa 05)'],
            ['id' => 1043, 'customer' => 'Pedro Henrique',   'items' => '1x Pizza Moda da Casa',                  'time' => '20:26', 'status' => 'preparo',  'total' => 68.00,  'type' => 'Retirada'],

            // Saiu para entrega
            ['id' => 1042, 'customer' => 'Lucas Martins',    'items' => '1x Pizza Calabresa + 1x Pizza Frango',   'time' => '20:18', 'status' => 'entrega',  'total' => 102.00, 'type' => 'Delivery'],
            ['id' => 1041, 'customer' => 'Camila Ribeiro',   'items' => '1x Pizza Quatro Queijos Grande',         'time' => '20:15', 'status' => 'entrega',  'total' => 66.00,  'type' => 'Delivery'],
            ['id' => 1040, 'customer' => 'Marcos Vinícius',  'items' => '2x Pizza Marguerita',                    'time' => '20:12', 'status' => 'entrega',  'total' => 96.00,  'type' => 'Delivery'],

            // Prontos / retirada
            ['id' => 1039, 'customer' => 'Renata Souza',     'items' => '1x Pizza Portuguesa Grande',             'time' => '20:10', 'status' => 'retirada', 'total' => 58.00,  'type' => 'Retirada'],
            ['id' => 1038, 'customer' => 'Bruno Alves',      'items' => '2x Pizza Calabresa + Guaraná 2L',        'time' => '20:05', 'status' => 'retirada', 'total' => 106.00, 'type' => 'Retirada'],

            // Concluídos
            ['id' => 1037, 'customer' => 'Maria Oliveira',   'items' => '1x Pizza Margherita + Refri',            'time' => '19:58', 'status' => 'concluido','total' => 58.00,  'type' => 'Delivery'],
            ['id' => 1036, 'customer' => 'Carlos Souza',     'items' => '1x Pizza Quatro Queijos',                'time' => '19:50', 'status' => 'concluido','total' => 62.00,  'type' => 'Salão (Mesa 04)'],
            ['id' => 1035, 'customer' => 'Ana Beatriz',      'items' => '1x Pizza Frango c/ Catupiry',            'time' => '19:41', 'status' => 'concluido','total' => 55.00,  'type' => 'Retirada'],
        ];
    }

    /**
     * Pedidos ainda não concluídos (badge do menu "Pedidos").
     */
    public static function openOrdersCount(): int
    {
        return count(array_filter(
            self::orders(),
            fn ($order) => $order['status'] !== 'concluido'
        ));
    }

    /**
     * Indicadores do topo do dashboard.
     */
    public static function stats(): array
    {
        return [
            'revenue'          => 4850.00,
            'revenue_change'   => 14.5,
            'active_orders'    => 18,
            'in_kitchen'       => 12,
            'in_delivery'      => 6,
            'average_ticket'   => 68.40,
            'ticket_change'    => 5.2,
            'prep_time'        => 24,
            'prep_goal'        => 27,
        ];
    }

    /**
     * Vendas por horário: hoje x ontem (em R$).
     */
    public static function salesByHour(): array
    {
        return [
            'labels'    => ['17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30', '22:00', '22:30', '23:00'],
            'today'     => [220, 610, 880, 790, 650, 1050, 1360, 1240, 610, 1050, 1350, 1210, 940],
            'yesterday' => [80, 300, 480, 420, 380, 720, 1180, 1000, 760, 700, 840, 1250, 1740],
            'orders'    => [3, 9, 13, 12, 10, 15, 20, 15, 9, 15, 19, 17, 13],
        ];
    }

    /**
     * Quantidade de pedidos do dia por status (gráfico de rosca).
     */
    public static function ordersByStatus(): array
    {
        return [
            ['label' => 'Na Cozinha',          'value' => 8,  'color' => '#F15A24'],
            ['label' => 'Saiu para Entrega',   'value' => 6,  'color' => '#29B6D8'],
            ['label' => 'Aguardando Retirada', 'value' => 4,  'color' => '#F5A623'],
            ['label' => 'Concluídos',          'value' => 42, 'color' => '#34C77B'],
        ];
    }

    /**
     * Ranking de pizzas mais vendidas no dia.
     */
    public static function topPizzas(): array
    {
        return [
            ['name' => 'Calabresa Especial',   'orders' => 48, 'percent' => 38],
            ['name' => 'Portuguesa Tradicional','orders' => 34, 'percent' => 27],
            ['name' => 'Frango com Catupiry',  'orders' => 26, 'percent' => 21],
            ['name' => 'Quatro Queijos',       'orders' => 18, 'percent' => 14],
        ];
    }
}
