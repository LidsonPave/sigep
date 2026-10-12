<?php

namespace App\Http\Controllers\Processos;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlterarSituacaoJuridicaRequest;
use App\Http\Requests\ProcessoJudicialRequest;
use App\Models\Cela;
use App\Models\Crime;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Services\PrisaoPreventivaCalculoService;
use App\Services\ProcessoSituacaoService;
use App\Support\Auditoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcessoJudicialController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoServicePP) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', ProcessoJudicial::class);

        $query = ProcessoJudicial::with(['recluso', 'crime', 'situacaoJuridica', 'prisaoPreventiva']);

        if ($busca = $request->input('q')) {
            $query->where(function ($q) use ($busca) {
                $q->where('numero_processo', 'like', "%{$busca}%")
                    ->orWhereHas('recluso', fn ($r) => $r->where('nome_completo', 'like', "%{$busca}%"));
            });
        }

        if ($situacaoId = $request->input('situacao_juridica_id')) {
            $query->where('situacao_juridica_id', $situacaoId);
        }

        $processos = $query->orderByDesc('data_abertura')->paginate(15)->withQueryString();

        $processos->getCollection()->transform(function (ProcessoJudicial $processo) {
            if ($processo->prisaoPreventiva) {
                $processo->calculoPP = $this->calculoServicePP->calcular($processo->prisaoPreventiva);
            }

            return $processo;
        });

        $situacoes = SituacaoJuridica::orderBy('nome')->get();

        // Reclusos/crimes tambem sao precisos aqui, ja que o formulario de "Novo Processo"
        // agora vive num modal dentro desta propria pagina, em vez de uma pagina separada.
        $reclusos = Recluso::with('situacaoJuridica')->orderBy('nome_completo')->get();
        $crimes = Crime::orderBy('nome')->get();

        return view('processos.index', compact('processos', 'situacoes', 'reclusos', 'crimes'));
    }

    public function create(): View
    {
        $this->authorize('create', ProcessoJudicial::class);

        $reclusos = Recluso::with('situacaoJuridica')->orderBy('nome_completo')->get();
        $crimes = Crime::orderBy('nome')->get();

        return view('processos.create', compact('reclusos', 'crimes'));
    }

    public function store(ProcessoJudicialRequest $request): RedirectResponse
    {
        $this->authorize('create', ProcessoJudicial::class);

        $dados = $request->safe()->merge([
            'crime_id' => $request->input('crime_id'),
            'crime_outro' => $request->input('crime_outro'),
        ])->all();

        $recluso = Recluso::findOrFail($dados['recluso_id']);

        // A situacao juridica do processo comeca igual a situacao atual do recluso.
        // So muda atraves da acao dedicada "Alterar Situacao Juridica" (Regra 3).
        $dados['situacao_juridica_id'] = $recluso->situacao_juridica_id;

        $processo = ProcessoJudicial::create($dados);

        Auditoria::registar('Criar Processo', 'processos_judiciais', $processo->id, "Registou o processo {$processo->numero_processo}.");

        return redirect()->route('processos.show', $processo)->with('success', 'Processo judicial registado com sucesso.');
    }

    public function show(ProcessoJudicial $processo): View
    {
        $this->authorize('view', $processo);

        $processo->load(['recluso', 'crime', 'situacaoJuridica', 'historicoSituacoes.situacaoAnterior', 'historicoSituacoes.situacaoNova', 'prisaoPreventiva']);

        $situacaoAtual = $processo->situacaoJuridica?->nome;
        $transicoesPermitidas = ProcessoJudicial::transicoesPermitidas()[$situacaoAtual] ?? [];
        $situacoes = SituacaoJuridica::whereIn('nome', $transicoesPermitidas)->orderBy('nome')->get();

        // Celas compativeis com o sexo do recluso, em bloco Condenado (mesma
        // regra do CompatibilidadeAlocacaoService, aqui so para popular o dropdown).
        $celasDisponiveis = Cela::whereHas('bloco', fn ($q) => $q->where('sexo', $processo->recluso->sexo))
            ->with('bloco')
            ->orderBy('numero')
            ->get();

        $calculoPrisaoPreventiva = $processo->prisaoPreventiva
            ? $this->calculoServicePP->calcular($processo->prisaoPreventiva)
            : null;

        return view('processos.show', compact('processo', 'situacoes', 'celasDisponiveis', 'transicoesPermitidas', 'calculoPrisaoPreventiva'));
    }

    public function alterarSituacao(AlterarSituacaoJuridicaRequest $request, ProcessoJudicial $processo): RedirectResponse
    {
        $this->authorize('alterarSituacao', $processo);

        $dados = $request->validated();
        $novaSituacao = SituacaoJuridica::findOrFail($dados['nova_situacao_juridica_id']);
        app(ProcessoSituacaoService::class)->alterar($processo, $novaSituacao, $dados, $request->user());

        return redirect()->route('processos.show', $processo)
            ->with('success', "Situação jurídica alterada para {$novaSituacao->nome} com sucesso.");
    }

    public function edit(ProcessoJudicial $processo): View
    {
        $this->authorize('update', $processo);

        $crimes = Crime::orderBy('nome')->get();

        return view('processos.edit', compact('processo', 'crimes'));
    }

    /**
     * Devolve so o fragmento do formulario de edicao, para o modal na listagem injetar via JS.
     * Nao altera nenhuma regra de negocio: mesma autorizacao, mesmos dados do metodo edit() normal.
     */
    public function editarModal(ProcessoJudicial $processo): View
    {
        $this->authorize('update', $processo);

        $crimes = Crime::orderBy('nome')->get();

        return view('processos.partials.form-edicao-fragmento', compact('processo', 'crimes'));
    }

    public function update(ProcessoJudicialRequest $request, ProcessoJudicial $processo): RedirectResponse
    {
        $this->authorize('update', $processo);

        $dados = $request->safe()->merge([
            'crime_id' => $request->input('crime_id'),
            'crime_outro' => $request->input('crime_outro'),
        ])->all();

        $processo->update($dados);

        Auditoria::registar('Editar Processo', 'processos_judiciais', $processo->id, "Atualizou o processo {$processo->numero_processo}.");

        return redirect()->route('processos.show', $processo)->with('success', 'Processo atualizado com sucesso.');
    }

    public function destroy(ProcessoJudicial $processo): RedirectResponse
    {
        $this->authorize('delete', $processo);

        $numeroProcesso = $processo->numero_processo;
        $processo->delete();

        Auditoria::registar('Eliminar Processo', 'processos_judiciais', $processo->id, "Eliminou o processo {$numeroProcesso}.");

        return redirect()->route('processos.index')->with('success', 'Processo eliminado com sucesso.');
    }
}
