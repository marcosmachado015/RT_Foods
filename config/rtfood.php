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

    /*
    |--------------------------------------------------------------------------
    | Impressora de cupom (Bematech MP-4200 TH ou outra térmica 80 mm)
    |--------------------------------------------------------------------------
    | conexao:
    |   'navegador' -> abre o cupom e imprime pelo driver do Windows (padrão, sem configurar nada)
    |   'windows'   -> envia direto para a impressora COMPARTILHADA no Windows (sem janela, com corte)
    |   'rede'      -> envia direto pelo IP da impressora (modelo Ethernet, porta 9100)
    | modo: 'escpos' ou 'escbema' (conjunto de comandos configurado na impressora)
    | colunas: letras por linha (80 mm: 48 é o comum; se cortar o texto, use 42)
    */
    'impressora' => [
        'conexao'  => env('PRINTER_CONNECTOR', 'navegador'),
        'nome'     => env('PRINTER_NAME', 'MP4200'),       // nome do compartilhamento no Windows
        'servidor' => env('PRINTER_SERVER', 'localhost'),  // computador onde a impressora está compartilhada
        'ip'       => env('PRINTER_IP'),                   // conexão 'rede'
        'porta'    => (int) env('PRINTER_PORT', 9100),
        'modo'     => env('PRINTER_MODE', 'escpos'),
        'colunas'  => (int) env('PRINTER_COLUMNS', 48),

        // Vias impressas por padrão ao finalizar o pedido (0, 1 ou 2). Pode ser trocado em cada pedido.
        'vias_padrao' => 2,

        // Imprimir a via do motoboy (com o nome dele) quando o pedido sair para entrega
        'imprimir_motoboy_na_saida' => false,

        // Cabeçalho do cupom
        'cabecalho' => 'RT FOOD',
        'rodape'    => 'Obrigado pela preferencia!',
    ],

];
