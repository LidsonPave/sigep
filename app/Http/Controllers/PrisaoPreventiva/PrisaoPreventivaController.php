<?php

namespace App\Http\Controllers\PrisaoPreventiva;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrisaoPreventivaRequest;
use App\Models\ProcessoJudicial;
use App\Models\PrisaoPreventiva;
use App\Services\PrisaoPreventivaCalculoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrisaoPreventivaController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoService)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', PrisaoPreventiva::class);

        $query = PrisaoPreventiva::with(['processo.recluso', 'processo.crime']);

        if ($busca = $request->input('q')) {
            $query->whereHas('processo.recluso', fn ($r) => $r->where('nome_completo', 'like', "%{$busca}%"));
        }

        $registos = $query->get()->map(function (PrisaoPreventiva $pp) {
            $pp->calculo = $this->calculoService->calcular($pp);
            return $pp;
        });

        if ($estadoFiltro = $request->input('estado')) {
            $registos = $registos->filter(fn ($pp) => $pp->calculo['estado'] === $estadoFiltro);
        }

        $ordem = ['vencido' => 0, 'proximo' => 1, 'dentro_prazo' => 2, 'sem_prazo' => 3];
        $registos = $registos->sortBy(fn ($pp) => $ordem[$pp->calculo['estado']] ?? 4)->values();

        return view('prisao-preventiva.index', compact('registos'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', PrisaoPreventiva::class);

        $processo = ProcessoJudicial::with('recluso', 'situacaoJuridica')->findOrFail($request->query('processo_id'));

        return view('prisao-preventiva.create', compact('processo'));
    }

    public function store(PrisaoPreventivaRequest $request): RedirectResponse
    {
        $this->authorize('create', PrisaoPreventiva::class);

        $dados = $request->validated();
        $dados['ha_audiencia_preliminar'] = $request->boolean('ha_audiencia_preliminar', true);
        $dados['excepcional_complexidade'] = $request->boolean('excepcional_complexidade');
        $dados['em_recurso'] = $request->boolean('em_recurso');

        $pp = PrisaoPreventiva::create($dados);

        return redirect()->route('prisao-preventiva.show', $pp)->with('success', 'Acompanhamento de prisão preventiva iniciado com sucesso.');
    }

    public function show(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('view', $prisaoPreventiva);

        $prisaoPreventiva->load(['processo.recluso', 'processo.crime']);
        $calculo = $this->calculoService->calcular($prisaoPreventiva);

        return view('prisao-preventiva.show', compact('prisaoPreventiva', 'calculo'));
    }

    public function edit(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('update', $prisaoPreventiva);

        $prisaoPreventiva->load(['processo.recluso']);

        return view('prisao-preventiva.edit', compact('prisaoPreventiva'));
    }

    public function update(PrisaoPreventivaRequest $request, PrisaoPreventiva $prisaoPreventiva): RedirectResponse
    {
        $this->authorize('update', $prisaoPreventiva);

        $dados = $request->validated();
        $dados['ha_audiencia_preliminar'] = $request->boolean('ha_audiencia_preliminar', true);
        $dados['excepcional_complexidade'] = $request->boolean('excepcional_complexidade');
        $dados['em_recurso'] = $request->boolean('em_recurso');

        $prisaoPreventiva->update($dados);

        return redirect()->route('prisao-preventiva.show', $prisaoPreventiva)->with('success', 'Acompanhamento atualizado com sucesso.');
    }
}
