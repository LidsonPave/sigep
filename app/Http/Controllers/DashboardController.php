<?php

namespace App\Http\Controllers;

use App\Models\Bloco;
use App\Models\Movimentacao;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\Visita;
use App\Services\PrisaoPreventivaCalculoService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoServicePP)
    {
    }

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

        // Dados ja preparados como arrays simples, para a view so fazer @json() sem closures.
        $situacaoChartLabels = $porSituacao->pluck('nome')->values()->all();
        $situacaoChartValores = $porSituacao->pluck('reclusos_count')->values()->all();

        $blocosChart = [];
        foreach ($blocos as $b) {
            $blocosChart[] = [
                'nome' => 'Bloco ' . $b->nome,
                'ocupados' => $b->celas->sum('reclusos_count'),
                'capacidade' => $b->celas->sum('capacidade_maxima'),
            ];
        }

        $ultimasMovimentacoes = Movimentacao::with('recluso')
            ->orderByDesc('data_movimentacao')
            ->limit(5)
            ->get();

        // Alertas: reaproveita o calculo ja existente da Prisao Preventiva.
        $todosPP = $this->calculoServicePP->todosComCalculo();
        $alertasVencidos = $todosPP->where('calculo.estado', 'vencido')->count();
        $alertasProximos = $todosPP->where('calculo.estado', 'proximo')->count();
        $alertasSemPrazo = $todosPP->where('calculo.estado', 'sem_prazo')->count();

        return view('dashboard.index', compact(
            'totalReclusos',
            'preventivos',
            'condenados',
            'libertados',
            'totalProcessos',
            'totalVisitas',
            'totalMovimentacoesGeral',
            'ocupacaoPercentualGeral',
            'situacaoChartLabels',
            'situacaoChartValores',
            'blocosChart',
            'ultimasMovimentacoes',
            'alertasVencidos',
            'alertasProximos',
            'alertasSemPrazo'
        ));
    }
}
