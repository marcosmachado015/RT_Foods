<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Impressão de cupons na térmica 80 mm (Bematech MP-4200 TH).
 *
 * As vias são montadas uma vez, como uma lista de linhas, e saem de dois jeitos:
 *  - comandos ESC/POS ou ESC/Bema enviados direto para a impressora (conexão 'windows' ou 'rede');
 *  - página HTML de 80 mm impressa pelo navegador (conexão 'navegador').
 */
class ReceiptPrinter
{
    public function __construct(private array $config)
    {
    }

    public static function make(): self
    {
        return new self(config('rtfood.impressora', []));
    }

    /**
     * Envia direto para a impressora (sem passar pelo navegador)?
     */
    public function isDirect(): bool
    {
        return in_array($this->config['conexao'] ?? 'navegador', ['windows', 'rede'], true);
    }

    /*
    |--------------------------------------------------------------------------
    | Quais vias imprimir
    |--------------------------------------------------------------------------
    */

    /**
     * 1 via = loja. 2 vias = loja + motoboy (delivery) ou loja + cozinha (retirada / salão).
     * $only força uma via específica: 'loja', 'motoboy' ou 'cozinha'.
     */
    public function vias(Order $order, int $copies, ?string $only = null): array
    {
        if ($only) {
            return [$only];
        }

        if ($copies <= 0) {
            return [];
        }

        $second = $order->type === 'delivery' ? 'motoboy' : 'cozinha';

        return $copies >= 2 ? ['loja', $second] : ['loja'];
    }

    /**
     * Imprime o pedido direto na impressora.
     */
    public function printOrder(Order $order, int $copies, ?string $only = null): void
    {
        $order->loadMissing(['items', 'courier']);

        $data = '';
        foreach ($this->vias($order, $copies, $only) as $via) {
            $data .= $this->toBytes($this->lines($order, $via));
        }

        if ($data !== '') {
            $this->send($data);
        }
    }

    /**
     * Página de teste (botão "Testar impressora").
     */
    public function printTest(): void
    {
        $this->send($this->toBytes([
            $this->text($this->config['cabecalho'] ?? 'RT FOOD', align: 'center', bold: true, big: true),
            $this->text('TESTE DE IMPRESSAO', align: 'center', bold: true),
            $this->sep('='),
            $this->pair('Conexao', (string) ($this->config['conexao'] ?? '')),
            $this->pair('Modo', (string) ($this->config['modo'] ?? '')),
            $this->pair('Colunas', (string) ($this->config['colunas'] ?? '')),
            $this->sep(),
            $this->text(str_repeat('1234567890', 7)),
            $this->text('Se a linha acima quebrou certinho, as colunas estao certas.'),
            $this->sep(),
            $this->text(now()->format('d/m/Y H:i'), align: 'center'),
        ]));
    }

    /*
    |--------------------------------------------------------------------------
    | Conteúdo das vias
    |--------------------------------------------------------------------------
    */

