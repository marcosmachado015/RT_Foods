<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    use ValidatesInPortuguese;

    private const SORTS = [
        'recentes' => 'Pediram por último',
        'pedidos'  => 'Mais pedidos',
        'gasto'    => 'Maior gasto',
        'nome'     => 'Nome (A-Z)',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('busca'));
        $sort = array_key_exists($request->query('ordem'), self::SORTS) ? $request->query('ordem') : 'recentes';

        $valid = fn ($q) => $q->where('status', '!=', 'cancelado');

        $customers = Customer::query()
            ->withCount(['orders as orders_count' => $valid])
            ->withSum(['orders as orders_total' => $valid], 'total')
            ->withMax(['orders as last_order_at' => $valid], 'created_at')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when($sort === 'recentes', fn ($q) => $q->orderByDesc('last_order_at')->orderByDesc('id'))
            ->when($sort === 'pedidos', fn ($q) => $q->orderByDesc('orders_count'))
            ->when($sort === 'gasto', fn ($q) => $q->orderByDesc('orders_total'))
            ->when($sort === 'nome', fn ($q) => $q->orderBy('name'))
            ->paginate(20)
            ->withQueryString();

        return view('clientes.index', [
            'customers' => $customers,
            'sorts'     => self::SORTS,
            'filters'   => compact('search', 'sort'),
            'summary'   => [
                'total'     => Customer::count(),
                'new_month' => Customer::where('created_at', '>=', now()->startOfMonth())->count(),
                'recurring' => Customer::has('validOrders', '>=', 2)->count(),
                // Já pediram, mas não pedem há mais de 30 dias: bom público para uma promoção
                'inactive'  => Customer::has('validOrders')
                    ->whereDoesntHave('validOrders', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)))
                    ->count(),
            ],
        ]);
    }

    public function create()
    {
        return view('clientes.form', ['customer' => new Customer()]);
    }

    public function store(Request $request)
    {
        $customer = Customer::create($this->validated($request));

        return redirect()
            ->route('clientes.show', $customer)
            ->with('success', "Cliente {$customer->name} cadastrado!");
    }

    public function show(Customer $cliente)
    {
        $orders = $cliente->orders()->with('items')->latest('id')->limit(20)->get();
        $valid = $cliente->validOrders();

        $count = (clone $valid)->count();
        $total = (float) (clone $valid)->sum('total');

        return view('clientes.show', [
            'customer'  => $cliente,
            'orders'    => $orders,
            'favorites' => $this->favorites($cliente),
            'stats'     => [
                'count'  => $count,
                'total'  => $total,
                'ticket' => $count ? $total / $count : 0,
                'first'  => (clone $valid)->min('created_at'),
                'last'   => (clone $valid)->max('created_at'),
            ],
        ]);
    }

    public function edit(Customer $cliente)
    {
        return view('clientes.form', ['customer' => $cliente]);
    }

    public function update(Request $request, Customer $cliente)
    {
        $cliente->update($this->validated($request, $cliente));

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('success', 'Cadastro atualizado!');
    }

    public function destroy(Customer $cliente)
    {
        $cliente->delete(); // os pedidos continuam no histórico (só perdem o vínculo)

        return redirect()
            ->route('clientes.index')
            ->with('success', "Cliente {$cliente->name} excluído.");
    }

    /**
     * Sabores / itens que o cliente mais pede (meio a meio conta ½ para cada sabor).
     */
    private function favorites(Customer $customer): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.customer_id', $customer->id)
            ->where('orders.status', '!=', 'cancelado')
            ->toBase()
            ->selectRaw('order_items.product_id as p1, order_items.second_product_id as p2, SUM(order_items.quantity) as q')
            ->groupBy('order_items.product_id', 'order_items.second_product_id')
            ->get();

        $count = [];
        foreach ($rows as $row) {
            $share = $row->p2 ? 0.5 : 1;
            foreach (array_filter([$row->p1, $row->p2]) as $id) {
                $count[$id] = ($count[$id] ?? 0) + $row->q * $share;
            }
        }

        arsort($count);
        $names = Product::whereIn('id', array_keys($count))->pluck('name', 'id');

        return collect($count)
            ->take(3)
            ->map(fn ($qty, $id) => ['name' => $names[$id] ?? 'Item removido', 'qty' => $qty])
            ->values()
            ->all();
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:20', Rule::unique('customers', 'phone')->ignore($customer?->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'notes'   => ['nullable', 'string', 'max:2000'],
        ], $this->messages() + [
            'phone.unique' => 'Já existe um cliente com esse telefone.',
        ], $this->attributes());
    }
}
