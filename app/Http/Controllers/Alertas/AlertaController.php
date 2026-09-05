<?php

namespace App\Http\Controllers\Alertas;

use App\Http\Controllers\Controller;
use App\Services\PrisaoPreventivaCalculoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AlertaController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoService)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('consultar');

        $todos = $this->calculoService->todosComCalculo();
        $ativos = $todos->filter(fn ($pp) => in_array($pp->calculo['estado'], ['vencido', 'proximo', 'sem_prazo'], true));

        // Contadores sempre sobre o total real, independentemente da pesquisa/filtro aplicado.
        $vencidosCount = $todos->where('calculo.estado', 'vencido')->count();
        $proximosCount = $todos->where('calculo.estado', 'proximo')->count();
        $semPrazoCount = $todos->where('calculo.estado', 'sem_prazo')->count();
        $totalCount = $vencidosCount + $proximosCount + $semPrazoCount;

        $alertas = $ativos;

        if ($busca = $request->input('q')) {
            $buscaLower = mb_strtolower($busca);
            $alertas = $alertas->filter(fn ($pp) => str_contains(mb_strtolower($pp->processo->recluso->nome_completo), $buscaLower));
        }

        if ($estadoFiltro = $request->input('estado')) {
            $alertas = $alertas->filter(fn ($pp) => $pp->calculo['estado'] === $estadoFiltro);
        }

        $alertas = $alertas->values();

        $perPage = 10;
        $page = (int) $request->input('page', 1);
        $alertasPaginados = new LengthAwarePaginator(
            $alertas->forPage($page, $perPage)->values(),
            $alertas->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('alertas.index', compact(
            'alertasPaginados',
            'vencidosCount',
            'proximosCount',
            'semPrazoCount',
            'totalCount'
        ));
    }

    /**
     * Endpoint leve para o polling do sino no cabecalho (verificar novos alertas criticos).
     */
    public function verificar(): JsonResponse
    {
        Gate::authorize('consultar');

        $todos = $this->calculoService->todosComCalculo();

        $vencidos = $todos->where('calculo.estado', 'vencido')->count();
        $proximos = $todos->where('calculo.estado', 'proximo')->count();
        $semPrazo = $todos->where('calculo.estado', 'sem_prazo')->count();

        return response()->json([
            'vencidos' => $vencidos,
            'proximos' => $proximos,
            'sem_prazo' => $semPrazo,
            'total' => $vencidos + $proximos + $semPrazo,
        ]);
    }
}
