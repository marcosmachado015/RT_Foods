<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidatesInPortuguese;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    use ValidatesInPortuguese;

    public function index(Request $request)
    {
        $search   = trim((string) $request->query('busca'));
        $category = $request->query('categoria');
        $status   = $request->query('status', 'ativos');

        $suppliers = Supplier::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('trade_name', 'like', "%{$search}%")
                      ->orWhere('document', 'like', "%{$search}%")
                      ->orWhere('contact_name', 'like', "%{$search}%");
                });
            })
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($status === 'ativos', fn ($query) => $query->where('active', true))
            ->when($status === 'inativos', fn ($query) => $query->where('active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('fornecedores.index', [
            'suppliers'   => $suppliers,
            'categories'  => Supplier::CATEGORIES,
            'totalActive' => Supplier::where('active', true)->count(),
            'total'       => Supplier::count(),
            'filters'     => compact('search', 'category', 'status'),
        ]);
    }

    public function create()
    {
        return view('fornecedores.form', [
            'supplier'   => new Supplier(['active' => true]),
            'categories' => Supplier::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $supplier = Supplier::create($this->validated($request));

        return redirect()
            ->route('fornecedores.index')
            ->with('success', "Fornecedor \"{$supplier->display_name}\" cadastrado com sucesso!");
    }

    public function edit(Supplier $fornecedor)
    {
        return view('fornecedores.form', [
            'supplier'   => $fornecedor,
            'categories' => Supplier::CATEGORIES,
        ]);
    }

    public function update(Request $request, Supplier $fornecedor)
    {
        $fornecedor->update($this->validated($request));

        return redirect()
            ->route('fornecedores.index')
            ->with('success', 'Fornecedor atualizado com sucesso!');
    }

    public function destroy(Supplier $fornecedor)
    {
        $fornecedor->delete();

        return redirect()
            ->route('fornecedores.index')
            ->with('success', 'Fornecedor excluído.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'trade_name'   => ['nullable', 'string', 'max:255'],
            'document'     => ['nullable', 'string', 'max:20'],
            'category'     => ['required', Rule::in(array_keys(Supplier::CATEGORIES))],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone'        => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:255'],
            'address'      => ['nullable', 'string', 'max:255'],
            'city'         => ['nullable', 'string', 'max:255'],
            'notes'        => ['nullable', 'string', 'max:2000'],
        ], $this->messages(), $this->attributes());

        $data['active'] = $request->boolean('active');

        return $data;
    }
}
