<?php

namespace App\Services;

use App\Models\PrisaoPreventiva;
use App\Models\SituacaoJuridica;
use App\Models\User;
use App\Support\Auditoria;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PrisaoPreventivaEncerramentoService
{
    public function encerrar(PrisaoPreventiva $prisaoPreventiva, array $dados, User $utilizador): void
    {
        $nomeSituacao = $dados['motivo_encerramento'] === 'condenacao_definitiva' ? 'Condenado' : 'Libertado';
        $novaSituacao = SituacaoJuridica::where('nome', $nomeSituacao)->firstOrFail();
        app(ProcessoSituacaoService::class)->alterar(
            $prisaoPreventiva->processo,
            $novaSituacao,
            [
                'data_alteracao' => $dados['data_fim'],
                'cela_id' => $dados['cela_id'] ?? null,
                'observacoes' => trim(PrisaoPreventiva::MOTIVOS_ENCERRAMENTO[$dados['motivo_encerramento']].'. Decisão: '.$dados['referencia_encerramento'].'. '.($dados['observacoes_encerramento'] ?? '')),
            ],
            $utilizador,
            $dados
        );
    }

    public function validar(PrisaoPreventiva $prisaoPreventiva, array $dados): void
    {
        if ($prisaoPreventiva->encerrada) {
            throw ValidationException::withMessages(['tipo_acontecimento' => 'Este acompanhamento já está encerrado.']);
        }
        if (! array_key_exists($dados['motivo_encerramento'] ?? '', PrisaoPreventiva::MOTIVOS_ENCERRAMENTO)) {
            throw ValidationException::withMessages(['motivo_encerramento' => 'Seleccione um motivo de encerramento válido.']);
        }
        if (blank($dados['referencia_encerramento'] ?? null)) {
            throw ValidationException::withMessages(['referencia_encerramento' => 'Indique a referência da decisão que fundamenta o término.']);
        }
        $dataFim = Carbon::parse($dados['data_fim'])->startOfDay();
        if ($dataFim->gt(today())) {
            throw ValidationException::withMessages(['data_fim' => 'A data de término não pode ser no futuro.']);
        }
        foreach (['data_inicio', 'data_deducao_acusacao', 'data_notificacao_acusacao', 'data_despacho_pronuncia', 'data_declaracao_complexidade', 'data_sentenca_1a_instancia'] as $campo) {
            if ($prisaoPreventiva->$campo && $dataFim->lt($prisaoPreventiva->$campo)) {
                throw ValidationException::withMessages(['data_fim' => 'A data de término não pode ser anterior ao início ou aos acontecimentos já registados.']);
            }
        }
        if ($dados['motivo_encerramento'] === 'condenacao_definitiva' && ! $prisaoPreventiva->data_sentenca_1a_instancia) {
            throw ValidationException::withMessages(['motivo_encerramento' => 'Registe primeiro a sentença de 1.ª instância antes de indicar a condenação definitiva.']);
        }
    }

    public function registar(PrisaoPreventiva $prisaoPreventiva, array $dados, User $utilizador): void
    {
        $prisaoPreventiva->update([
            'data_fim' => $dados['data_fim'],
            'motivo_encerramento' => $dados['motivo_encerramento'],
            'referencia_encerramento' => $dados['referencia_encerramento'],
            'observacoes_encerramento' => $dados['observacoes_encerramento'] ?? null,
            'encerrado_por' => $utilizador->id,
            'em_recurso' => $dados['motivo_encerramento'] === 'condenacao_definitiva' ? false : $prisaoPreventiva->em_recurso,
        ]);
        Auditoria::registar('Encerrar Prisão Preventiva', 'prisoes_preventivas', $prisaoPreventiva->id,
            'Encerrou o acompanhamento do processo '.$prisaoPreventiva->processo->numero_processo.'. Motivo: '.$prisaoPreventiva->motivo_encerramento_label.'. Decisão: '.$dados['referencia_encerramento']);
    }
}
