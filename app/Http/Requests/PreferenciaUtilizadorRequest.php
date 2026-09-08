<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreferenciaUtilizadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tema' => ['required', Rule::in(['claro', 'escuro', 'automatico'])],
            'tamanho_fonte' => ['required', Rule::in(['pequeno', 'normal', 'grande'])],
            'alertas_visuais' => ['nullable', 'boolean'],
            'som_alertas_criticos' => ['nullable', 'boolean'],
            'bloqueio_automatico_minutos' => ['required', Rule::in([5, 10, 15])],
        ];
    }

    public function attributes(): array
    {
        return [
            'tema' => 'tema',
            'tamanho_fonte' => 'tamanho da fonte',
            'alertas_visuais' => 'alertas visuais',
            'som_alertas_criticos' => 'som para alertas críticos',
            'bloqueio_automatico_minutos' => 'bloqueio automático da sessão',
        ];
    }
}
