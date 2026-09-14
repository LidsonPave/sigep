<?php

namespace App\Services;

use App\Models\Cela;
use Illuminate\Database\Eloquent\Builder;

/**
 * Centraliza a regra de compatibilidade fisica entre reclusos e celas/blocos.
 *
 * A compatibilidade e determinada por DOIS criterios independentes:
 *   - sexo do recluso == sexo do bloco;
 *   - situacao juridica do recluso == tipo_ocupacao do bloco.
 *
 * Nao depende do nome/letra do bloco (A/B) - por isso um "Bloco C" ou "Bloco D"
 * funciona automaticamente, sem alterar nenhuma linha desta classe.
 *
 * Usado em: ReclusoRequest, AlterarSituacaoJuridicaRequest, ReclusoController,
 * ProcessoJudicialController - unica fonte da regra, evita duplicacao.
 */
class CompatibilidadeAlocacaoService
{
    /**
     * Query de Blocos compativeis com o sexo e a situacao juridica indicados
     * (sem considerar capacidade - serve para popular dropdowns/opcoes).
     */
    public function blocosCompativeis(?string $sexo, ?string $situacaoNome): Builder
    {
        $query = \App\Models\Bloco::query();

        if (! $sexo || ! $situacaoNome || $situacaoNome === 'Libertado') {
            // Sem sexo/situacao definidos, ou Libertado (nao ocupa cela fisica) - nenhum bloco serve.
            return $query->whereRaw('1 = 0');
        }

        return $query->where('sexo', $sexo)->where('tipo_ocupacao', $situacaoNome);
    }

    /**
     * Verifica se uma cela especifica pode receber um recluso com o sexo e a
     * situacao juridica indicados - considera sexo, tipo juridico E capacidade.
     *
     * @param  int|null  $reclusoIgnoradoId  Ao editar um recluso ja alocado nesta
     *   mesma cela, ignora-o na contagem de ocupacao (nao deve contar-se a ele proprio).
     * @return array{compativel: bool, motivo: string|null}
     */
    public function podeAlocar(Cela $cela, ?string $sexo, ?string $situacaoNome, ?int $reclusoIgnoradoId = null): array
    {
        $bloco = $cela->bloco;
        $mensagemIncompativel = 'Esta cela não é compatível com o sexo ou a situação jurídica do recluso.';

        if (! $bloco || ! $sexo || ! $situacaoNome) {
            return ['compativel' => false, 'motivo' => $mensagemIncompativel];
        }

        if ($bloco->sexo !== $sexo || $bloco->tipo_ocupacao !== $situacaoNome) {
            return ['compativel' => false, 'motivo' => $mensagemIncompativel];
        }

        $ocupacaoAtual = $cela->reclusos()
            ->when($reclusoIgnoradoId, fn ($q) => $q->where('id', '!=', $reclusoIgnoradoId))
            ->count();

        if ($ocupacaoAtual >= $cela->capacidade_maxima) {
            return [
                'compativel' => false,
                'motivo' => "Esta cela já atingiu a capacidade máxima definida ({$cela->capacidade_maxima} reclusos). Escolha outra cela.",
            ];
        }

        return ['compativel' => true, 'motivo' => null];
    }
}
