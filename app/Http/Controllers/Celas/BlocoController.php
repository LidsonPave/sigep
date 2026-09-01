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

        return view('celas.index', compact('blocos'));
    }

    public function create(): View
    {
        $this->authorize('create', Bloco::class);

        return view('celas.blocos.create');
    }

    public function store(BlocoRequest $request): RedirectResponse
    {
        $this->authorize('create', Bloco::class);

        Bloco::create($request->validated());

        return redirect()->route('celas.index')->with('success', 'Bloco criado com sucesso.');
    }

    public function edit(Bloco $bloco): View
    {
        $this->authorize('update', $bloco);

        return view('celas.blocos.edit', compact('bloco'));
    }

    public function update(BlocoRequest $request, Bloco $bloco): RedirectResponse
    {
        $this->authorize('update', $bloco);

        $bloco->update($request->validated());

        return redirect()->route('celas.index')->with('success', 'Bloco atualizado com sucesso.');
    }

    public function destroy(Bloco $bloco): RedirectResponse
    {
        $this->authorize('delete', $bloco);

        if ($bloco->celas()->exists()) {
            return back()->with('error', 'Não é possível eliminar um bloco que ainda tem celas associadas.');
        }

        $bloco->delete();

        return redirect()->route('celas.index')->with('success', 'Bloco eliminado com sucesso.');
    }
}
