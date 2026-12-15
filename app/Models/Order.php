<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'customer_id', 'courier_id', 'courier_payment_id', 'customer_name', 'customer_phone', 'type', 'address', 'table_number',
    'status', 'status_changed_at', 'ready_at', 'payment_method', 'change_for',
    'subtotal', 'delivery_fee', 'discount', 'total', 'notes',
])]
class Order extends Model
{
    public const STATUS = [
        'recebido'  => 'Recebido',
        'preparo'   => 'Em Preparo',
        'entrega'   => 'Saiu para Entrega',
        'retirada'  => 'Pronto / Retirada',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    public const TYPES = [
        'delivery' => 'Delivery',
        'retirada' => 'Retirada',
        'salao'    => 'Salão',
    ];

    public const PAYMENTS = [
        'pix'      => 'PIX',
        'dinheiro' => 'Dinheiro',
        'credito'  => 'Cartão de crédito',
        'debito'   => 'Cartão de débito',
    ];

    protected function casts(): array
    {
        return [
            'status_changed_at' => 'datetime',
            'ready_at'          => 'datetime',
            'change_for'        => 'decimal:2',
            'subtotal'          => 'decimal:2',
            'delivery_fee'      => 'decimal:2',
            'discount'          => 'decimal:2',
            'total'             => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Motoboy que levou o pedido (cadastro da Equipe).
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class, 'courier_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pedidos que ainda estão em andamento (nem concluídos, nem cancelados).
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['concluido', 'cancelado']);
    }

    /**
     * Próximo status do fluxo. Delivery passa por "entrega"; retirada e salão por "pronto".
     */
    public function nextStatus(): ?string
    {
        return match ($this->status) {
            'recebido' => 'preparo',
            'preparo'  => $this->type === 'delivery' ? 'entrega' : 'retirada',
            'entrega', 'retirada' => 'concluido',
            default    => null,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getTypeLabelAttribute(): string
    {
        $label = self::TYPES[$this->type] ?? $this->type;

        return $this->type === 'salao' && $this->table_number
            ? "{$label} (Mesa {$this->table_number})"
            : $label;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENTS[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Texto do botão para avançar o status.
     */
    public function getNextActionLabelAttribute(): ?string
    {
        return match ($this->nextStatus()) {
            'preparo'   => 'Enviar p/ cozinha',
            'entrega'   => 'Saiu p/ entrega',
            'retirada'  => 'Marcar pronto',
            'concluido' => 'Concluir',
            default     => null,
        };
    }
}
