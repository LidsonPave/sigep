<?php

namespace App\Http\Controllers\Visitas;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitaRequest;
use App\Models\Recluso;
use App\Models\Visita;
use App\Models\Visitante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Visita::class);

        $query = Visita::with(['recluso', 'visitante']);

        if ($busca = $request->input('q')) {
            $query->where(function ($q) use ($busca) {
                $q->whereHas('recluso', fn ($r) => $r->where('nome_completo', 'like', "%{$busca}%"))
                  ->orWhereHas('visitante', fn ($v) => $v->where('nome_completo', 'like', "%{$busca}%"));
            });
        }

        $visitas = $query->orderByDesc('data_visita')->orderByDesc('hora_entrada')->paginate(15)->withQueryString();

        // So para o dropdown do modal de "Registar Visita", que agora vive nesta pagina.
        $reclusos = Recluso::orderBy('nome_completo')->get();

        return view('visitas.index', compact('visitas', 'reclusos'));
    }

    public function create(): View
    {
        $this->authorize('create', Visita::class);

        $reclusos = Recluso::orderBy('nome_completo')->get();

        return view('visitas.create', compact('reclusos'));
    }

    /**
     * Pesquisa AJAX de visitantes por nome ou documento (evita carregar a lista inteira).
     */
    public function pesquisarVisitantes(Request $request): JsonResponse
    {
        $this->authorize('create', Visita::class);

        $termo = trim((string) $request->query('q', ''));

        if (mb_strlen($termo) < 1) {
            return response()->json([]);
        }

        $visitantes = Visitante::where('nome_completo', 'like', "%{$termo}%")
            ->orWhere('documento', 'like', "%{$termo}%")
            ->orderBy('nome_completo')
            ->limit(10)
            ->get(['id', 'nome_completo', 'documento']);

        return response()->json($visitantes);
    }

    public function store(VisitaRequest $request): RedirectResponse
    {
        $this->authorize('create', Visita::class);

        $dados = $request->validated();

        $visita = DB::transaction(function () use ($dados) {
            $visitanteId = $dados['visitante_id'] ?? null;

            if (! $visitanteId) {
                $visitante = Visitante::create([
                    'nome_completo' => $dados['visitante_nome'],
                    'documento' => $dados['visitante_documento'],
                    'contacto' => $dados['visitante_contacto'] ?? null,
                    'parentesco' => $dados['visitante_parentesco'] ?? null,
                ]);
                $visitanteId = $visitante->id;
            }

            return Visita::create([
                'recluso_id' => $dados['recluso_id'],
                'visitante_id' => $visitanteId,
                'data_visita' => $dados['data_visita'],
                'hora_entrada' => $dados['hora_entrada'],
                'hora_saida' => $dados['hora_saida'] ?? null,
                'observacoes' => $dados['observacoes'] ?? null,
            ]);
        });

        $visita->load(['recluso', 'visitante']);
        \App\Support\Auditoria::registar('Registar Visita', 'visitas', $visita->id, "Registou uma visita de {$visita->visitante->nome_completo} a {$visita->recluso->nome_completo}.");

        return redirect()->route('visitas.index')->with('success', 'Visita registada com sucesso.');
    }

    public function show(Visita $visita): View
    {
        $this->authorize('view', $visita);

        $visita->load(['recluso', 'visitante']);

        return view('visitas.show', compact('visita'));
    }

    public function edit(Visita $visita): View
    {
        $this->authorize('update', $visita);

        $visita->load('visitante');

        return view('visitas.edit', compact('visita'));
    }

    /**
     * Devolve so o fragmento do formulario de edicao, para o modal na listagem injetar via JS.
     */
    public function editarModal(Visita $visita): View
    {
        $this->authorize('update', $visita);

        $visita->load('visitante');

        return view('visitas.partials._fragmento_edicao', compact('visita'));
    }

    public function update(VisitaRequest $request, Visita $visita): RedirectResponse
    {
        $this->authorize('update', $visita);

        $dados = $request->validated();

        DB::transaction(function () use ($visita, $dados) {
            $visitanteId = $dados['visitante_id'] ?? null;

            if (! $visitanteId) {
                $visitante = Visitante::create([
                    'nome_completo' => $dados['visitante_nome'],
                    'documento' => $dados['visitante_documento'],
                    'contacto' => $dados['visitante_contacto'] ?? null,
                    'parentesco' => $dados['visitante_parentesco'] ?? null,
                ]);
                $visitanteId = $visitante->id;
            }

            $visita->update([
                'visitante_id' => $visitanteId,
                'data_visita' => $dados['data_visita'],
                'hora_entrada' => $dados['hora_entrada'],
                'hora_saida' => $dados['hora_saida'] ?? null,
                'observacoes' => $dados['observacoes'] ?? null,
            ]);
        });

        $visita->load(['recluso', 'visitante']);
        \App\Support\Auditoria::registar('Editar Visita', 'visitas', $visita->id, "Atualizou a visita de {$visita->visitante->nome_completo} a {$visita->recluso->nome_completo}.");

        return redirect()->route('visitas.index')->with('success', 'Visita atualizada com sucesso.');
    }

    public function destroy(Visita $visita): RedirectResponse
    {
        $this->authorize('delete', $visita);

        $visita->load(['recluso', 'visitante']);
        $descricaoVisita = "Eliminou a visita de {$visita->visitante->nome_completo} a {$visita->recluso->nome_completo}.";
        $visitaId = $visita->id;
        $visita->delete();

        \App\Support\Auditoria::registar('Eliminar Visita', 'visitas', $visitaId, $descricaoVisita);

        return redirect()->route('visitas.index')->with('success', 'Visita eliminada com sucesso.');
    }
}
