<?php

namespace App\Http\Controllers\Processos;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessoJudicialRequest;
use App\Models\Crime;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcessoJudicialController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ProcessoJudicial::class);

        $query = ProcessoJudicial::with(['recluso', 'crime', 'situacaoJuridica']);

        if ($busca = $request->input('q')) {
            $query->where(function ($q) use ($busca) {
                $q->where('numero_processo', 'like', "%{$busca}%")
                  ->orWhereHas('recluso', fn ($r) => $r->where('nome_completo', 'like', "%{$busca}%"));
            });
        }

        $processos = $query->orderByDesc('data_abertura')->paginate(15)->withQueryString();

        return view('processos.index', compact('processos'));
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

        return redirect()->route('processos.show', $processo)->with('success', 'Processo judicial registado com sucesso.');
    }

    public function show(ProcessoJudicial $processo): View
    {
        $this->authorize('view', $processo);

        $processo->load(['recluso', 'crime', 'situacaoJuridica', 'historicoSituacoes.situacaoAnterior', 'historicoSituacoes.situacaoNova']);

        return view('processos.show', compact('processo'));
    }

    public function edit(ProcessoJudicial $processo): View
    {
        $this->authorize('update', $processo);

        $crimes = Crime::orderBy('nome')->get();

        return view('processos.edit', compact('processo', 'crimes'));
    }

    public function update(ProcessoJudicialRequest $request, ProcessoJudicial $processo): RedirectResponse
    {
        $this->authorize('update', $processo);

        $dados = $request->safe()->merge([
            'crime_id' => $request->input('crime_id'),
            'crime_outro' => $request->input('crime_outro'),
        ])->all();

        $processo->update($dados);

        return redirect()->route('processos.show', $processo)->with('success', 'Processo atualizado com sucesso.');
    }

    public function destroy(ProcessoJudicial $processo): RedirectResponse
    {
        $this->authorize('delete', $processo);

        $processo->delete();

        return redirect()->route('processos.index')->with('success', 'Processo eliminado com sucesso.');
    }
}
