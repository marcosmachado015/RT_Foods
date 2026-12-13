<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['staff_member_id', 'staff_payment_id', 'work_date', 'amount', 'notes'])]
class StaffWorkDay extends Model
{
    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'amount'    => 'decimal:2',
        ];
    }

    public function staffMember(): BelongsTo
    {
        return $this->belongsTo(StaffMember::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(StaffPayment::class, 'staff_payment_id');
    }

    public function isPaid(): bool
    {
        return $this->staff_payment_id !== null;
    }
}
