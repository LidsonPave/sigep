<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProcessoJudicialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $processoId = $this->route('processo')?->id;

        $rules = [
            'crime_id' => ['nullable', 'exists:crimes,id'],
            'crime_outro' => ['nullable', 'string', 'max:255'],
            'numero_processo' => ['required', 'string', 'max:100', Rule::unique('processos_judiciais', 'numero_processo')->ignore($processoId)],
            'tribunal' => ['required', 'string', 'max:150'],
            'data_abertura' => ['required', 'date', 'before_or_equal:today'],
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
            $temCrimeCatalogo = filled($this->input('crime_id'));
            $temCrimeOutro = filled($this->input('crime_outro'));

            if (! $temCrimeCatalogo && ! $temCrimeOutro) {
                $validator->errors()->add('crime_id', 'Selecione um crime do catálogo ou escolha "Outro" e descreva.');
            }

            if ($temCrimeCatalogo && $temCrimeOutro) {
                $validator->errors()->add('crime_id', 'Selecione apenas uma opção: crime do catálogo OU "Outro".');
            }
        });
    }

    protected function passedValidation(): void
    {
        // Garantir mutua exclusividade nos dados guardados, independente do que veio do form.
        if (filled($this->input('crime_id'))) {
            $this->merge(['crime_outro' => null]);
        } else {
            $this->merge(['crime_id' => null]);
        }
    }

    public function attributes(): array
    {
        return [
            'crime_id' => 'crime',
            'crime_outro' => 'outro crime',
            'numero_processo' => 'número do processo',
            'tribunal' => 'tribunal',
            'data_abertura' => 'data de abertura',
            'observacoes' => 'observações',
            'recluso_id' => 'recluso',
        ];
    }

    public function messages(): array
    {
        return [
            'numero_processo.unique' => 'Já existe um processo registado com este número.',
            'data_abertura.before_or_equal' => 'A data de abertura não pode ser no futuro.',
        ];
    }
}
