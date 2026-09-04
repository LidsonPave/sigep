<?php

namespace App\Http\Controllers\Alertas;

use App\Http\Controllers\Controller;
use App\Services\PrisaoPreventivaCalculoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AlertaController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoService)
    {
    }

    public function index(): View
    {
        Gate::authorize('consultar');

        $todos = $this->calculoService->todosComCalculo();
        $alertas = $todos->filter(fn ($pp) => in_array($pp->calculo['estado'], ['vencido', 'proximo', 'sem_prazo'], true))->values();

        return view('alertas.index', compact('alertas'));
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
