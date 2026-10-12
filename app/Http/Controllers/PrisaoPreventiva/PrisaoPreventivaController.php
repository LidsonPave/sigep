<?php

namespace App\Http\Controllers\PrisaoPreventiva;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrisaoPreventivaRequest;
use App\Http\Requests\RegistarAcontecimentoRequest;
use App\Models\Cela;
use App\Models\PrisaoPreventiva;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Services\PrisaoPreventivaCalculoService;
use App\Services\PrisaoPreventivaEncerramentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PrisaoPreventivaController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', PrisaoPreventiva::class);

        $query = PrisaoPreventiva::with(['processo.recluso', 'processo.crime']);
        $acompanhamento = $request->input('acompanhamento', $request->input('estado') === 'encerrado' ? 'encerrados' : 'ativos');
        if ($acompanhamento === 'encerrados') {
            $query->whereNotNull('data_fim');
        } elseif ($acompanhamento !== 'todos') {
            $query->whereNull('data_fim');
        }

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

        $pp = DB::transaction(function () use ($request) {
            $dados = $request->validated();
            $processoInicial = ProcessoJudicial::findOrFail($dados['processo_id']);
            Recluso::whereKey($processoInicial->recluso_id)->lockForUpdate()->firstOrFail();
            $processo = ProcessoJudicial::whereKey($processoInicial->id)->lockForUpdate()->firstOrFail();
            if ($processo->situacaoJuridica?->nome !== 'Preventivo' || $processo->prisaoPreventiva()->exists()) {
                throw ValidationException::withMessages(['processo_id' => 'Só pode iniciar um acompanhamento num processo preventivo que ainda não tenha acompanhamento.']);
            }

            return PrisaoPreventiva::create($dados);
        });

        return redirect()->route('prisao-preventiva.show', $pp)->with('success', 'Acompanhamento iniciado com sucesso.');
    }

    public function show(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('view', $prisaoPreventiva);

        $prisaoPreventiva->load(['processo.recluso', 'processo.crime', 'encerradoPor']);
        $celasDisponiveis = Cela::whereHas('bloco', fn ($q) => $q->where('sexo', $prisaoPreventiva->processo->recluso->sexo))->with('bloco')->orderBy('numero')->get();
        $calculo = $this->calculoService->calcular($prisaoPreventiva);

        return view('prisao-preventiva.show', compact('prisaoPreventiva', 'calculo', 'celasDisponiveis'));
    }

    /**
     * Edicao leve: so corrige Data de Inicio / Categoria Especial (dados definidos no arranque).
     * Os restantes acontecimentos corrigem-se voltando a registar o mesmo acontecimento.
     */
    public function edit(PrisaoPreventiva $prisaoPreventiva): View
    {
        $this->authorize('update', $prisaoPreventiva);

        abort_if($prisaoPreventiva->encerrada, 409, 'Este acompanhamento já está encerrado.');
        $prisaoPreventiva->load(['processo.recluso']);

        return view('prisao-preventiva.edit', compact('prisaoPreventiva'));
    }

    public function update(PrisaoPreventivaRequest $request, PrisaoPreventiva $prisaoPreventiva): RedirectResponse
    {
        $this->authorize('update', $prisaoPreventiva);

        DB::transaction(function () use ($request, $prisaoPreventiva) {
            $pp = PrisaoPreventiva::whereKey($prisaoPreventiva->id)->lockForUpdate()->firstOrFail();
            if ($pp->encerrada) {
                throw ValidationException::withMessages(['data_inicio' => 'Este acompanhamento já está encerrado.']);
            }
            $pp->update($request->validated());
        });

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
        if ($tipo === 'encerramento') {
            app(PrisaoPreventivaEncerramentoService::class)->encerrar($prisaoPreventiva, $dados, $request->user());

            return redirect()->route('prisao-preventiva.show', $prisaoPreventiva)->with('success', 'Acompanhamento encerrado. A situação jurídica e os alertas foram actualizados.');
        }
        if ($tipo === 'notificacao_acusacao') {
            $dados['ha_audiencia_preliminar'] = $request->boolean('ha_audiencia_preliminar');
        }
        if ($tipo === 'excepcional_complexidade') {
            $dados['excepcional_complexidade'] = true;
        }
        if ($tipo === 'condenacao_1a_instancia') {
            $dados['em_recurso'] = $request->boolean('em_recurso');
        }
        DB::transaction(function () use ($prisaoPreventiva, $dados) {
            $pp = PrisaoPreventiva::whereKey($prisaoPreventiva->id)->lockForUpdate()->firstOrFail();
            if ($pp->encerrada) {
                throw ValidationException::withMessages(['tipo_acontecimento' => 'Este acompanhamento já está encerrado.']);
            }
            $pp->update($dados);
        });

        return redirect()->route('prisao-preventiva.show', $prisaoPreventiva)->with('success', 'Acontecimento registado com sucesso.');
    }
}
