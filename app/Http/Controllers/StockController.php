<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('busca'));
        $filter = $request->query('validade');

        $items = StockItem::query()
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($filter === 'vencidos', fn ($q) => $q->whereDate('expiry_date', '<', today()))
            ->when($filter === 'vencendo', fn ($q) => $q->whereBetween('expiry_date', [today(), today()->addDays(7)]))
            ->orderBy('name')
            ->orderBy('expiry_date')
            ->paginate(25)
            ->withQueryString();

        // Item em edição (?editar=ID) carrega no formulário do topo
        $editing = $request->filled('editar') ? StockItem::find($request->query('editar')) : null;

        $all = StockItem::get(['quantity', 'unit_price']);

        return view('estoque.index', [
            'items'   => $items,
            'editing' => $editing,
            'units'   => StockItem::UNITS,
            'filters' => compact('search', 'filter'),
            'summary' => [
                'count'    => $all->count(),
                'value'    => $all->sum(fn ($i) => (float) $i->quantity * (float) $i->unit_price),
                'expiring' => StockItem::whereBetween('expiry_date', [today(), today()->addDays(7)])->count(),
                'expired'  => StockItem::whereDate('expiry_date', '<', today())->count(),
            ],
            'names' => StockItem::query()->distinct()->orderBy('name')->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $item = StockItem::create($this->validated($request));

        return redirect()
            ->route('estoque.index')
            ->with('success', "\"{$item->name}\" lançado no estoque ({$item->quantity_label}).");
    }

    public function update(Request $request, StockItem $produto)
    {
        $produto->update($this->validated($request));

        return redirect()
            ->route('estoque.index')
            ->with('success', "\"{$produto->name}\" atualizado.");
    }

    public function destroy(StockItem $produto)
    {
        $produto->delete();

        return back()->with('success', "\"{$produto->name}\" removido do estoque.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'unit'        => ['required', Rule::in(array_keys(StockItem::UNITS))],
            'quantity'    => ['required', 'numeric', 'min:0', 'max:999999'],
            'unit_price'  => ['required', 'numeric', 'min:0', 'max:999999'],
            'entry_date'  => ['required', 'date', 'before_or_equal:today'],
            'expiry_date' => ['nullable', 'date'],
        ], $this->messages(), array_merge($this->attributes(), [
            'name'        => 'o nome do produto',
            'unit'        => 'a unidade',
            'quantity'    => 'a quantidade',
            'unit_price'  => 'o valor do produto',
            'entry_date'  => 'a data de entrada',
            'expiry_date' => 'a data de validade',
        ]));

        // Produto por unidade não aceita quantidade quebrada
        if ($data['unit'] === 'un' && floor((float) $data['quantity']) != (float) $data['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => 'Produto por unidade deve ter quantidade inteira.',
            ]);
        }

        $data['name'] = trim($data['name']);

        return $data;
    }
}
