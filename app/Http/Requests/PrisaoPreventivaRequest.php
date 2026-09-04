<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            'data_deducao_acusacao' => ['nullable', 'date', 'before_or_equal:today'],
            'data_notificacao_acusacao' => ['nullable', 'date', 'before_or_equal:today'],
            'ha_audiencia_preliminar' => ['nullable', 'boolean'],
            'data_despacho_pronuncia' => ['nullable', 'date', 'before_or_equal:today'],
            'categoria_especial' => ['required', Rule::in(['nenhuma', 'terrorismo_violenta_organizada', 'pena_superior_8_anos'])],
            'excepcional_complexidade' => ['nullable', 'boolean'],
            'data_declaracao_complexidade' => ['nullable', 'date', 'before_or_equal:today'],
            'data_sentenca_1a_instancia' => ['nullable', 'date', 'before_or_equal:today'],
            'pena_fixada_meses' => ['nullable', 'integer', 'min:1', 'max:600'],
            'em_recurso' => ['nullable', 'boolean'],
            'observacoes' => ['nullable', 'string'],
        ];

        if ($this->isMethod('post')) {
            $rules['processo_id'] = ['required', 'exists:processos_judiciais,id'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $inicio = $this->input('data_inicio');
            $deducao = $this->input('data_deducao_acusacao');
            $notificacao = $this->input('data_notificacao_acusacao');
            $pronuncia = $this->input('data_despacho_pronuncia');

            // Sequencia logica das datas (cada evento so pode acontecer depois do anterior).
            if ($deducao && $inicio && $deducao < $inicio) {
                $validator->errors()->add('data_deducao_acusacao', 'Não pode ser anterior ao início da prisão preventiva.');
            }
            if ($notificacao && ! $deducao) {
                $validator->errors()->add('data_notificacao_acusacao', 'Só pode ser preenchida depois da dedução da acusação.');
            }
            if ($notificacao && $deducao && $notificacao < $deducao) {
                $validator->errors()->add('data_notificacao_acusacao', 'Não pode ser anterior à dedução da acusação.');
            }
            if ($pronuncia && ! $notificacao) {
                $validator->errors()->add('data_despacho_pronuncia', 'Só pode ser preenchida depois da notificação da acusação.');
            }
            if ($pronuncia && $notificacao && $pronuncia < $notificacao) {
                $validator->errors()->add('data_despacho_pronuncia', 'Não pode ser anterior à notificação da acusação.');
            }

            // Excepcional complexidade exige data de declaracao.
            if ($this->boolean('excepcional_complexidade') && blank($this->input('data_declaracao_complexidade'))) {
                $validator->errors()->add('data_declaracao_complexidade', 'Obrigatória quando a excepcional complexidade é assinalada.');
            }

            // Em recurso exige sentenca + pena fixada, para o calculo da Fase Recurso fazer sentido.
            if ($this->boolean('em_recurso')) {
                if (blank($this->input('data_sentenca_1a_instancia'))) {
                    $validator->errors()->add('data_sentenca_1a_instancia', 'Obrigatória quando o processo está em recurso.');
                }
                if (blank($this->input('pena_fixada_meses'))) {
                    $validator->errors()->add('pena_fixada_meses', 'Obrigatória quando o processo está em recurso (duração da pena fixada em 1ª instância).');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'data_inicio.before_or_equal' => 'A data de início não pode ser no futuro.',
        ];
    }
}
