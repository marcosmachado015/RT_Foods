<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'trade_name', 'document', 'category', 'contact_name',
    'phone', 'email', 'address', 'city', 'notes', 'active',
])]
class Supplier extends Model
{
    public const CATEGORIES = [
        'insumos'     => 'Insumos / Ingredientes',
        'bebidas'     => 'Bebidas',
        'embalagens'  => 'Embalagens',
        'gas'         => 'Gás',
        'limpeza'     => 'Limpeza',
        'equipamentos'=> 'Equipamentos',
        'servicos'    => 'Serviços',
        'outros'      => 'Outros',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    /**
     * Nome principal para exibição (nome fantasia, se houver).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->trade_name ?: $this->name;
    }
}
