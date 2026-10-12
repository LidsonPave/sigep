<?php

namespace App\Http\Requests;

use App\Models\ProcessoJudicial;
use App\Models\SituacaoJuridica;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AlterarSituacaoJuridicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nova_situacao_juridica_id' => ['required', 'exists:situacoes_juridicas,id'],
            'cela_id' => ['nullable', 'exists:celas,id'],
            'data_alteracao' => ['required', 'date', 'before_or_equal:now'],
            'observacoes' => ['nullable', 'string'],
            'sentenca_definitiva' => ['nullable', 'boolean'],
            'referencia_encerramento' => [Rule::requiredIf(function () {
                $pp = $this->route('processo')?->prisaoPreventiva;
                $novaSituacao = SituacaoJuridica::find($this->input('nova_situacao_juridica_id'))?->nome;

                return $pp && ! $pp->encerrada && ($novaSituacao === 'Libertado' || ($novaSituacao === 'Condenado' && $this->boolean('sentenca_definitiva')));
            }), 'nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var ProcessoJudicial $processo */
            $processo = $this->route('processo');
            $situacaoAtual = $processo->situacaoJuridica?->nome;
            $novaSituacao = SituacaoJuridica::find($this->input('nova_situacao_juridica_id'))?->nome;

            if (! $novaSituacao) {
                return;
            }

            $permitidas = ProcessoJudicial::transicoesPermitidas()[$situacaoAtual] ?? [];

            if (! in_array($novaSituacao, $permitidas, true)) {
                $validator->errors()->add(
                    'nova_situacao_juridica_id',
                    "Transição não permitida: {$situacaoAtual} → {$novaSituacao}."
                );

                return;
            }

        });
    }

    public function attributes(): array
    {
        return [
            'nova_situacao_juridica_id' => 'nova situação jurídica',
            'cela_id' => 'cela',
            'sentenca_definitiva' => 'sentença definitiva',
            'referencia_encerramento' => 'referência da decisão',
            'data_alteracao' => 'data da alteração',
            'observacoes' => 'observações',
        ];
    }

    public function messages(): array
    {
        return [
            'data_alteracao.before_or_equal' => 'A data/hora da alteração não pode ser no futuro.',
        ];
    }
}
