<?php

namespace App\Http\Controllers\Movimentacoes;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovimentacaoRequest;
use App\Models\Movimentacao;
use App\Models\Recluso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MovimentacaoController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Movimentacao::class);

        $query = Movimentacao::with(['recluso', 'user']);

        if ($busca = $request->input('q')) {
            $query->whereHas('recluso', fn ($r) => $r->where('nome_completo', 'like', "%{$busca}%"));
        }

        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }

        $movimentacoes = $query->orderByDesc('data_movimentacao')->paginate(15)->withQueryString();

        // So para o dropdown do modal de "Nova Movimentacao", que agora vive nesta pagina.
        $reclusos = Recluso::orderBy('nome_completo')->get();

        return view('movimentacoes.index', compact('movimentacoes', 'reclusos'));
    }

    public function create(): View
    {
        $this->authorize('create', Movimentacao::class);

        $reclusos = Recluso::orderBy('nome_completo')->get();

        return view('movimentacoes.create', compact('reclusos'));
    }

    public function store(MovimentacaoRequest $request): RedirectResponse
    {
        $this->authorize('create', Movimentacao::class);

        $dados = $request->validated();
        $dados['user_id'] = Auth::id();

        $movimentacao = Movimentacao::create($dados);

        $movimentacao->load('recluso');
        \App\Support\Auditoria::registar('Registar Movimentação', 'movimentacoes', $movimentacao->id, "Registou uma movimentação ({$movimentacao->tipo}) para {$movimentacao->recluso->nome_completo}.");

        return redirect()->route('movimentacoes.index')->with('success', 'Movimentação registada com sucesso.');
    }

    public function show(Movimentacao $movimentacao): View
    {
        $this->authorize('view', $movimentacao);

        $movimentacao->load(['recluso', 'user']);

        return view('movimentacoes.show', compact('movimentacao'));
    }

    public function edit(Movimentacao $movimentacao): View
    {
        $this->authorize('update', $movimentacao);

        return view('movimentacoes.edit', compact('movimentacao'));
    }

    /**
     * Devolve so o fragmento do formulario de edicao, para o modal na listagem injetar via JS.
     */
    public function editarModal(Movimentacao $movimentacao): View
    {
        $this->authorize('update', $movimentacao);

        return view('movimentacoes._fragmento_edicao', compact('movimentacao'));
    }

    public function update(MovimentacaoRequest $request, Movimentacao $movimentacao): RedirectResponse
    {
        $this->authorize('update', $movimentacao);

        $movimentacao->update($request->validated());

        $movimentacao->load('recluso');
        \App\Support\Auditoria::registar('Editar Movimentação', 'movimentacoes', $movimentacao->id, "Atualizou a movimentação ({$movimentacao->tipo}) de {$movimentacao->recluso->nome_completo}.");

        return redirect()->route('movimentacoes.index')->with('success', 'Movimentação atualizada com sucesso.');
    }
}
