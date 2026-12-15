<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category', 'name', 'ingredients', 'price', 'cost', 'notes', 'active'])]
class Product extends Model
{
    public const CATEGORIES = [
        'pizza'     => 'Pizza',
        'sanduiche' => 'Sanduíche',
        'outro'     => 'Outro',
        'adicional' => 'Adicional',
    ];

    // Nome no plural, usado nas abas
    public const CATEGORY_PLURALS = [
        'pizza'     => 'Pizzas',
        'sanduiche' => 'Sanduíches',
        'outro'     => 'Outros',
        'adicional' => 'Adicionais',
    ];

    public const CATEGORY_ICONS = [
        'pizza'     => 'pizza',
        'sanduiche' => 'sandwich',
        'outro'     => 'utensils-crossed',
        'adicional' => 'circle-plus',
    ];

    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
            'price'       => 'decimal:2',
            'cost'        => 'decimal:2',
            'active'      => 'boolean',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getCategoryIconAttribute(): string
    {
        return self::CATEGORY_ICONS[$this->category] ?? 'utensils-crossed';
    }

    /**
     * Lucro em reais (valor - custo).
     */
    public function getProfitAttribute(): float
    {
        return (float) $this->price - (float) $this->cost;
    }

    /**
     * Margem de lucro em % sobre o valor de venda.
     */
    public function getMarginAttribute(): ?float
    {
        if ((float) $this->price <= 0) {
            return null;
        }

        return round($this->profit / (float) $this->price * 100, 1);
    }
}
