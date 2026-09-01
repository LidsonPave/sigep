<?php

namespace App\Http\Controllers\Celas;

use App\Http\Controllers\Controller;
use App\Http\Requests\CelaRequest;
use App\Models\Bloco;
use App\Models\Cela;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CelaController extends Controller
{
    public function create(): View
    {
        $this->authorize('create', Cela::class);

        $blocos = Bloco::orderBy('nome')->get();

        return view('celas.celas.create', compact('blocos'));
    }

    public function store(CelaRequest $request): RedirectResponse
    {
        $this->authorize('create', Cela::class);

        Cela::create($request->validated());

        return redirect()->route('celas.index')->with('success', 'Cela criada com sucesso.');
    }

    public function edit(Cela $cela): View
    {
        $this->authorize('update', $cela);

        $blocos = Bloco::orderBy('nome')->get();

        return view('celas.celas.edit', compact('cela', 'blocos'));
    }

    public function update(CelaRequest $request, Cela $cela): RedirectResponse
    {
        $this->authorize('update', $cela);

        $cela->update($request->validated());

        return redirect()->route('celas.index')->with('success', 'Cela atualizada com sucesso.');
    }

    public function destroy(Cela $cela): RedirectResponse
    {
        $this->authorize('delete', $cela);

        if ($cela->reclusos()->exists()) {
            return back()->with('error', 'Não é possível eliminar uma cela que ainda tem reclusos associados.');
        }

        $cela->delete();

        return redirect()->route('celas.index')->with('success', 'Cela eliminada com sucesso.');
    }
}
