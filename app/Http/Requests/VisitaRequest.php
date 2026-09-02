<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class VisitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'visitante_id' => ['nullable', 'exists:visitantes,id'],
            'visitante_nome' => ['nullable', 'string', 'max:150'],
            'visitante_documento' => ['nullable', 'string', 'max:50'],
            'visitante_contacto' => ['nullable', 'string', 'max:30'],
            'visitante_parentesco' => ['nullable', 'string', 'max:80'],
            'data_visita' => ['required', 'date', 'before_or_equal:today'],
            'hora_entrada' => ['required'],
            'hora_saida' => ['nullable'],
            'observacoes' => ['nullable', 'string'],
        ];

        if ($this->isMethod('post')) {
            $rules['recluso_id'] = ['required', 'exists:reclusos,id'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $temExistente = filled($this->input('visitante_id'));
            $temNovo = filled($this->input('visitante_nome')) || filled($this->input('visitante_documento'));

            if (! $temExistente && ! $temNovo) {
                $validator->errors()->add('visitante_id', 'Selecione um visitante existente ou registe um novo.');
            }

            if ($temExistente && $temNovo) {
                $validator->errors()->add('visitante_id', 'Selecione apenas uma opção: visitante existente OU novo visitante.');
            }

            if (! $temExistente && $temNovo && blank($this->input('visitante_nome'))) {
                $validator->errors()->add('visitante_nome', 'O nome do novo visitante é obrigatório.');
            }

            if (! $temExistente && $temNovo && blank($this->input('visitante_documento'))) {
                $validator->errors()->add('visitante_documento', 'O documento do novo visitante é obrigatório.');
            }

            $entrada = $this->input('hora_entrada');
            $saida = $this->input('hora_saida');
            if ($entrada && $saida && $saida <= $entrada) {
                $validator->errors()->add('hora_saida', 'A hora de saída deve ser posterior à hora de entrada.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'data_visita.before_or_equal' => 'A data da visita não pode ser no futuro.',
        ];
    }
}
