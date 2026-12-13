<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Order;
use App\Models\SalonTable;
use Illuminate\Http\Request;

class SalonTableController extends Controller
{
    use ValidatesInPortuguese;

    /**
     * Mapa do salão: a mesa fica "ocupada" quando tem pedido de salão em andamento.
     */
    public function index()
    {
        $tables = SalonTable::orderBy('number')->get();

        // toBase(): coleção comum, para o except() funcionar pelas chaves (número da mesa)
        $openOrders = $this->openOrders()->with('items')->orderBy('id')->get()
            ->toBase()
            ->groupBy(fn ($o) => (string) (int) $o->table_number);

        $map = $tables->map(function ($table) use ($openOrders) {
            $orders = $openOrders->get((string) $table->number, collect());

            return [
                'table'    => $table,
                'orders'   => $orders,
                'busy'     => $orders->isNotEmpty(),
                'total'    => (float) $orders->sum('total'),
                'since'    => $orders->min('created_at'),
                'customer' => $orders->first()?->customer_name,
                'items'    => $orders->flatMap->items->sum('quantity'),
                'ready'    => $orders->contains(fn ($o) => $o->status === 'retirada'),
            ];
        });

        // Pedidos de salão em andamento com mesa que não está cadastrada
        $orphans = $openOrders->except($tables->pluck('number')->map(fn ($n) => (string) $n)->all())->flatten(1);

        return view('mesas.index', [
            'map'     => $map,
            'areas'   => $tables->pluck('area')->filter()->unique()->values(),
            'orphans' => $orphans,
            'summary' => [
                'total' => $tables->count(),
                'busy'  => $map->where('busy', true)->count(),
                'free'  => $map->where('busy', false)->count(),
                'open'  => (float) $map->sum('total'),
                'seats' => (int) $tables->sum('seats'),
            ],
            'nextNumber' => ((int) $tables->max('number')) + 1,
        ]);
    }

    /**
     * Cria uma mesa ou várias de uma vez (de / até).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'from'  => ['required', 'integer', 'min:1', 'max:999'],
            'to'    => ['nullable', 'integer', 'gte:from', 'max:999'],
            'seats' => ['required', 'integer', 'min:1', 'max:30'],
            'area'  => ['nullable', 'string', 'max:40'],
        ], $this->messages() + [
            'to.gte' => 'O número final deve ser maior ou igual ao inicial.',
        ], ['from' => 'o número da mesa', 'to' => 'o número final', 'seats' => 'os lugares', 'area' => 'a área']);

        $to = $data['to'] ?? $data['from'];

        if ($to - $data['from'] > 50) {
            return back()->withInput()->with('error', 'Crie no máximo 50 mesas de uma vez.');
        }

        $existing = SalonTable::whereBetween('number', [$data['from'], $to])->pluck('number')->all();
        $created = 0;

        foreach (range($data['from'], $to) as $number) {
            if (in_array($number, $existing)) {
                continue;
            }

            SalonTable::create([
                'number' => $number,
                'seats'  => $data['seats'],
                'area'   => $data['area'] ?: null,
            ]);
            $created++;
        }

        if (! $created) {
            return back()->withInput()->with('error', 'Essas mesas já existem.');
        }

        return back()->with('success', $created === 1 ? 'Mesa criada.' : "{$created} mesas criadas.");
    }

    public function update(Request $request, SalonTable $mesa)
    {
        $data = $request->validate([
            'seats' => ['required', 'integer', 'min:1', 'max:30'],
            'area'  => ['nullable', 'string', 'max:40'],
        ], $this->messages(), ['seats' => 'os lugares', 'area' => 'a área']);

        $mesa->update(['seats' => $data['seats'], 'area' => $data['area'] ?: null]);

        return back()->with('success', "Mesa {$mesa->number} atualizada.");
    }

    public function destroy(SalonTable $mesa)
    {
        if ($this->openOrders()->where('table_number', (string) $mesa->number)->exists()) {
            return back()->with('error', "A mesa {$mesa->number} está ocupada. Feche a conta antes de excluir.");
        }

        $mesa->delete();

        return back()->with('success', "Mesa {$mesa->number} excluída.");
    }

    /**
     * Fecha a conta: conclui todos os pedidos em andamento da mesa.
     */
    public function close(SalonTable $mesa)
    {
        $count = $this->openOrders()
            ->where('table_number', (string) $mesa->number)
            ->update([
                'status'            => 'concluido',
                'status_changed_at' => now(),
                'updated_at'        => now(),
            ]);

        return back()->with('success', $count
            ? "Conta da mesa {$mesa->number} fechada ({$count} pedido(s) concluído(s))."
            : "A mesa {$mesa->number} não tinha pedidos em aberto.");
    }

    private function openOrders()
    {
        return Order::query()
            ->open()
            ->where('type', 'salao')
            ->whereNotNull('table_number')
            ->where('created_at', '>=', today()->subDay());
    }
}
