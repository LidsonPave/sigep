<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CelaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $celaId = $this->route('cela')?->id;
        $blocoId = $this->input('bloco_id');

        return [
            'bloco_id' => ['required', 'exists:blocos,id'],
            'numero' => [
                'required', 'string', 'max:30',
                Rule::unique('celas', 'numero')->where(fn ($q) => $q->where('bloco_id', $blocoId))->ignore($celaId),
            ],
            'capacidade_maxima' => ['required', 'integer', 'min:1', 'max:200'],
            'status' => ['required', Rule::in(['Disponível', 'Ocupada', 'Lotada', 'Manutenção', 'Desativada'])],
            'descricao' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'bloco_id' => 'bloco',
            'numero' => 'número',
            'capacidade_maxima' => 'capacidade máxima',
            'status' => 'estado',
            'descricao' => 'descrição',
        ];
    }

    public function messages(): array
    {
        return [
            'numero.unique' => 'Já existe uma cela com este número neste bloco.',
        ];
    }
}
