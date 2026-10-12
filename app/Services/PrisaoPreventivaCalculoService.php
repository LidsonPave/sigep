<?php

namespace App\Services;

use App\Models\Configuracao;
use App\Models\PrisaoPreventiva;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PrisaoPreventivaCalculoService
{
    /**
     * Calcula a fase actual, o prazo aplicavel (se houver) e o estado do acompanhamento.
     * Devolve um array associativo pronto a usar nas views.
     */
    public function calcular(PrisaoPreventiva $pp): array
    {
        if ($pp->encerrada) {
            return [
                'fase' => 'Acompanhamento encerrado', 'limiteMeses' => null, 'dataLimite' => null,
                'dataReferencia' => $pp->data_fim,
                'diasDecorridos' => max(0, $this->diasEntre($pp->data_inicio, $pp->data_fim)),
                'diasRestantes' => null, 'estado' => 'encerrado', 'estadoLabel' => 'Encerrado',
                'notaExtra' => $pp->motivo_encerramento_label,
            ];
        }

        if ($pp->em_recurso && $pp->data_sentenca_1a_instancia && $pp->pena_fixada_meses) {
            return $this->calcularFaseRecurso($pp);
        }

        if ($pp->data_despacho_pronuncia) {
            return $this->calcularFase3($pp);
        }

        if ($pp->data_notificacao_acusacao) {
            return $this->calcularFase2($pp);
        }

        return $this->calcularFase1($pp);
    }

    /**
     * Todos os acompanhamentos de prisao preventiva, com o calculo de fase/estado ja anexado.
     * Base reutilizada pelo Dashboard, pelo sino de alertas no cabecalho, e pela pagina de Alertas.
     */
    public function todosComCalculo(): Collection
    {
        $ordem = ['vencido' => 0, 'proximo' => 1, 'sem_prazo' => 2, 'dentro_prazo' => 3];

        return PrisaoPreventiva::with(['processo.recluso', 'processo.crime'])
            ->whereNull('data_fim')
            ->get()
            ->map(function ($pp) {
                $pp->calculo = $this->calcular($pp);

                return $pp;
            })
            ->sortBy(fn ($pp) => $ordem[$pp->calculo['estado']] ?? 4)
            ->values();
    }

    /**
     * Numero inteiro de dias entre duas datas, com sinal explicito e sem componente de hora
     * (evita valores fraccionados tipo "13.152389..." quando um dos lados inclui a hora atual).
     * Positivo se $para for depois de $de; negativo se $para for antes de $de.
     */
    private function diasEntre(Carbon $de, Carbon $para): int
    {
        $de = $de->copy()->startOfDay();
        $para = $para->copy()->startOfDay();
        $dias = (int) abs($de->diffInDays($para));

        return $para->lt($de) ? -$dias : $dias;
    }

    private function calcularFase1(PrisaoPreventiva $pp): array
    {
        $meses = $this->limiteMesesFase1($pp);
        $dataLimite = Carbon::parse($pp->data_inicio)->addMonths($meses);

        return $this->montarResultado(
            'Fase 1 — Até à Dedução da Acusação',
            $meses,
            $dataLimite,
            $pp->data_inicio
        );
    }

    private function limiteMesesFase1(PrisaoPreventiva $pp): int
    {
        if ($pp->excepcional_complexidade) {
            return 12;
        }
        if ($pp->categoria_especial !== 'nenhuma') {
            return 6;
        }

        return 4;
    }

    private function calcularFase2(PrisaoPreventiva $pp): array
    {
        $meses = $this->limiteMesesFase2($pp);
        $dataLimite = Carbon::parse($pp->data_notificacao_acusacao)->addMonths($meses);

        return $this->montarResultado(
            'Fase 2 — Até ao Despacho de Pronúncia',
            $meses,
            $dataLimite,
            $pp->data_notificacao_acusacao
        );
    }

    private function limiteMesesFase2(PrisaoPreventiva $pp): int
    {
        if ($pp->excepcional_complexidade) {
            return 16;
        }
        if ($pp->categoria_especial !== 'nenhuma') {
            return 10;
        }

        return 4;
    }

    /**
     * Fase 3: a lei (artigo 256, na redacao actual) nao define prazo maximo entre o
     * despacho de pronuncia e a sentenca de 1a instancia. Nao inventamos um limite:
     * mostramos so o tempo decorrido, com um estado neutro proprio.
     */
    private function calcularFase3(PrisaoPreventiva $pp): array
    {
        $diasDecorridos = $this->diasEntre(Carbon::parse($pp->data_despacho_pronuncia), Carbon::now());

        return [
            'fase' => 'Fase 3 — Pronúncia até Sentença de 1ª Instância',
            'limiteMeses' => null,
            'dataLimite' => null,
            'dataReferencia' => $pp->data_despacho_pronuncia,
            'diasDecorridos' => max($diasDecorridos, 0),
            'diasRestantes' => null,
            'estado' => 'sem_prazo',
            'estadoLabel' => 'Acompanhamento sem prazo legal definido',
            'notaExtra' => 'O artigo 256.º não estabelece, na redação actual, um prazo máximo para esta fase.',
        ];
    }

    private function calcularFaseRecurso(PrisaoPreventiva $pp): array
    {
        $dataLimite = Carbon::parse($pp->data_inicio)->addMonths($pp->pena_fixada_meses);

        return $this->montarResultado(
            'Após Condenação — Processo em Recurso',
            $pp->pena_fixada_meses,
            $dataLimite,
            $pp->data_inicio,
            'Prazo = duração total da pena fixada em 1ª instância, contada desde o início da prisão preventiva.'
        );
    }

    private function montarResultado(string $fase, int $limiteMeses, Carbon $dataLimite, $dataReferencia, ?string $notaExtra = null): array
    {
        $diasRestantes = $this->diasEntre(Carbon::now(), $dataLimite);
        $diasAlerta = Configuracao::atual()->dias_alerta_prisao_preventiva ?? 15;

        if ($diasRestantes < 0) {
            $estado = 'vencido';
            $estadoLabel = 'Vencido';
        } elseif ($diasRestantes <= $diasAlerta) {
            $estado = 'proximo';
            $estadoLabel = 'Próximo do Vencimento';
        } else {
            $estado = 'dentro_prazo';
            $estadoLabel = 'Dentro do Prazo';
        }

        return [
            'fase' => $fase,
            'limiteMeses' => $limiteMeses,
            'dataLimite' => $dataLimite,
            'dataReferencia' => $dataReferencia,
            'diasDecorridos' => null,
            'diasRestantes' => $diasRestantes,
            'estado' => $estado,
            'estadoLabel' => $estadoLabel,
            'notaExtra' => $notaExtra,
        ];
    }
}
