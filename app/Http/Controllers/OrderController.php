<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\SalonTable;
use App\Models\StaffMember;
use App\Services\ReceiptPrinter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    use ValidatesInPortuguese;

    /*
    |--------------------------------------------------------------------------
    | Lista de pedidos
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        try {
            $date = Carbon::parse((string) $request->query('data', now()->toDateString()));
        } catch (\Throwable) {
            $date = now();
        }

        $search = trim((string) $request->query('busca'));
        $status = $request->query('status');

        $orders = Order::query()
            ->with(['items', 'courier'])
            ->whereDate('created_at', $date)
            ->when($status === 'abertos', fn ($q) => $q->open())
            ->when($status && $status !== 'abertos', fn ($q) => $q->where('status', $status))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%");

                    if (ctype_digit(ltrim($search, '#'))) {
                        $q->orWhere('id', (int) ltrim($search, '#'));
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Resumo do dia (sem cancelados)
        $day = Order::whereDate('created_at', $date)->where('status', '!=', 'cancelado');
        $count = (clone $day)->count();
        $revenue = (float) (clone $day)->sum('total');

        return view('pedidos.index', [
            'orders'   => $orders,
            'statuses' => Order::STATUS,
            'couriers' => StaffMember::availableCouriers(),
            'filters'  => ['date' => $date, 'search' => $search, 'status' => $status],
            'summary'  => [
                'count'   => $count,
                'revenue' => $revenue,
                'ticket'  => $count ? $revenue / $count : 0,
                'open'    => Order::whereDate('created_at', $date)->open()->count(),
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Novo pedido
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $products = Product::where('active', true)
            ->orderBy('name')
            ->get(['id', 'category', 'name', 'price', 'ingredients'])
            ->map(fn ($p) => [
                'id'          => $p->id,
                'category'    => $p->category,
                'name'        => $p->name,
                'price'       => (float) $p->price,
                'ingredients' => $p->ingredients ?? [],
            ]);

        // Clientes cadastrados, para completar nome / telefone / endereço automaticamente
        $customers = Customer::query()
            ->latest('updated_at')
            ->limit(400)
            ->get(['name', 'phone', 'address'])
            ->map(fn ($c) => ['name' => $c->name, 'phone' => $c->phone, 'address' => $c->address])
            ->values();

        // Pré-preenchimento vindo da ficha do cliente (?cliente=ID) ou do mapa de mesas (?mesa=N)
        $prefill = [];

        if ($request->filled('cliente') && $customer = Customer::find($request->query('cliente'))) {
            $prefill = [
                'name'    => $customer->name,
                'phone'   => $customer->phone,
                'address' => $customer->address,
                'type'    => $customer->address ? 'delivery' : null,
            ];
        }

        if ($request->filled('mesa')) {
            $prefill['type'] = 'salao';
            $prefill['table'] = (string) (int) $request->query('mesa');
            $prefill['name'] ??= 'Mesa ' . $prefill['table'];
        }

        return view('pedidos.create', [
            'products'    => $products,
            'customers'   => $customers,
            'prefill'     => $prefill,
            'tables'      => SalonTable::orderBy('number')->pluck('number'),
            'borders'     => config('rtfood.bordas', []),
            'deliveryFee' => (float) config('rtfood.taxa_entrega', 0),
            'types'       => Order::TYPES,
            'payments'    => Order::PAYMENTS,
        ]);
    }

    public function store(Request $request)
    {
        // O carrinho chega como JSON (montado na tela)
        $cart = json_decode((string) $request->input('items', '[]'), true);
        $request->merge(['cart' => is_array($cart) ? array_values($cart) : []]);

        $data = $request->validate([
            'customer_name'            => ['required', 'string', 'max:100'],
            'customer_phone'           => ['nullable', 'string', 'max:20'],
            'type'                     => ['required', Rule::in(array_keys(Order::TYPES))],
            'address'                  => ['nullable', 'required_if:type,delivery', 'string', 'max:255'],
            'table_number'             => ['nullable', 'string', 'max:10'],
            'payment_method'           => ['required', Rule::in(array_keys(Order::PAYMENTS))],
            'change_for'               => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'delivery_fee'             => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'discount'                 => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'notes'                    => ['nullable', 'string', 'max:500'],
            'print_copies'             => ['nullable', 'integer', 'in:0,1,2'],

            'cart'                     => ['required', 'array', 'min:1', 'max:60'],
            'cart.*.product_id'        => ['required', 'integer', Rule::exists('products', 'id')],
            'cart.*.second_product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'cart.*.border'            => ['nullable', 'string', 'max:60'],
            'cart.*.border_price'      => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'cart.*.price'             => ['required', 'numeric', 'min:0', 'max:99999'],
            'cart.*.quantity'          => ['required', 'integer', 'min:1', 'max:99'],
            'cart.*.notes'             => ['nullable', 'string', 'max:255'],
        ], $this->messages() + [
            'cart.required'        => 'Adicione pelo menos um item ao pedido.',
            'cart.min'             => 'Adicione pelo menos um item ao pedido.',
            'address.required_if'  => 'Informe o endereço de entrega.',
            'cart.*.product_id.exists' => 'Um dos itens não existe mais no cardápio.',
        ], array_merge($this->attributes(), [
            'customer_name'  => 'o nome do cliente',
            'customer_phone' => 'o telefone',
            'table_number'   => 'a mesa',
            'payment_method' => 'a forma de pagamento',
            'change_for'     => 'o troco',
            'delivery_fee'   => 'a taxa de entrega',
            'discount'       => 'o desconto',
        ]));

        $products = Product::whereIn('id', collect($data['cart'])
            ->flatMap(fn ($i) => [$i['product_id'], $i['second_product_id'] ?? null])
            ->filter()->unique())
            ->get()
            ->keyBy('id');

        $items = [];

        foreach ($data['cart'] as $line) {
            $first  = $products[$line['product_id']];
            $second = ! empty($line['second_product_id']) && $line['second_product_id'] != $first->id
                ? $products[$line['second_product_id']]
                : null;

            $isPizza = $first->category === 'pizza';

            if ($isPizza) {
                $description = $second
                    ? "Pizza ½ {$first->name} + ½ {$second->name}"
                    : "Pizza {$first->name}";
            } else {
                $description = $first->name;
                $second = null;
            }

            // Regra: pizza meio a meio cobra o valor do sabor mais caro
            $basePrice = max((float) $first->price, (float) ($second?->price ?? 0));

            $border      = $isPizza ? trim((string) ($line['border'] ?? '')) : '';
            $borderPrice = $border !== '' ? (float) ($line['border_price'] ?? 0) : 0;
            $unitPrice   = (float) $line['price'];   // pode ter sido editado pelo atendente
            $quantity    = (int) $line['quantity'];

            $items[] = [
                'product_id'        => $first->id,
                'second_product_id' => $second?->id,
                'category'          => $first->category,
                'description'       => $description,
                'border'            => $border !== '' ? $border : null,
                'border_price'      => $borderPrice,
                'base_price'        => $basePrice,
                'unit_price'        => $unitPrice,
                'quantity'          => $quantity,
                'notes'             => $line['notes'] ?? null,
                'total'             => round(($unitPrice + $borderPrice) * $quantity, 2),
            ];
        }

        $subtotal    = round(array_sum(array_column($items, 'total')), 2);
        $deliveryFee = $data['type'] === 'delivery' ? (float) ($data['delivery_fee'] ?? 0) : 0;
        $discount    = (float) ($data['discount'] ?? 0);

        $order = DB::transaction(function () use ($data, $items, $subtotal, $deliveryFee, $discount, $request) {
            // Cadastra o cliente automaticamente (ou reaproveita o cadastro existente)
            $customer = Customer::findOrCreateFromOrder(
                $data['customer_name'],
                $data['customer_phone'] ?? null,
                $data['type'] === 'delivery' ? $data['address'] : null,
            );

            $order = Order::create([
                'user_id'           => $request->user()->id,
                'customer_id'       => $customer->id,
                'customer_name'     => trim($data['customer_name']),
                'customer_phone'    => $data['customer_phone'] ?? null,
                'type'              => $data['type'],
                'address'           => $data['type'] === 'delivery' ? $data['address'] : null,
                'table_number'      => $data['type'] === 'salao' ? $this->normalizeTable($data['table_number'] ?? null) : null,
                'status'            => 'recebido',
                'status_changed_at' => now(),
                'payment_method'    => $data['payment_method'],
                'change_for'        => $data['payment_method'] === 'dinheiro' ? ($data['change_for'] ?? null) : null,
                'subtotal'          => $subtotal,
                'delivery_fee'      => $deliveryFee,
                'discount'          => $discount,
                'total'             => max(0, round($subtotal + $deliveryFee - $discount, 2)),
                'notes'             => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        $total = 'R$ ' . number_format((float) $order->total, 2, ',', '.');

        // Impressão do cupom (0, 1 ou 2 vias, escolhido na tela)
        $copies = (int) ($data['print_copies'] ?? config('rtfood.impressora.vias_padrao', 2));

        return redirect()
            ->route('pedidos.create')
            ->with('success', "Pedido #{$order->id} de {$order->customer_name} registrado • {$total}")
            ->with($this->printOrFlash($order, $copies));
    }

    /*
    |--------------------------------------------------------------------------
    | Andamento do pedido
    |--------------------------------------------------------------------------
    */

    public function advance(Request $request, Order $pedido)
    {
        $next = $pedido->nextStatus();

        if (! $next) {
            return back()->with('error', "O pedido #{$pedido->id} já está finalizado.");
        }

        $changes = [
            'status'            => $next,
            'status_changed_at' => now(),
            // Saiu da cozinha: registra para o tempo médio de preparo
            'ready_at'          => in_array($next, ['entrega', 'retirada'], true) ? now() : $pedido->ready_at,
        ];

        // Saiu para entrega: guarda o motoboy escolhido (só motoboys ativos)
        $courier = null;
        if ($next === 'entrega' && $request->filled('courier_id')) {
            $courier = StaffMember::where('active', true)
                ->where('is_courier', true)
                ->find($request->input('courier_id'));

            if (! $courier) {
                return back()->with('error', 'Motoboy inválido ou inativo. Escolha outro na lista.');
            }

            $changes['courier_id'] = $courier->id;
        }

        $pedido->update($changes);

        // Opcional: imprime a via do motoboy (já com o nome) quando o pedido sai para entrega
        $print = [];
        if ($next === 'entrega' && config('rtfood.impressora.imprimir_motoboy_na_saida')) {
            $print = $this->printOrFlash($pedido->fresh(), 1, 'motoboy');
        }

        $message = "Pedido #{$pedido->id}: " . Order::STATUS[$next];
        $message .= $courier ? " com {$courier->name}." : '.';

        return back()->with('success', $message)->with($print);
    }

    /*
    |--------------------------------------------------------------------------
    | Impressão
    |--------------------------------------------------------------------------
    */

    /**
     * Página do cupom em 80 mm (impressão pelo navegador).
     * ?vias=1|2  ou  ?via=loja|motoboy|cozinha   (&auto=1 abre a impressão sozinha)
     */
    public function receipt(Request $request, Order $pedido)
    {
        $printer = ReceiptPrinter::make();
        $only = in_array($request->query('via'), ['loja', 'motoboy', 'cozinha'], true) ? $request->query('via') : null;
        $copies = max(1, min(2, (int) $request->query('vias', 2)));

        return view('pedidos.cupom', [
            'order' => $pedido,
            'vias'  => array_map(
                fn ($via) => $printer->lines($pedido, $via),
                $printer->vias($pedido, $copies, $only)
            ),
            'auto'  => $request->boolean('auto'),
        ]);
    }

    /**
     * Reimprimir (botão da impressora na lista de pedidos).
     */
    public function reprint(Request $request, Order $pedido)
    {
        $copies = max(1, min(2, (int) $request->input('vias', config('rtfood.impressora.vias_padrao', 2))));

        return back()
            ->with('success', "Pedido #{$pedido->id} enviado para impressão.")
            ->with($this->printOrFlash($pedido, $copies));
    }

    /**
     * Página de teste da impressora.
     */
    public function printTest()
    {
        $printer = ReceiptPrinter::make();

        if (! $printer->isDirect()) {
            return back()->with('error', 'A impressão está no modo "navegador": use o botão de impressora de um pedido para testar. '
                . 'Para imprimir direto, configure PRINTER_CONNECTOR no .env (veja a documentação).');
        }

        try {
            $printer->printTest();
        } catch (\Throwable $e) {
            return back()->with('error', 'Falha na impressora: ' . $e->getMessage());
        }

        return back()->with('success', 'Página de teste enviada para a impressora.');
    }

    /**
     * Imprime direto na impressora ou, no modo navegador, devolve o link do cupom para a tela abrir.
     * Retorna o que deve ir para a sessão (aviso de erro ou link de impressão).
     */
    private function printOrFlash(Order $order, int $copies, ?string $only = null): array
    {
        if ($copies <= 0 && ! $only) {
            return [];
        }

        $printer = ReceiptPrinter::make();

        if (! $printer->isDirect()) {
            return ['print_url' => route('pedidos.cupom', array_filter([
                'pedido' => $order->id,
                'vias'   => $only ? null : $copies,
                'via'    => $only,
                'auto'   => 1,
            ]))];
        }

        try {
            $printer->printOrder($order, $copies, $only);

            return [];
        } catch (\Throwable $e) {
            report($e);

            return [
                'error'     => 'Pedido salvo, mas a impressora não respondeu: ' . $e->getMessage(),
                'print_url' => null,
            ];
        }
    }

    public function cancel(Order $pedido)
    {
        if (in_array($pedido->status, ['concluido', 'cancelado'], true)) {
            return back()->with('error', "O pedido #{$pedido->id} não pode mais ser cancelado.");
        }

        $pedido->update(['status' => 'cancelado', 'status_changed_at' => now()]);

        return back()->with('success', "Pedido #{$pedido->id} cancelado.");
    }

    /**
     * "05" e "5" viram a mesma mesa.
     */
    private function normalizeTable(?string $table): ?string
    {
        $table = trim((string) $table);

        if ($table === '') {
            return null;
        }

        return ctype_digit($table) ? (string) (int) $table : $table;
    }
}
