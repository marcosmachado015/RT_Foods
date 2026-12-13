<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'type', 'category', 'description', 'amount', 'date', 'payment_method'])]
class CashEntry extends Model
{
    // Categorias de saída (despesas)
    public const OUT_CATEGORIES = [
        'fornecedores' => 'Fornecedores / Insumos',
        'equipe'       => 'Equipe (salários e extras)',
        'aluguel'      => 'Aluguel',
        'contas'       => 'Energia, água, gás e internet',
        'embalagens'   => 'Embalagens',
        'manutencao'   => 'Manutenção',
        'marketing'    => 'Marketing / Delivery apps',
        'impostos'     => 'Impostos e taxas',
        'retirada'     => 'Retirada dos sócios',
        'outros'       => 'Outras despesas',
    ];

    // Categorias de entrada (além das vendas, que entram sozinhas)
    public const IN_CATEGORIES = [
        'troco'   => 'Troco inicial / Aporte',
        'avulsa'  => 'Venda avulsa',
        'outros'  => 'Outros recebimentos',
    ];

    public const METHODS = [
        'dinheiro'      => 'Dinheiro',
        'pix'           => 'PIX',
        'debito'        => 'Débito',
        'credito'       => 'Crédito',
        'transferencia' => 'Transferência',
        'boleto'        => 'Boleto',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date'   => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        $list = $this->type === 'in' ? self::IN_CATEGORIES : self::OUT_CATEGORIES;

        return $list[$this->category] ?? $this->category;
    }
}
