<?php

namespace App\Http\Controllers\Celas;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlocoRequest;
use App\Models\Bloco;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlocoController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Bloco::class);

        $blocos = Bloco::withCount('celas')
            ->with(['celas' => fn ($q) => $q->withCount('reclusos')])
            ->orderBy('nome')
            ->get();

        // So para o dropdown do modal de "Nova Cela", que agora vive nesta pagina.
        $blocosParaCriacaoCela = Bloco::orderBy('nome')->get();

        return view('celas.index', compact('blocos', 'blocosParaCriacaoCela'));
    }

    public function create(): View
    {
        $this->authorize('create', Bloco::class);

        return view('celas.blocos.create');
    }

    public function store(BlocoRequest $request): RedirectResponse
    {
        $this->authorize('create', Bloco::class);

        $bloco = Bloco::create($request->validated());

        \App\Support\Auditoria::registar('Criar Bloco', 'blocos', $bloco->id, "Criou o bloco {$bloco->nome}.");

        return redirect()->route('celas.index')->with('success', 'Bloco criado com sucesso.');
    }

    public function edit(Bloco $bloco): View
    {
        $this->authorize('update', $bloco);

        return view('celas.blocos.edit', compact('bloco'));
    }

    /**
     * Devolve so o fragmento do formulario de edicao, para o modal na listagem injetar via JS.
     */
    public function editarModal(Bloco $bloco): View
    {
        $this->authorize('update', $bloco);

        return view('celas.blocos._fragmento_edicao', compact('bloco'));
    }

    public function update(BlocoRequest $request, Bloco $bloco): RedirectResponse
    {
        $this->authorize('update', $bloco);

        $bloco->update($request->validated());

        \App\Support\Auditoria::registar('Editar Bloco', 'blocos', $bloco->id, "Atualizou o bloco {$bloco->nome}.");

        return redirect()->route('celas.index')->with('success', 'Bloco atualizado com sucesso.');
    }

    public function destroy(Bloco $bloco): RedirectResponse
    {
        $this->authorize('delete', $bloco);

        if ($bloco->celas()->exists()) {
            return back()->with('error', 'Não é possível eliminar um bloco que ainda tem celas associadas.');
        }

        $nomeBloco = $bloco->nome;
        $bloco->delete();

        \App\Support\Auditoria::registar('Eliminar Bloco', 'blocos', $bloco->id, "Eliminou o bloco {$nomeBloco}.");

        return redirect()->route('celas.index')->with('success', 'Bloco eliminado com sucesso.');
    }
}
