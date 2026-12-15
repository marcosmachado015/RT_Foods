<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'staff_member_id', 'user_id', 'paid_at', 'period_start', 'period_end',
    'days_count', 'deliveries_count', 'amount', 'method', 'notes',
])]
class StaffPayment extends Model
{
    public const METHODS = [
        'pix'           => 'PIX',
        'dinheiro'      => 'Dinheiro',
        'transferencia' => 'Transferência',
    ];

    protected function casts(): array
    {
        return [
            'paid_at'      => 'date',
            'period_start' => 'date',
            'period_end'   => 'date',
            'amount'       => 'decimal:2',
        ];
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workDays(): HasMany
    {
        return $this->hasMany(StaffWorkDay::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }

    /**
     * Pedidos (entregas) quitados por este pagamento.
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'courier_payment_id');
    }

    /**
     * "4 dia(s)" ou "12 entrega(s)", conforme o tipo de pagamento.
     */
    public function getQuantityLabelAttribute(): string
    {
        return $this->deliveries_count !== null
            ? $this->deliveries_count . ' entrega(s)'
            : $this->days_count . ' dia(s)';
    }
}
