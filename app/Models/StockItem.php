<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'unit', 'quantity', 'unit_price', 'entry_date', 'expiry_date'])]
class StockItem extends Model
{
    public const UNITS = [
        'un' => 'Unidade',
        'kg' => 'Quilo (kg)',
    ];

    protected function casts(): array
    {
        return [
            'quantity'    => 'decimal:3',
            'unit_price'  => 'decimal:2',
            'entry_date'  => 'date',
            'expiry_date' => 'date',
        ];
    }

    /**
     * Valor total do lote (quantidade x valor).
     */
    public function getTotalValueAttribute(): float
    {
        return round((float) $this->quantity * (float) $this->unit_price, 2);
    }

    /**
     * Quantidade formatada: "12 un" ou "2,500 kg".
     */
    public function getQuantityLabelAttribute(): string
    {
        return $this->unit === 'kg'
            ? number_format((float) $this->quantity, 3, ',', '.') . ' kg'
            : number_format((float) $this->quantity, 0, ',', '.') . ' un';
    }

    /**
     * Situação da validade: vencido | vencendo (até 7 dias) | ok | sem_validade
     */
    public function getExpiryStatusAttribute(): string
    {
        if (! $this->expiry_date) {
            return 'sem_validade';
        }

        if ($this->expiry_date->lt(today())) {
            return 'vencido';
        }

        return $this->expiry_date->lte(today()->addDays(7)) ? 'vencendo' : 'ok';
    }
}
