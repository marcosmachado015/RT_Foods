<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'phone', 'address', 'notes'])]
class Customer extends Model
{
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Pedidos válidos (sem cancelados).
     */
    public function validOrders(): HasMany
    {
        return $this->orders()->where('status', '!=', 'cancelado');
    }

    /**
     * Encontra o cliente pelo telefone (ou pelo nome, se não tiver telefone).
     * Se não existir, cadastra. Se existir e estiver sem endereço, completa.
     */
    public static function findOrCreateFromOrder(string $name, ?string $phone, ?string $address): self
    {
        $name = trim($name);
        $phone = $phone ? trim($phone) : null;

        $query = static::query();
        $phone
            ? $query->where('phone', $phone)
            : $query->whereNull('phone')->whereRaw('LOWER(name) = ?', [mb_strtolower($name)]);

        $customer = $query->first();

        if (! $customer) {
            return static::create(['name' => $name, 'phone' => $phone, 'address' => $address]);
        }

        if ($address && ! $customer->address) {
            $customer->update(['address' => $address]);
        } else {
            $customer->touch(); // marca como cliente ativo recentemente
        }

        return $customer;
    }

    /**
     * Link do WhatsApp (wa.me) a partir do telefone.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->phone);

        if (strlen($digits) < 10) {
            return null;
        }

        return 'https://wa.me/' . (str_starts_with($digits, '55') ? $digits : '55' . $digits);
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->implode('');
    }
}
