<?php

namespace App\Http\Controllers\Reclusos;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReclusoRequest;
use App\Models\Bloco;
use App\Models\Movimentacao;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Services\PrisaoPreventivaCalculoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReclusoController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoServicePP)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Recluso::class);

        $query = Recluso::with(['situacaoJuridica', 'cela.bloco']);

        if ($busca = $request->input('q')) {
            $query->where(function ($q) use ($busca) {
                $q->where('nome_completo', 'like', "%{$busca}%")
                  ->orWhere('bi', 'like', "%{$busca}%");
            });
        }

        if ($situacaoId = $request->input('situacao_juridica_id')) {
            $query->where('situacao_juridica_id', $situacaoId);
        }

        $reclusos = $query->orderBy('nome_completo')->paginate(15)->withQueryString();
        $situacoes = SituacaoJuridica::orderBy('nome')->get();

        // Dados extra so para o modal de "Novo Recluso", que agora vive nesta pagina
        // em vez de uma rota separada (mesma logica que estava em create()).
        $situacoesCriacao = SituacaoJuridica::where('nome', '!=', 'Libertado')->orderBy('nome')->get();
        $blocosCriacao = Bloco::whereNotNull('tipo_ocupacao')
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();
        $semCapacidadeCompativel = $blocosCriacao->isEmpty()
            || $blocosCriacao->every(fn ($b) => $b->celas->isEmpty());

        return view('reclusos.index', compact(
            'reclusos', 'situacoes', 'situacoesCriacao', 'blocosCriacao', 'semCapacidadeCompativel'
        ));
    }

    public function create(): View
    {
        $this->authorize('create', Recluso::class);

        // Um novo recluso nunca entra como "Libertado" (Decisao B, refinada):
        // so Preventivo/Condenado sao situacoes validas no cadastro inicial.
        $situacoes = SituacaoJuridica::where('nome', '!=', 'Libertado')->orderBy('nome')->get();

        // Decisao D: so blocos ja classificados (Preventivo/Condenado) entram nas opcoes.
        // O JS do formulario filtra dinamicamente conforme a situacao escolhida.
        $blocos = Bloco::whereNotNull('tipo_ocupacao')
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();

        $semCapacidadeCompativel = $blocos->isEmpty()
            || $blocos->every(fn ($b) => $b->celas->isEmpty());

        return view('reclusos.create', compact('situacoes', 'blocos', 'semCapacidadeCompativel'));
    }

    public function store(ReclusoRequest $request): RedirectResponse
    {
        $this->authorize('create', Recluso::class);

        $dados = $request->validated();

        if ($request->hasFile('fotografia')) {
            $dados['fotografia'] = $request->file('fotografia')->store('reclusos', 'public');
        }

        $recluso = DB::transaction(function () use ($dados) {
            $recluso = Recluso::create($dados);

            Movimentacao::create([
                'recluso_id' => $recluso->id,
                'user_id' => Auth::id(),
                'tipo' => 'Entrada',
                'descricao' => 'Entrada no sistema (cadastro inicial)',
                'destino' => $recluso->cela_id ? $recluso->cela?->numero : null,
                'data_movimentacao' => now(),
            ]);

            return $recluso;
        });

        \App\Support\Auditoria::registar('Criar Recluso', 'reclusos', $recluso->id, "Registou o recluso {$recluso->nome_completo} (BI {$recluso->bi}).");

        return redirect()->route('reclusos.show', $recluso)
            ->with('success', 'Recluso cadastrado com sucesso.');
    }

    public function show(Recluso $recluso): View
    {
        $this->authorize('view', $recluso);

        $recluso->load([
            'situacaoJuridica',
            'cela.bloco',
            'processosJudiciais.crime',
            'processosJudiciais.situacaoJuridica',
            'processosJudiciais.prisaoPreventiva',
            'historicoSituacoes.situacaoAnterior',
            'historicoSituacoes.situacaoNova',
            'movimentacoes' => fn ($q) => $q->orderByDesc('data_movimentacao'),
            'visitas.visitante',
        ]);

        // Anexa o calculo de fase/estado da Prisao Preventiva a cada processo que a tiver,
        // para a ficha do recluso poder mostrar/ligar diretamente ao acompanhamento.
        $recluso->processosJudiciais->each(function ($processo) {
            if ($processo->prisaoPreventiva) {
                $processo->calculoPP = $this->calculoServicePP->calcular($processo->prisaoPreventiva);
            }
        });

        return view('reclusos.show', compact('recluso'));
    }

    public function edit(Recluso $recluso): View
    {
        $this->authorize('update', $recluso);

        // Decisao D: em edicao, a situacao juridica nao muda aqui (Decisao B), por isso
        // so mostramos blocos compativeis com a situacao atual do recluso.
        $situacaoAtual = $recluso->situacaoJuridica?->nome;

        $blocos = Bloco::when($situacaoAtual && $situacaoAtual !== 'Libertado', function ($q) use ($situacaoAtual) {
                $q->where('tipo_ocupacao', $situacaoAtual);
            })
            ->when(!$situacaoAtual || $situacaoAtual === 'Libertado', function ($q) {
                $q->whereRaw('1 = 0'); // Libertado nao deve ter opcoes de cela.
            })
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();

        return view('reclusos.edit', compact('recluso', 'blocos'));
    }

    /**
     * Devolve so o fragmento do formulario de edicao, para o modal na listagem injetar via JS.
     * Mesma autorizacao e mesmos dados do metodo edit() normal, nada de novo aqui.
     */
    public function editarModal(Recluso $recluso): View
    {
        $this->authorize('update', $recluso);

        $situacaoAtual = $recluso->situacaoJuridica?->nome;

        $blocos = Bloco::when($situacaoAtual && $situacaoAtual !== 'Libertado', function ($q) use ($situacaoAtual) {
                $q->where('tipo_ocupacao', $situacaoAtual);
            })
            ->when(!$situacaoAtual || $situacaoAtual === 'Libertado', function ($q) {
                $q->whereRaw('1 = 0');
            })
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();

        return view('reclusos.partials.form-edicao-fragmento', compact('recluso', 'blocos'));
    }

    public function update(ReclusoRequest $request, Recluso $recluso): RedirectResponse
    {
        $this->authorize('update', $recluso);

        $dados = $request->validated();
        unset($dados['situacao_juridica_id']); // Decisao B: situacao so muda via processo judicial.

        $celaAnteriorId = $recluso->cela_id;

        if ($request->hasFile('fotografia')) {
            if ($recluso->fotografia) {
                Storage::disk('public')->delete($recluso->fotografia);
            }
            $dados['fotografia'] = $request->file('fotografia')->store('reclusos', 'public');
        }

        DB::transaction(function () use ($recluso, $dados, $celaAnteriorId) {
            $recluso->update($dados);

            if (($dados['cela_id'] ?? null) !== $celaAnteriorId) {
                Movimentacao::create([
                    'recluso_id' => $recluso->id,
                    'user_id' => Auth::id(),
                    'tipo' => 'Transferência',
                    'descricao' => 'Transferência de cela',
                    'origem' => optional($recluso->cela()->withoutGlobalScopes()->find($celaAnteriorId))->numero,
                    'destino' => $recluso->cela?->numero,
                    'data_movimentacao' => now(),
                ]);
            }
        });

        \App\Support\Auditoria::registar('Editar Recluso', 'reclusos', $recluso->id, "Atualizou os dados do recluso {$recluso->nome_completo}.");

        return redirect()->route('reclusos.show', $recluso)
            ->with('success', 'Dados do recluso atualizados com sucesso.');
    }

    public function destroy(Recluso $recluso): RedirectResponse
    {
        $this->authorize('delete', $recluso);

        $nomeRecluso = $recluso->nome_completo;
        $recluso->delete();

        \App\Support\Auditoria::registar('Eliminar Recluso', 'reclusos', $recluso->id, "Eliminou o recluso {$nomeRecluso}.");

        return redirect()->route('reclusos.index')
            ->with('success', 'Recluso eliminado (eliminação lógica) com sucesso.');
    }
}
