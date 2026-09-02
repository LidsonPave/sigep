<?php

namespace App\Http\Controllers;

use App\Models\Bloco;
use App\Models\Movimentacao;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalReclusos = Recluso::count();

        $porSituacao = SituacaoJuridica::withCount('reclusos')->orderBy('nome')->get();

        $preventivos = $porSituacao->firstWhere('nome', 'Preventivo')?->reclusos_count ?? 0;
        $condenados = $porSituacao->firstWhere('nome', 'Condenado')?->reclusos_count ?? 0;

        $totalProcessos = \App\Models\ProcessoJudicial::count();

        $blocos = Bloco::withCount('celas')
            ->with(['celas' => fn ($q) => $q->withCount('reclusos')])
            ->orderBy('nome')
            ->get();

        $ultimasMovimentacoes = Movimentacao::with('recluso')
            ->orderByDesc('data_movimentacao')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalReclusos',
            'preventivos',
            'condenados',
            'totalProcessos',
            'porSituacao',
            'blocos',
            'ultimasMovimentacoes'
        ));
    }
}
