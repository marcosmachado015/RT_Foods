<?php

namespace App\Http\Controllers\Concerns;

/**
 * Mensagens de validação em português, reaproveitadas pelos controllers.
 * Uso: $request->validate($regras, $this->messages(), $this->attributes());
 */
trait ValidatesInPortuguese
{
    protected function messages(): array
    {
        return [
            'required'        => 'Informe :attribute.',
            'string'          => 'O campo :attribute é inválido.',
            'max' => [
                'string'  => 'O campo :attribute deve ter no máximo :max caracteres.',
                'numeric' => 'O campo :attribute deve ser no máximo :max.',
                'array'   => 'O campo :attribute deve ter no máximo :max itens.',
                'file'    => 'O arquivo :attribute deve ter no máximo :max KB.',
            ],
            'min' => [
                'string'  => 'O campo :attribute deve ter pelo menos :min caracteres.',
                'numeric' => 'O campo :attribute deve ser no mínimo :min.',
                'array'   => 'O campo :attribute deve ter pelo menos :min itens.',
                'file'    => 'O arquivo :attribute deve ter pelo menos :min KB.',
            ],
            'numeric'         => 'O campo :attribute deve ser um número.',
            'email'           => 'Informe um e-mail válido.',
            'date'            => 'Informe uma data válida.',
            'in'              => 'Selecione uma opção válida para :attribute.',
            'boolean'         => 'O campo :attribute é inválido.',
            'before_or_equal' => 'O campo :attribute não pode ser uma data futura.',
            'after_or_equal'  => 'O campo :attribute deve ser igual ou posterior à data inicial.',
        ];
    }

    protected function attributes(): array
    {
        return [
            'name'          => 'o nome',
            'trade_name'    => 'o nome fantasia',
            'document'      => 'o documento',
            'category'      => 'a categoria',
            'contact_name'  => 'o contato',
            'phone'         => 'o telefone',
            'email'         => 'o e-mail',
            'address'       => 'o endereço',
            'city'          => 'a cidade',
            'notes'         => 'as observações',
            'type'          => 'o tipo',
            'role'          => 'a função',
            'pix_key'       => 'a chave PIX',
            'daily_rate'    => 'o valor da diária',
            'started_at'    => 'a data de início',
            'work_date'     => 'a data',
            'work_date_end' => 'a data final',
            'amount'        => 'o valor',
            'paid_at'       => 'a data do pagamento',
            'until'         => 'a data limite',
            'method'        => 'a forma de pagamento',
        ];
    }
}
