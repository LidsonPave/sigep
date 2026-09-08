<?php

namespace App\Http\Requests;

use App\Models\Cela;
use App\Models\ProcessoJudicial;
use App\Models\SituacaoJuridica;
use Illuminate\Foundation\Http\FormRequest;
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

            // Decisao D + F: transicao para Condenado exige nova cela compativel (bloco Condenado).
            if ($novaSituacao === 'Condenado') {
                $celaId = $this->input('cela_id');

                if (! $celaId) {
                    $validator->errors()->add('cela_id', 'Selecione a nova cela (em bloco Condenado) para esta transição.');
                    return;
                }

                $cela = Cela::with('bloco')->find($celaId);

                if (! $cela || ! $cela->bloco || $cela->bloco->tipo_ocupacao !== 'Condenado') {
                    $validator->errors()->add('cela_id', 'A cela escolhida tem de pertencer a um bloco Condenado.');
                    return;
                }

                $ocupacaoAtual = $cela->reclusos()->where('id', '!=', $processo->recluso_id)->count();
                if ($ocupacaoAtual >= $cela->capacidade_maxima) {
                    $validator->errors()->add('cela_id', "Esta cela já atingiu a capacidade máxima ({$cela->capacidade_maxima}). Escolha outra.");
                }
            }
        });
    }

    public function attributes(): array
    {
        return [
            'nova_situacao_juridica_id' => 'nova situação jurídica',
            'cela_id' => 'cela',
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
