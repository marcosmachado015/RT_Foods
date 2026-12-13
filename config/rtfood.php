<?php

/*
|--------------------------------------------------------------------------
| Configurações da pizzaria RT FOOD
|--------------------------------------------------------------------------
| Ajuste aqui os valores padrão. Depois de alterar, rode:
|   php artisan config:clear
*/

return [

    // Bordas padronizadas e o valor adicional de cada uma (em R$).
    // O valor pode ser alterado no momento do pedido, se necessário.
    'bordas' => [
        'Catupiry'  => 8.00,
        'Cheddar'   => 8.00,
        'Chocolate' => 10.00,
        'Vulcão M'  => 12.00,
        'Vulcão G'  => 15.00,
    ],

    // Taxa de entrega sugerida para pedidos delivery (editável no pedido).
    'taxa_entrega' => 5.00,

    // Meta de tempo de preparo (minutos), usada no Dashboard.
    'meta_preparo_minutos' => 30,

    // Faixa de horário mostrada no gráfico do Dashboard [hora inicial, hora final].
    // Se houver pedidos fora da faixa, o gráfico se ajusta sozinho.
    'horario_grafico' => [17, 23],

];
