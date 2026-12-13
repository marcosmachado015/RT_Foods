<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name', 'type', 'role', 'phone', 'document', 'pix_key',
    'daily_rate', 'started_at', 'notes', 'active',
])]
class StaffMember extends Model
{
    public const TYPES = [
        'funcionario' => 'Funcionário',
        'freelancer'  => 'Freelancer',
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
        ];
    }

    public function workDays(): HasMany
    {
        return $this->hasMany(StaffWorkDay::class);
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

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
