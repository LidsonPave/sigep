<?php

namespace App\Http\Controllers\PrisaoPreventiva;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrisaoPreventivaRequest;
use App\Http\Requests\RegistarAcontecimentoRequest;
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

    /**
     * Inicio do acompanhamento: so pede o essencial (data real de inicio + categoria especial).
     * Todos os acontecimentos posteriores entram via registarAcontecimento().
     */
    public function create(Request $request): View
    {
        $this->authorize('create', PrisaoPreventiva::class);

        $processo = ProcessoJudicial::with('recluso', 'situacaoJuridica')->findOrFail($request->query('processo_id'));

        return view('prisao-preventiva.create', compact('processo'));
    }

    public function store(PrisaoPreventivaRequest $request): RedirectResponse
    {
        $this->authorize('create', PrisaoPreventiva::class);

        $pp = PrisaoPreventiva::create($request->validated());

        return redirect()->route('prisao-preventiva.show', $pp)->with('success', 'Acompanhamento iniciado com sucesso.');
    }

    public function show(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('view', $prisaoPreventiva);

        $prisaoPreventiva->load(['processo.recluso', 'processo.crime']);
        $calculo = $this->calculoService->calcular($prisaoPreventiva);

        return view('prisao-preventiva.show', compact('prisaoPreventiva', 'calculo'));
    }

    /**
     * Edicao leve: so corrige Data de Inicio / Categoria Especial (dados definidos no arranque).
     * Os restantes acontecimentos corrigem-se voltando a registar o mesmo acontecimento.
     */
    public function edit(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('update', $prisaoPreventiva);

        $prisaoPreventiva->load(['processo.recluso']);

        return view('prisao-preventiva.edit', compact('prisaoPreventiva'));
    }

    public function update(PrisaoPreventivaRequest $request, PrisaoPreventiva $prisaoPreventiva): RedirectResponse
    {
        $this->authorize('update', $prisaoPreventiva);

        $prisaoPreventiva->update($request->validated());

        return redirect()->route('prisao-preventiva.show', $prisaoPreventiva)->with('success', 'Dados iniciais atualizados com sucesso.');
    }

    /**
     * Peca central da nova abordagem: o utilizador diz APENAS o que aconteceu, o sistema
     * grava so os campos relevantes a esse acontecimento e recalcula fase/prazo sozinho.
     */
    public function registarAcontecimento(RegistarAcontecimentoRequest $request, PrisaoPreventiva $prisaoPreventiva): RedirectResponse
    {
        $this->authorize('update', $prisaoPreventiva);

        $dados = $request->validated();
        $tipo = $dados['tipo_acontecimento'];
        unset($dados['tipo_acontecimento']);

        if ($tipo === 'notificacao_acusacao') {
            $dados['ha_audiencia_preliminar'] = $request->boolean('ha_audiencia_preliminar', true);
        }
        if ($tipo === 'excepcional_complexidade') {
            $dados['excepcional_complexidade'] = true;
        }
        if ($tipo === 'condenacao_1a_instancia') {
            $dados['em_recurso'] = $request->boolean('em_recurso', true);
        }

        $prisaoPreventiva->update($dados);

        return redirect()->route('prisao-preventiva.show', $prisaoPreventiva)->with('success', 'Acontecimento registado com sucesso.');
    }
}
