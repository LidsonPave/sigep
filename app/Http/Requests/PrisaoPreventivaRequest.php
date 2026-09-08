<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrisaoPreventivaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data_inicio' => ['required', 'date', 'before_or_equal:today'],
            'categoria_especial' => ['required', Rule::in(['nenhuma', 'terrorismo_violenta_organizada', 'pena_superior_8_anos'])],
        ];

        if ($this->isMethod('post')) {
            $rules['processo_id'] = ['required', 'exists:processos_judiciais,id'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'data_inicio' => 'data de início',
            'categoria_especial' => 'categoria especial',
            'processo_id' => 'processo',
        ];
    }

    public function messages(): array
    {
        return [
            'data_inicio.before_or_equal' => 'A data de início não pode ser no futuro.',
        ];
    }
}
