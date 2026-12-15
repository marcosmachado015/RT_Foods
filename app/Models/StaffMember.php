<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'type', 'role', 'is_courier', 'pay_type', 'phone', 'document', 'pix_key',
    'daily_rate', 'started_at', 'notes', 'active',
])]
class StaffMember extends Model
{
    public const TYPES = [
        'funcionario' => 'Funcionário',
        'freelancer'  => 'Freelancer',
    ];

    // Forma de pagamento
    public const PAY_TYPES = [
        'diaria'  => 'Por diária',
        'entrega' => 'Por entrega',
    ];

    public const ROLES = [
        'Pizzaiolo', 'Auxiliar de cozinha', 'Atendente', 'Caixa',
        'Garçom', 'Motoboy', 'Entregador', 'Limpeza', 'Gerente',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
            'started_at' => 'date',
            'active'     => 'boolean',
            'is_courier' => 'boolean',
        ];
    }

    public function workDays(): HasMany
    {
        return $this->hasMany(StaffWorkDay::class);
    }

    /**
     * Entregas feitas pelo motoboy: pedidos delivery que saíram com ele (sem cancelados).
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'courier_id')
            ->where('type', 'delivery')
            ->whereIn('status', ['entrega', 'concluido']);
    }

    /**
     * Entregas ainda não pagas ao motoboy.
     */
    public function pendingDeliveries(): HasMany
    {
        return $this->deliveries()->whereNull('courier_payment_id');
    }

    public function isPaidPerDelivery(): bool
    {
        return $this->pay_type === 'entrega';
    }

    public function payments(): HasMany
    {
        return $this->hasMany(StaffPayment::class);
    }

    /**
     * Dias trabalhados que ainda não foram pagos.
     */
    public function pendingWorkDays(): HasMany
    {
        return $this->workDays()->whereNull('staff_payment_id');
    }

    /**
     * Motoboys disponíveis: ativos e marcados como "Faz entregas".
     */
    public static function availableCouriers()
    {
        return static::query()
            ->where('active', true)
            ->where('is_courier', true)
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
