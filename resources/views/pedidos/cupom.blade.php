<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedido #{{ $order->id }} | RT FOOD</title>
    <style>
        /* Bobina 80 mm: área útil de ~72 mm */
        @page {
            size: 80mm auto;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.35;
        }

        .via {
            width: 72mm;
            padding: 3mm 2mm 6mm;
            margin: 0 auto;
            page-break-after: always;
            break-after: page;
        }

        .via:last-child {
            page-break-after: auto;
            break-after: auto;
        }

        .line {
            white-space: pre-wrap;
            word-break: break-word;
        }

        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: 700; }
        .big { font-size: 17px; font-weight: 700; }

        .pair {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }

        .pair span:last-child {
            white-space: nowrap;
        }

        .sep {
            overflow: hidden;
            white-space: nowrap;
            letter-spacing: 1px;
        }

        /* Na tela: cupom no centro, com botões; na impressão os botões somem */
        @media screen {
            body { background: #e9e9e9; padding: 16px 0; }
            .via { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.15); margin-bottom: 16px; }
            .toolbar { text-align: center; margin-bottom: 14px; font-family: Arial, sans-serif; }
            .toolbar button { padding: 8px 16px; font-size: 14px; cursor: pointer; }
        }

        @media print {
            .toolbar { display: none; }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <button type="button" onclick="window.print()">Imprimir</button>
</div>

@foreach ($vias as $lines)
    <div class="via">
        @foreach ($lines as $line)
            @if ($line['type'] === 'sep')
                <div class="sep">{{ str_repeat($line['char'], 60) }}</div>
            @elseif ($line['type'] === 'pair')
                <div class="pair {{ $line['bold'] ? 'bold' : '' }} {{ $line['big'] ? 'big' : '' }}">
                    <span>{{ $line['left'] }}</span><span>{{ $line['right'] }}</span>
                </div>
            @else
                <div class="line {{ $line['align'] }} {{ $line['bold'] ? 'bold' : '' }} {{ $line['big'] ? 'big' : '' }}">{{ $line['text'] }}</div>
            @endif
        @endforeach
    </div>
@endforeach

@if ($auto)
    <script>
        // Abre a impressão assim que o cupom carrega
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 150);
        });
    </script>
@endif

</body>
</html>
