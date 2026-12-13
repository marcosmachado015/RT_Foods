<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id', 'product_id', 'second_product_id', 'category', 'description',
    'border', 'border_price', 'base_price', 'unit_price', 'quantity', 'notes', 'total',
])]
class OrderItem extends Model
{
    protected function casts(): array
    {
        return [
            'border_price' => 'decimal:2',
            'base_price'   => 'decimal:2',
            'unit_price'   => 'decimal:2',
            'total'        => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function secondProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'second_product_id');
    }

    /**
     * Resumo curto para cards e listas: "2x Pizza ½ Calabresa + ½ 4 Queijos (borda Catupiry)".
     */
    public function getSummaryAttribute(): string
    {
        $text = "{$this->quantity}x {$this->description}";

        if ($this->border) {
            $text .= " (borda {$this->border})";
        }

        return $text;
    }

    public function isCustomPrice(): bool
    {
        return (float) $this->unit_price !== (float) $this->base_price;
    }
}
