<?php

namespace App\Http\Requests;

use App\Models\PrisaoPreventiva;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RegistarAcontecimentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'tipo_acontecimento' => ['required', Rule::in([
                'deducao_acusacao',
                'notificacao_acusacao',
                'despacho_pronuncia',
                'excepcional_complexidade',
                'condenacao_1a_instancia',
                'encerramento',
            ])],
        ];

        switch ($this->input('tipo_acontecimento')) {
            case 'encerramento':
                $rules['data_fim'] = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
                $rules['motivo_encerramento'] = ['required', Rule::in(array_keys(PrisaoPreventiva::MOTIVOS_ENCERRAMENTO))];
                $rules['referencia_encerramento'] = ['required', 'string', 'max:255'];
                $rules['observacoes_encerramento'] = ['nullable', 'string', 'max:3000'];
                $rules['cela_id'] = ['nullable', 'exists:celas,id'];
                $rules['confirmar_encerramento'] = ['accepted'];
                break;
            case 'deducao_acusacao':
                $rules['data_deducao_acusacao'] = ['required', 'date', 'before_or_equal:today'];
                break;
            case 'notificacao_acusacao':
                $rules['data_notificacao_acusacao'] = ['required', 'date', 'before_or_equal:today'];
                $rules['ha_audiencia_preliminar'] = ['nullable', 'boolean'];
                break;
            case 'despacho_pronuncia':
                $rules['data_despacho_pronuncia'] = ['required', 'date', 'before_or_equal:today'];
                break;
            case 'excepcional_complexidade':
                $rules['data_declaracao_complexidade'] = ['required', 'date', 'before_or_equal:today'];
                break;
            case 'condenacao_1a_instancia':
                $rules['data_sentenca_1a_instancia'] = ['required', 'date', 'before_or_equal:today'];
                $rules['pena_fixada_meses'] = ['required', 'integer', 'min:1', 'max:600'];
                $rules['em_recurso'] = ['nullable', 'boolean'];
                break;
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'data_fim' => 'data de término',
            'motivo_encerramento' => 'motivo do término',
            'referencia_encerramento' => 'referência da decisão',
            'observacoes_encerramento' => 'observações do término',
            'cela_id' => 'cela',
            'confirmar_encerramento' => 'confirmação do término',
            'tipo_acontecimento' => 'tipo de acontecimento',
            'data_deducao_acusacao' => 'data de dedução da acusação',
            'data_notificacao_acusacao' => 'data de notificação da acusação',
            'ha_audiencia_preliminar' => 'audiência preliminar',
            'data_despacho_pronuncia' => 'data do despacho de pronúncia',
            'data_declaracao_complexidade' => 'data da declaração de complexidade',
            'data_sentenca_1a_instancia' => 'data da sentença de 1ª instância',
            'pena_fixada_meses' => 'pena fixada',
            'em_recurso' => 'em recurso',
        ];
    }

    /**
     * Validacoes de sequencia (leves): o acontecimento nao pode ser anterior ao inicio
     * da prisao preventiva, nem anterior a um acontecimento anterior ja registado.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $pp = $this->route('prisaoPreventiva');
            if ($pp?->encerrada) {
                $validator->errors()->add('tipo_acontecimento', 'Este acompanhamento já está encerrado.');

                return;
            }
            $tipo = $this->input('tipo_acontecimento');
            $campoData = match ($tipo) {
                'deducao_acusacao' => 'data_deducao_acusacao',
                'notificacao_acusacao' => 'data_notificacao_acusacao',
                'despacho_pronuncia' => 'data_despacho_pronuncia',
                'excepcional_complexidade' => 'data_declaracao_complexidade',
                'condenacao_1a_instancia' => 'data_sentenca_1a_instancia',
                default => null,
            };

            if (! $campoData || blank($this->input($campoData))) {
                return;
            }

            $novaData = $this->input($campoData);

            if ($pp && $novaData < $pp->data_inicio->format('Y-m-d')) {
                $validator->errors()->add($campoData, 'Não pode ser anterior à data de início da prisão preventiva.');
            }

            // Se ja existir um acontecimento anterior na sequencia, a nova data nao pode ser anterior a ele.
            $anterior = match ($tipo) {
                'despacho_pronuncia' => $pp?->data_notificacao_acusacao,
                'condenacao_1a_instancia' => $pp?->data_despacho_pronuncia,
                default => null,
            };

            if ($anterior && $novaData < $anterior->format('Y-m-d')) {
                $validator->errors()->add($campoData, 'Não pode ser anterior ao acontecimento anterior já registado.');
            }
        });
    }
}
