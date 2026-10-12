<?php

namespace App\Services;

use App\Models\Cela;
use App\Models\HistoricoSituacaoJuridica;
use App\Models\Movimentacao;
use App\Models\PrisaoPreventiva;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\User;
use App\Support\Auditoria;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProcessoSituacaoService
{
    public function __construct(
        private CompatibilidadeAlocacaoService $alocacao,
        private PrisaoPreventivaEncerramentoService $encerramentoService
    ) {}

    public function alterar(ProcessoJudicial $processo, SituacaoJuridica $novaSituacao, array $dados, User $utilizador, ?array $encerramento = null): void
    {
        DB::transaction(function () use ($processo, $novaSituacao, $dados, $utilizador, $encerramento) {
            $recluso = Recluso::whereKey($processo->recluso_id)->lockForUpdate()->firstOrFail();
            $processo = ProcessoJudicial::whereKey($processo->id)->lockForUpdate()->firstOrFail();
            $processo->load('situacaoJuridica');
            $prisaoPreventiva = PrisaoPreventiva::where('processo_id', $processo->id)->lockForUpdate()->first();
            $situacaoAnteriorId = $processo->situacao_juridica_id;
            $situacaoAnterior = $processo->situacaoJuridica->nome;
            $mesmaSituacao = $situacaoAnteriorId === $novaSituacao->id;
            if (! $mesmaSituacao && ! in_array($novaSituacao->nome, ProcessoJudicial::transicoesPermitidas()[$situacaoAnterior] ?? [], true)) {
                throw ValidationException::withMessages([($encerramento !== null ? 'motivo_encerramento' : 'nova_situacao_juridica_id') => 'Esta transição já não é permitida para a situação actual do processo.']);
            }
            if ($mesmaSituacao && $encerramento === null) {
                throw ValidationException::withMessages(['nova_situacao_juridica_id' => 'Esta situação já está registada no processo.']);
            }
            $dataAlteracao = Carbon::parse($dados['data_alteracao']);
            $ultimaAlteracao = $processo->historicoSituacoes()->max('data_alteracao');
            if ($dataAlteracao->gt(now()) || ($ultimaAlteracao && $dataAlteracao->toDateString() < Carbon::parse($ultimaAlteracao)->toDateString())) {
                throw ValidationException::withMessages([($encerramento !== null ? 'data_fim' : 'data_alteracao') => 'A data não pode ser futura nem anterior à última alteração jurídica registada.']);
            }
            if ($prisaoPreventiva && ! $prisaoPreventiva->encerrada && $encerramento === null &&
                ($novaSituacao->nome === 'Libertado' || ($novaSituacao->nome === 'Condenado' && ! empty($dados['sentenca_definitiva'])))) {
                $encerramento = [
                    'data_fim' => $dataAlteracao->toDateString(),
                    'motivo_encerramento' => $novaSituacao->nome === 'Condenado' ? 'condenacao_definitiva' : 'libertacao',
                    'referencia_encerramento' => $dados['referencia_encerramento'] ?? null,
                    'observacoes_encerramento' => $dados['observacoes'] ?? null,
                ];
            }
            if ($encerramento !== null) {
                if (! $prisaoPreventiva) {
                    throw ValidationException::withMessages(['tipo_acontecimento' => 'Não existe acompanhamento para encerrar neste processo.']);
                }
                $this->encerramentoService->validar($prisaoPreventiva, $encerramento);
            }
            $celaAnterior = $recluso->cela;
            $processo->update(['situacao_juridica_id' => $novaSituacao->id]);
            $situacoesDosProcessos = $recluso->processosJudiciais()->with('situacaoJuridica')->orderBy('id')->lockForUpdate()->get()->pluck('situacaoJuridica.nome');
            $situacaoGlobalNome = $situacoesDosProcessos->contains('Condenado') ? 'Condenado' :
                ($situacoesDosProcessos->contains('Preventivo') ? 'Preventivo' : 'Libertado');
            $situacaoGlobal = SituacaoJuridica::where('nome', $situacaoGlobalNome)->firstOrFail();
            $recluso->situacao_juridica_id = $situacaoGlobal->id;
            if ($situacaoGlobalNome === 'Libertado') {
                $recluso->cela_id = null;
            } else {
                $celaId = $dados['cela_id'] ?? $recluso->cela_id;
                $novaCela = $celaId ? Cela::whereKey($celaId)->lockForUpdate()->first() : null;
                if (! $novaCela) {
                    throw ValidationException::withMessages(['cela_id' => 'Seleccione uma cela compatível com a situação resultante do recluso.']);
                }
                $resultado = $this->alocacao->podeAlocar($novaCela, $recluso->sexo, $situacaoGlobalNome, $recluso->id);
                if (! $resultado['compativel']) {
                    throw ValidationException::withMessages(['cela_id' => $resultado['motivo']]);
                }
                $recluso->cela_id = $novaCela->id;
            }
            $recluso->save();
            $recluso->load('cela.bloco');
            $descricao = 'Situação do processo '.$processo->numero_processo.': '.$novaSituacao->nome.'.';
            if ($novaSituacao->nome === 'Libertado' && $situacaoGlobalNome !== 'Libertado') {
                $descricao .= ' Recluso mantém-se '.$situacaoGlobalNome.' devido a outro processo.';
            }
            if (! $mesmaSituacao) {
                HistoricoSituacaoJuridica::create([
                    'recluso_id' => $recluso->id, 'processo_id' => $processo->id,
                    'situacao_anterior_id' => $situacaoAnteriorId, 'situacao_nova_id' => $novaSituacao->id,
                    'data_alteracao' => $dados['data_alteracao'], 'observacoes' => $dados['observacoes'] ?? null,
                ]);
                Auditoria::registar('Alterar Situação Jurídica', 'processos_judiciais', $processo->id, $descricao);
            }
            Movimentacao::create([
                'recluso_id' => $recluso->id, 'user_id' => $utilizador->id,
                'tipo' => $encerramento !== null ? 'Término da Prisão Preventiva' : ($situacaoGlobalNome === 'Libertado' ? 'Libertação' : 'Alteração Jurídica'),
                'descricao' => Str::limit($encerramento !== null ? 'Encerramento do acompanhamento. '.$descricao : $descricao, 255, ''),
                'origem' => $celaAnterior ? $celaAnterior->bloco->nome.'-'.$celaAnterior->numero : null,
                'destino' => $recluso->cela ? $recluso->cela->bloco->nome.'-'.$recluso->cela->numero : null,
                'data_movimentacao' => $dados['data_alteracao'], 'observacoes' => $dados['observacoes'] ?? null,
            ]);
            if ($recluso->cela && (! $celaAnterior || $celaAnterior->id !== $recluso->cela_id)) {
                Movimentacao::create([
                    'recluso_id' => $recluso->id, 'user_id' => $utilizador->id, 'tipo' => 'Transferência',
                    'descricao' => 'Transferência de cela por alteração da situação jurídica.',
                    'origem' => $celaAnterior ? $celaAnterior->bloco->nome.'-'.$celaAnterior->numero : null,
                    'destino' => $recluso->cela->bloco->nome.'-'.$recluso->cela->numero,
                    'data_movimentacao' => $dados['data_alteracao'],
                ]);
            }
            if ($encerramento !== null) {
                $prisaoPreventiva->setRelation('processo', $processo);
                $this->encerramentoService->registar($prisaoPreventiva, $encerramento, $utilizador);
            }
        }, 3);
    }
}
