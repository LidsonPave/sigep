<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfiguracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome_instituicao' => ['required', 'string', 'max:150'],
            'sigla' => ['nullable', 'string', 'max:20'],
            'logotipo' => ['nullable', 'image', 'max:2048'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'observacoes' => ['nullable', 'string'],
            'dias_alerta_prisao_preventiva' => ['required', 'integer', 'min:1', 'max:90'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome_instituicao' => 'nome da instituição',
            'sigla' => 'sigla',
            'logotipo' => 'logótipo',
            'endereco' => 'endereço',
            'telefone' => 'telefone',
            'email' => 'e-mail',
            'observacoes' => 'observações',
            'dias_alerta_prisao_preventiva' => 'dias de alerta',
        ];
    }
}
