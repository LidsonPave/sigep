<?php

namespace App\Http\Controllers;

use App\Models\Bloco;
use App\Models\Movimentacao;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\Visita;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalReclusos = Recluso::count();

        $porSituacao = SituacaoJuridica::withCount('reclusos')->orderBy('nome')->get();

        $preventivos = $porSituacao->firstWhere('nome', 'Preventivo')?->reclusos_count ?? 0;
        $condenados = $porSituacao->firstWhere('nome', 'Condenado')?->reclusos_count ?? 0;
        $libertados = $porSituacao->firstWhere('nome', 'Libertado')?->reclusos_count ?? 0;

        $totalProcessos = ProcessoJudicial::count();
        $totalVisitas = Visita::count();
        $totalMovimentacoesGeral = Movimentacao::count();

        $blocos = Bloco::withCount('celas')
            ->with(['celas' => fn ($q) => $q->withCount('reclusos')])
            ->orderBy('nome')
            ->get();

        $capacidadeTotalGeral = $blocos->sum(fn ($b) => $b->celas->sum('capacidade_maxima'));
        $ocupacaoTotalGeral = $blocos->sum(fn ($b) => $b->celas->sum('reclusos_count'));
        $ocupacaoPercentualGeral = $capacidadeTotalGeral > 0
            ? round(($ocupacaoTotalGeral / $capacidadeTotalGeral) * 100)
            : 0;

        $ultimasMovimentacoes = Movimentacao::with('recluso')
            ->orderByDesc('data_movimentacao')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalReclusos',
            'preventivos',
            'condenados',
            'libertados',
            'totalProcessos',
            'totalVisitas',
            'totalMovimentacoesGeral',
            'porSituacao',
            'blocos',
            'ocupacaoPercentualGeral',
            'ultimasMovimentacoes'
        ));
    }
}
