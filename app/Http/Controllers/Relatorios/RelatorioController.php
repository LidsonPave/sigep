<?php

namespace App\Http\Controllers\Relatorios;

use App\Http\Controllers\Controller;
use App\Models\Bloco;
use App\Models\Cela;
use App\Models\Configuracao;
use App\Models\Movimentacao;
use App\Models\PrisaoPreventiva;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\Visita;
use App\Services\PrisaoPreventivaCalculoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RelatorioController extends Controller
{
    public function __construct(private PrisaoPreventivaCalculoService $calculoServicePP) {}

    /**
     * Tipos de relatorio disponiveis.
     */
    private const TIPOS_VALIDOS = ['reclusos', 'processos', 'visitas', 'movimentacoes', 'celas', 'prisao-preventiva'];

    public function index(Request $request): View
    {
        Gate::authorize('ver-relatorios');

        $tipo = $request->input('tipo');
        $resultados = null;
        $filtrosAplicados = [];

        if ($tipo && in_array($tipo, self::TIPOS_VALIDOS, true)) {
            [$resultados, $filtrosAplicados] = $this->obterDados($tipo, $request);
        }

        return view('relatorios.index', [
            'tipo' => $tipo,
            'resultados' => $resultados,
            'filtrosAplicados' => $filtrosAplicados,
            'situacoes' => SituacaoJuridica::orderBy('nome')->get(),
            'blocos' => Bloco::orderBy('nome')->get(),
        ]);
    }

    public function exportarPdf(Request $request): Response
    {
        Gate::authorize('ver-relatorios');

        $tipo = $request->input('tipo');

        if (! $tipo || ! in_array($tipo, self::TIPOS_VALIDOS, true)) {
            abort(400, 'Selecione um tipo de relatório válido antes de exportar.');
        }

        [$resultados, $filtrosAplicados] = $this->obterDados($tipo, $request);

        $configuracao = Configuracao::atual();
        $logotipoPdfPath = $this->logotipoParaPdf($configuracao);

        $pdf = Pdf::loadView('relatorios.pdf.'.$tipo, [
            'resultados' => $resultados,
            'filtrosAplicados' => $filtrosAplicados,
            'configuracao' => $configuracao,
            'logotipoPdfPath' => $logotipoPdfPath,
            'tituloRelatorio' => $this->tituloDoTipo($tipo),
            'geradoEm' => now(),
        ])->setPaper('a4', 'portrait')->setOptions(['isPhpEnabled' => true]);

        $nomeFicheiro = 'relatorio-'.$tipo.'-'.now()->format('Y-m-d_His').'.pdf';

        return $pdf->download($nomeFicheiro);
    }

    private function tituloDoTipo(string $tipo): string
    {
        return match ($tipo) {
            'reclusos' => 'Relatório de Reclusos',
            'processos' => 'Relatório de Processos Judiciais',
            'visitas' => 'Relatório de Visitas',
            'movimentacoes' => 'Relatório de Movimentações',
            'celas' => 'Relatório de Ocupação das Celas',
            'prisao-preventiva' => 'Relatório de Prisão Preventiva',
            default => 'Relatório',
        };
    }

    /**
     * Constroi a query filtrada e o resumo de filtros aplicados (so os que foram mesmo usados),
     * partilhado entre a visualizacao no ecra e a exportacao em PDF (evita duplicar logica).
     */
    private function obterDados(string $tipo, Request $request): array
    {
        $filtros = [];

        return match ($tipo) {
            'reclusos' => $this->dadosReclusos($request, $filtros),
            'processos' => $this->dadosProcessos($request, $filtros),
            'visitas' => $this->dadosVisitas($request, $filtros),
            'movimentacoes' => $this->dadosMovimentacoes($request, $filtros),
            'celas' => $this->dadosCelas($request, $filtros),
            'prisao-preventiva' => $this->dadosPrisaoPreventiva($request, $filtros),
            default => [collect(), []],
        };
    }

    private function dadosReclusos(Request $request, array $filtros): array
    {
        $query = Recluso::with(['situacaoJuridica', 'cela.bloco']);

        if ($situacaoId = $request->input('situacao_juridica_id')) {
            $situacao = SituacaoJuridica::find($situacaoId);
            if ($situacao) {
                $query->where('situacao_juridica_id', $situacaoId);
                $filtros['Situação Jurídica'] = $situacao->nome;
            }
        }

        if ($blocoId = $request->input('bloco_id')) {
            $bloco = Bloco::find($blocoId);
            if ($bloco) {
                $query->whereHas('cela', fn ($q) => $q->where('bloco_id', $blocoId));
                $filtros['Bloco'] = $bloco->nome;
            }
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_entrada', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_entrada', '<=', $dataFim);
        }
        if ($dataInicio || $dataFim) {
            $filtros['Período (data de entrada)'] = $this->formatarPeriodo($dataInicio, $dataFim);
        }

        return [$query->orderBy('nome_completo')->get(), $filtros];
    }

    private function dadosProcessos(Request $request, array $filtros): array
    {
        $query = ProcessoJudicial::with(['recluso', 'crime', 'situacaoJuridica']);

        if ($situacaoId = $request->input('situacao_juridica_id')) {
            $situacao = SituacaoJuridica::find($situacaoId);
            if ($situacao) {
                $query->where('situacao_juridica_id', $situacaoId);
                $filtros['Situação Jurídica'] = $situacao->nome;
            }
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_abertura', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_abertura', '<=', $dataFim);
        }
        if ($dataInicio || $dataFim) {
            $filtros['Período (data de abertura)'] = $this->formatarPeriodo($dataInicio, $dataFim);
        }

        return [$query->orderByDesc('data_abertura')->get(), $filtros];
    }

    private function dadosVisitas(Request $request, array $filtros): array
    {
        $query = Visita::with(['recluso', 'visitante']);

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_visita', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_visita', '<=', $dataFim);
        }
        if ($dataInicio || $dataFim) {
            $filtros['Período'] = $this->formatarPeriodo($dataInicio, $dataFim);
        }

        return [$query->orderByDesc('data_visita')->get(), $filtros];
    }

    private function dadosMovimentacoes(Request $request, array $filtros): array
    {
        $query = Movimentacao::with(['recluso', 'user']);

        if ($tipoMov = $request->input('tipo_movimentacao')) {
            $query->where('tipo', $tipoMov);
            $filtros['Tipo'] = $tipoMov;
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_movimentacao', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_movimentacao', '<=', $dataFim);
        }
        if ($dataInicio || $dataFim) {
            $filtros['Período'] = $this->formatarPeriodo($dataInicio, $dataFim);
        }

        return [$query->orderByDesc('data_movimentacao')->get(), $filtros];
    }

    private function dadosPrisaoPreventiva(Request $request, array $filtros): array
    {
        $query = PrisaoPreventiva::with(['processo.recluso', 'processo.crime']);
        if ($request->input('acompanhamento') === 'ativos') {
            $query->whereNull('data_fim');
            $filtros['Acompanhamentos'] = 'Activos';
        } elseif ($request->input('acompanhamento') === 'encerrados') {
            $query->whereNotNull('data_fim');
            $filtros['Acompanhamentos'] = 'Encerrados';
        }

        if ($dataInicio = $request->input('data_inicio')) {
            $query->whereDate('data_inicio', '>=', $dataInicio);
        }
        if ($dataFim = $request->input('data_fim')) {
            $query->whereDate('data_inicio', '<=', $dataFim);
        }
        if ($dataInicio || $dataFim) {
            $filtros['Período (início da prisão preventiva)'] = $this->formatarPeriodo($dataInicio, $dataFim);
        }

        $resultados = $query->orderByDesc('data_inicio')->get();

        // Estado/fase sao valores calculados (nao guardados na base de dados) - anexamos aqui,
        // reutilizando o mesmo Service ja usado em todo o resto do sistema, sem duplicar logica.
        $resultados->each(function ($pp) {
            $pp->calculo = $this->calculoServicePP->calcular($pp);
        });

        return [$resultados, $filtros];
    }

    private function dadosCelas(Request $request, array $filtros): array
    {
        $query = Cela::with('bloco')->withCount('reclusos');

        if ($blocoId = $request->input('bloco_id')) {
            $bloco = Bloco::find($blocoId);
            if ($bloco) {
                $query->where('bloco_id', $blocoId);
                $filtros['Bloco'] = $bloco->nome;
            }
        }

        return [$query->orderBy('bloco_id')->orderBy('numero')->get(), $filtros];
    }

    /**
     * O JPG original nao embebe correctamente no dompdf neste ambiente (GD reencapsula em
     * bruto e corrompe). Convertemos para PNG uma unica vez (cache), reaproveitando enquanto
     * o logotipo nao mudar (comparando datas de modificacao dos dois ficheiros).
     */
    private function logotipoParaPdf(Configuracao $configuracao): ?string
    {
        if (! $configuracao->logotipo) {
            return null;
        }

        $origem = storage_path('app/public/'.$configuracao->logotipo);
        if (! file_exists($origem)) {
            return null;
        }

        $cache = storage_path('app/public/instituicao/_logo_pdf_cache.png');

        if (! file_exists($cache) || filemtime($origem) > filemtime($cache)) {
            $conteudo = file_get_contents($origem);
            $imagem = @\imagecreatefromstring($conteudo);
            if (! $imagem) {
                return null;
            }
            \imagepng($imagem, $cache);
        }

        // Base64 embutido directamente no HTML, em vez de um caminho de ficheiro (file://):
        // com isPhpEnabled=true (necessario para a numeracao de paginas no rodape), o
        // dompdf bloqueia por seguranca a leitura de ficheiros locais - mas base64 nao
        // conta como "ler um ficheiro" e por isso nao e afectado por essa restricao.
        // Esta era a causa raiz real do logotipo nunca aparecer nos PDFs.
        $conteudoCache = file_get_contents($cache);

        return 'data:image/png;base64,'.base64_encode($conteudoCache);
    }

    private function formatarPeriodo(?string $inicio, ?string $fim): string
    {
        $formatarData = fn ($d) => $d ? Carbon::parse($d)->format('d/m/Y') : null;

        if ($inicio && $fim) {
            return $formatarData($inicio).' a '.$formatarData($fim);
        }
        if ($inicio) {
            return 'A partir de '.$formatarData($inicio);
        }

        return 'Até '.$formatarData($fim);
    }
}
