<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlocoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $blocoId = $this->route('bloco')?->id;

        return [
            'nome' => [
                'required', 'string', 'max:80',
                // Unicidade por sexo+nome, nao globalmente - "Bloco A" masculino
                // e "Bloco A" feminino sao entidades diferentes e podem coexistir.
                Rule::unique('blocos', 'nome')->where(fn ($q) => $q->where('sexo', $this->input('sexo')))->ignore($blocoId),
            ],
            'sexo' => ['required', Rule::in(['Masculino', 'Feminino'])],
            'tipo_ocupacao' => ['required', Rule::in(['Preventivo', 'Condenado'])],
            'descricao' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'sexo' => 'sexo',
            'tipo_ocupacao' => 'tipo de ocupação',
            'descricao' => 'descrição',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.unique' => 'Já existe um bloco com este nome.',
        ];
    }
}