    /**
     * Linhas de uma via. Cada linha é um array simples, usado pelo ESC/POS e pela página HTML.
     */
    public function lines(Order $order, string $via): array
    {
        $order->loadMissing(['items', 'courier']);

        $title = [
            'loja'    => 'VIA DA LOJA',
            'motoboy' => 'VIA DO MOTOBOY',
            'cozinha' => 'VIA DA COZINHA',
        ][$via] ?? 'PEDIDO';

        $lines = [];

        if ($via === 'motoboy') {
            $lines[] = $this->text($title, align: 'center', bold: true, big: true);
            $lines[] = $this->text($this->config['cabecalho'] ?? 'RT FOOD', align: 'center');
        } else {
            $lines[] = $this->text($this->config['cabecalho'] ?? 'RT FOOD', align: 'center', bold: true, big: true);
            $lines[] = $this->text($title, align: 'center', bold: true);
        }

        $lines[] = $this->sep('=');
        $lines[] = $this->pair('PEDIDO #' . $order->id, $order->created_at->format('d/m H:i'), bold: true, big: $via === 'cozinha');
        $lines[] = $this->text('Tipo: ' . $order->type_label);
        $lines[] = $this->sep();

        // Cliente
        $lines[] = $this->text('Cliente: ' . $order->customer_name, bold: true);
        if ($order->customer_phone && $via !== 'cozinha') {
            $lines[] = $this->text('Tel: ' . $order->customer_phone);
        }
        if ($order->address && $via !== 'cozinha') {
            $lines[] = $this->text('Endereço: ' . $order->address, bold: $via === 'motoboy');
        }
        $lines[] = $this->sep();

        // Itens
        $showPrices = $via === 'loja';
        foreach ($order->items as $item) {
            $desc = "{$item->quantity}x {$item->description}";

            $lines[] = $showPrices
                ? $this->pair($desc, $this->money($item->total), bold: $via !== 'motoboy')
                : $this->text($desc, bold: true, big: $via === 'cozinha');

            if ($item->border) {
                $border = '  + Borda ' . $item->border;
                $lines[] = $showPrices && (float) $item->border_price > 0
                    ? $this->pair($border, $this->money($item->border_price * $item->quantity))
                    : $this->text($border, bold: $via === 'cozinha');
            }

            if ($item->notes) {
                $lines[] = $this->text('  Obs: ' . $item->notes, bold: $via === 'cozinha');
            }
        }

        if ($order->notes) {
            $lines[] = $this->sep();
            $lines[] = $this->text('OBS DO PEDIDO: ' . $order->notes, bold: true);
        }

        // Valores (loja e motoboy)
        if ($via !== 'cozinha') {
            $lines[] = $this->sep();

            if ($via === 'loja') {
                $lines[] = $this->pair('Subtotal', $this->money($order->subtotal));
                if ((float) $order->delivery_fee > 0) {
                    $lines[] = $this->pair('Taxa de entrega', $this->money($order->delivery_fee));
                }
                if ((float) $order->discount > 0) {
                    $lines[] = $this->pair('Desconto', '- ' . $this->money($order->discount));
                }
            }

            $lines[] = $this->pair($via === 'motoboy' ? 'VALOR' : 'TOTAL', $this->money($order->total), bold: true, big: true);
            $lines[] = $this->text('Pagamento: ' . $order->payment_label, bold: $via === 'motoboy');

            if ($order->payment_method === 'dinheiro' && (float) $order->change_for > 0) {
                $change = max(0, (float) $order->change_for - (float) $order->total);
                $lines[] = $this->text(
                    'Troco para ' . $this->money($order->change_for) . ': levar ' . $this->money($change),
                    bold: true
                );
            }
        }

        // Motoboy
        if ($order->type === 'delivery' && $via !== 'cozinha') {
            $lines[] = $this->sep();
            $lines[] = $this->text(
                'MOTOBOY: ' . ($order->courier?->name ?? '______________________'),
                bold: true,
                big: $via === 'motoboy' && $order->courier !== null
            );
        }

        $lines[] = $this->sep();
        if ($via === 'loja') {
            $lines[] = $this->text($this->config['rodape'] ?? '', align: 'center');
        }
        $lines[] = $this->text('Impresso em ' . now()->format('d/m/Y H:i'), align: 'center');

        return $lines;
    }

    /*
    |--------------------------------------------------------------------------
    | Linhas
    |--------------------------------------------------------------------------
    */

    private function text(string $text, string $align = 'left', bool $bold = false, bool $big = false): array
    {
        return ['type' => 'text', 'text' => $text, 'align' => $align, 'bold' => $bold, 'big' => $big];
    }

    private function pair(string $left, string $right, bool $bold = false, bool $big = false): array
    {
        return ['type' => 'pair', 'left' => $left, 'right' => $right, 'bold' => $bold, 'big' => $big];
    }

    private function sep(string $char = '-'): array
    {
        return ['type' => 'sep', 'char' => $char];
    }

    private function money($value): string
    {
        return 'R$ ' . number_format((float) $value, 2, ',', '.');
    }

    /*
    |--------------------------------------------------------------------------
    | ESC/POS e ESC/Bema
    |--------------------------------------------------------------------------
    */

