<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MovimentacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'tipo' => ['required', Rule::in(['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Outro'])],
            'descricao' => ['required', 'string', 'max:255'],
            'origem' => ['nullable', 'string', 'max:150'],
            'destino' => ['nullable', 'string', 'max:150'],
            'data_movimentacao' => ['required', 'date', 'before_or_equal:now'],
            'observacoes' => ['nullable', 'string'],
        ];

        if ($this->isMethod('post')) {
            $rules['recluso_id'] = ['required', 'exists:reclusos,id'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'tipo' => 'tipo',
            'descricao' => 'descrição',
            'origem' => 'origem',
            'destino' => 'destino',
            'data_movimentacao' => 'data da movimentação',
            'observacoes' => 'observações',
            'recluso_id' => 'recluso',
        ];
    }

    public function messages(): array
    {
        return [
            'data_movimentacao.before_or_equal' => 'A data/hora da movimentação não pode ser no futuro.',
        ];
    }
}
