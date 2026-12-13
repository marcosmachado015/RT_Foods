<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        $search   = trim((string) $request->query('busca'));
        $category = $request->query('categoria');

        if ($category && ! isset(Product::CATEGORIES[$category])) {
            $category = null;
        }

        $products = Product::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('ingredients', 'like', "%{$search}%");
                });
            })
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderByDesc('active')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        // Contagem por categoria para as abas
        $counts = Product::selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Margem média dos itens ativos com valor
        $actives = Product::where('active', true)->where('price', '>', 0)->get(['price', 'cost']);
        $averageMargin = $actives->isEmpty()
            ? null
            : round($actives->avg(fn ($p) => ($p->price - $p->cost) / $p->price * 100), 1);

        return view('cardapio.index', [
            'products'      => $products,
            'categories'    => Product::CATEGORIES,
            'icons'         => Product::CATEGORY_ICONS,
            'counts'        => $counts,
            'total'         => $counts->sum(),
            'activeCount'   => Product::where('active', true)->count(),
            'averageMargin' => $averageMargin,
            'filters'       => compact('search', 'category'),
        ]);
    }

    public function create(Request $request)
    {
        $category = $request->query('categoria');

        return view('cardapio.form', [
            'product' => new Product([
                'active'   => true,
                'category' => isset(Product::CATEGORIES[$category ?? '']) ? $category : 'pizza',
            ]),
            'categories' => Product::CATEGORIES,
            'icons'      => Product::CATEGORY_ICONS,
        ]);
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        return redirect()
            ->route('cardapio.index', ['categoria' => $product->category])
            ->with('success', "\"{$product->name}\" adicionado ao cardápio!");
    }

    public function edit(Product $item)
    {
        return view('cardapio.form', [
            'product'    => $item,
            'categories' => Product::CATEGORIES,
            'icons'      => Product::CATEGORY_ICONS,
        ]);
    }

    public function update(Request $request, Product $item)
    {
        $item->update($this->validated($request, $item));

        return redirect()
            ->route('cardapio.index', ['categoria' => $item->category])
            ->with('success', "\"{$item->name}\" atualizado!");
    }

    public function destroy(Product $item)
    {
        $item->delete();

        return redirect()
            ->route('cardapio.index')
            ->with('success', "\"{$item->name}\" removido do cardápio.");
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        // Limpa os ingredientes: tira espaços, vazios e repetidos
        $ingredients = collect($request->input('ingredients', []))
            ->map(fn ($i) => trim((string) $i))
            ->filter()
            ->unique(fn ($i) => mb_strtolower($i))
            ->values()
            ->all();

        $request->merge(['ingredients' => $ingredients]);

        $data = $request->validate([
            'category'      => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'name'          => [
                'required', 'string', 'max:100',
                Rule::unique('products', 'name')
                    ->where('category', $request->input('category'))
                    ->ignore($product?->id),
            ],
            'ingredients'   => ['nullable', 'array', 'max:30'],
            'ingredients.*' => ['string', 'max:60'],
            'price'         => ['required', 'numeric', 'min:0', 'max:99999'],
            'cost'          => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'notes'         => ['nullable', 'string', 'max:2000'],
        ], $this->messages() + [
            'name.unique' => 'Já existe um item com esse nome nesta categoria.',
        ], array_merge($this->attributes(), [
            'name'          => 'o nome do sabor',
            'price'         => 'o valor do item',
            'cost'          => 'o custo do item',
            'ingredients'   => 'os ingredientes',
            'ingredients.*' => 'o ingrediente',
        ]));

        $data['cost']   = $data['cost'] ?? 0;
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