    public function toBytes(array $lines): string
    {
        $bema = ($this->config['modo'] ?? 'escpos') === 'escbema';
        $cols = max(24, (int) ($this->config['colunas'] ?? 48));

        $ESC = "\x1B";
        $GS = "\x1D";

        $out = $ESC . '@'; // inicializa

        foreach ($lines as $line) {
            $big = $line['big'] ?? false;
            $bold = $line['bold'] ?? false;
            $width = $big ? intdiv($cols, 2) : $cols;

            // Alinhamento: ESC a n (0 esquerda, 1 centro, 2 direita) - igual nos dois modos
            $align = ['left' => 0, 'center' => 1, 'right' => 2][$line['align'] ?? 'left'] ?? 0;
            $out .= $ESC . 'a' . chr($line['type'] === 'text' ? $align : 0);

            // Negrito
            $out .= $bema ? ($bold ? $ESC . 'E' : $ESC . 'F') : $ESC . 'E' . chr($bold ? 1 : 0);

            // Tamanho dobrado
            $out .= $bema
                ? $ESC . 'W' . chr($big ? 1 : 0) . $ESC . 'd' . chr($big ? 1 : 0)
                : $GS . '!' . chr($big ? 0x11 : 0x00);

            $out .= match ($line['type']) {
                'sep'  => str_repeat($line['char'], $cols) . "\n",
                'pair' => $this->pairText($line['left'], $line['right'], $width),
                default => implode("\n", $this->wrap($line['text'], $width)) . "\n",
            };
        }

        // Volta ao normal, avança o papel e corta
        $out .= $bema ? $ESC . 'F' . $ESC . 'W' . "\x00" . $ESC . 'd' . "\x00" : $ESC . 'E' . "\x00" . $GS . '!' . "\x00";
        $out .= $ESC . 'a' . "\x00" . "\n\n\n\n";
        $out .= $bema ? $ESC . 'm' : $GS . 'V' . chr(66) . chr(3); // corte parcial (guilhotina)

        return $out;
    }

    /**
     * Texto à esquerda e valor à direita na mesma linha; descrição longa quebra em várias linhas.
     */
    private function pairText(string $left, string $right, int $width): string
    {
        $right = $this->ascii($right);
        $space = max(1, $width - strlen($right) - 1);
        $rows = $this->wrap($left, $space);

        $last = array_pop($rows);
        $rows[] = str_pad($last, $width - strlen($right)) . $right;

        return implode("\n", $rows) . "\n";
    }

    private function wrap(string $text, int $width): array
    {
        $text = $this->ascii($text);

        return $text === '' ? [''] : explode("\n", wordwrap($text, $width, "\n", true));
    }

    /**
     * A térmica imprime sem acentos (evita caracteres estranhos em qualquer tabela de códigos).
     */
    private function ascii(string $text): string
    {
        return Str::ascii(str_replace(['½', '•'], ['1/2', '-'], $text));
    }

    /*
    |--------------------------------------------------------------------------
    | Envio
    |--------------------------------------------------------------------------
    */

    private function send(string $data): void
    {
        match ($this->config['conexao'] ?? 'navegador') {
            'windows' => $this->sendToWindowsShare($data),
            'rede'    => $this->sendToNetwork($data),
            default   => throw new RuntimeException('A conexão "navegador" imprime pela página do cupom, não direto.'),
        };
    }

    /**
     * Impressora USB compartilhada no Windows: copy /b arquivo \\servidor\compartilhamento
     */
    private function sendToWindowsShare(string $data): void
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            throw new RuntimeException('A conexão "windows" só funciona com o sistema rodando no Windows.');
        }

        $share = '\\\\' . ($this->config['servidor'] ?? 'localhost') . '\\' . ($this->config['nome'] ?? 'MP4200');
        $file = tempnam(sys_get_temp_dir(), 'cupom');
        file_put_contents($file, $data);

        exec('copy /b ' . escapeshellarg($file) . ' ' . escapeshellarg($share) . ' 2>&1', $output, $code);
        @unlink($file);

        if ($code !== 0) {
            throw new RuntimeException("Não foi possível imprimir em {$share}. Confira se a impressora está ligada e compartilhada com esse nome.");
        }
    }

    /**
     * Impressora na rede (modelo Ethernet): conexão direta na porta 9100.
     */
    private function sendToNetwork(string $data): void
    {
        $ip = $this->config['ip'] ?? null;
        $port = (int) ($this->config['porta'] ?? 9100);

        if (! $ip) {
            throw new RuntimeException('Informe PRINTER_IP no .env para imprimir pela rede.');
        }

        $socket = @fsockopen($ip, $port, $errno, $errstr, 3);

        if (! $socket) {
            throw new RuntimeException("A impressora em {$ip}:{$port} não respondeu ({$errstr}).");
        }

        fwrite($socket, $data);
        fclose($socket);
    }
}
