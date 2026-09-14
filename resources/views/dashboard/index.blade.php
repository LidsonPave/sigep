@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Visão geral')

@section('content')
<div class="space-y-6 w-full max-w-full">
    {{-- Alertas de Prisao Preventiva --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i data-lucide="bell-ring" class="h-4 w-4 text-gray-400"></i>
                Alertas de Prisão Preventiva
            </h2>
            <a href="{{ route('alertas.index') }}" class="inline-flex items-center gap-1 text-xs text-brand-600 hover:text-brand-700 font-medium">
                Ver todos <i data-lucide="arrow-right" class="h-3 w-3"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('alertas.index') }}" class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-red-500 p-4 flex items-center gap-3.5 hover:shadow-md transition-shadow">
                <div class="h-11 w-11 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="h-5 w-5 text-red-600"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-bold text-gray-900 leading-none">{{ $alertasVencidos }}</p>
                    <p class="text-xs text-gray-500 mt-1">Prazos Vencidos</p>
                </div>
            </a>
            <a href="{{ route('alertas.index') }}" class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-orange-500 p-4 flex items-center gap-3.5 hover:shadow-md transition-shadow">
                <div class="h-11 w-11 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="h-5 w-5 text-orange-600"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-bold text-gray-900 leading-none">{{ $alertasProximos }}</p>
                    <p class="text-xs text-gray-500 mt-1">Próximos do Vencimento</p>
                </div>
            </a>
            <a href="{{ route('alertas.index') }}" class="bg-white rounded-xl border border-gray-200 border-l-4 border-l-amber-400 p-4 flex items-center gap-3.5 hover:shadow-md transition-shadow">
                <div class="h-11 w-11 rounded-full bg-amber-50 flex items-center justify-center shrink-0">
                    <i data-lucide="info" class="h-5 w-5 text-amber-600"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-2xl font-bold text-gray-900 leading-none">{{ $alertasSemPrazo }}</p>
                    <p class="text-xs text-gray-500 mt-1">Sem Prazo Definido</p>
                </div>
            </a>
        </div>
    </div>

    {{-- KPIs linha 1: reclusos por situacao --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Total de Reclusos</p>
                <div class="h-9 w-9 rounded-full bg-brand-50 flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="h-4 w-4 text-brand-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalReclusos }}</p>
                <p class="text-xs text-gray-400 mt-1.5">Registados no sistema</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Preventivos</p>
                <div class="h-9 w-9 rounded-full bg-amber-50 flex items-center justify-center shrink-0">
                    <i data-lucide="timer" class="h-4 w-4 text-amber-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $preventivos }}</p>
                <p class="text-xs text-gray-400 mt-1.5">{{ $totalReclusos > 0 ? round(($preventivos / $totalReclusos) * 100) : 0 }}% do total</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Condenados</p>
                <div class="h-9 w-9 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                    <i data-lucide="scale" class="h-4 w-4 text-red-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $condenados }}</p>
                <p class="text-xs text-gray-400 mt-1.5">{{ $totalReclusos > 0 ? round(($condenados / $totalReclusos) * 100) : 0 }}% do total</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Libertados</p>
                <div class="h-9 w-9 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                    <i data-lucide="door-open" class="h-4 w-4 text-gray-500"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $libertados }}</p>
                <p class="text-xs text-gray-400 mt-1.5">{{ $totalReclusos > 0 ? round(($libertados / $totalReclusos) * 100) : 0 }}% do total</p>
            </div>
        </div>
    </div>

    {{-- KPIs linha 2: operacional (subtitulo acrescentado para bater com a altura da linha 1) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Processos Judiciais</p>
                <div class="h-9 w-9 rounded-full bg-indigo-50 flex items-center justify-center shrink-0">
                    <i data-lucide="gavel" class="h-4 w-4 text-indigo-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalProcessos }}</p>
                <p class="text-xs text-gray-400 mt-1.5">Registados no sistema</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Ocupação de Celas</p>
                <div class="h-9 w-9 rounded-full bg-teal-50 flex items-center justify-center shrink-0">
                    <i data-lucide="bed" class="h-4 w-4 text-teal-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $ocupacaoPercentualGeral }}%</p>
                <p class="text-xs text-gray-400 mt-1.5">da capacidade total</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Total de Visitas</p>
                <div class="h-9 w-9 rounded-full bg-purple-50 flex items-center justify-center shrink-0">
                    <i data-lucide="users-round" class="h-4 w-4 text-purple-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalVisitas }}</p>
                <p class="text-xs text-gray-400 mt-1.5">Registadas no sistema</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col justify-between h-full">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-gray-500">Total de Movimentações</p>
                <div class="h-9 w-9 rounded-full bg-blue-50 flex items-center justify-center shrink-0">
                    <i data-lucide="arrow-left-right" class="h-4 w-4 text-blue-600"></i>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-3xl font-bold text-gray-900 leading-none">{{ $totalMovimentacoesGeral }}</p>
                <p class="text-xs text-gray-400 mt-1.5">Registadas no sistema</p>
            </div>
        </div>
    </div>

    {{-- Graficos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5 w-full max-w-full overflow-hidden">
            <h3 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="pie-chart" class="h-4 w-4 text-gray-400"></i>
                Reclusos por Situação Jurídica
            </h3>
            <div class="relative h-60 sm:h-64 w-full">
                <canvas id="situacaoChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 w-full max-w-full overflow-hidden">
            <h3 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="h-4 w-4 text-gray-400"></i>
                Ocupação das Celas por Bloco
            </h3>
            <div class="relative h-60 sm:h-64 w-full">
                <canvas id="ocupacaoChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Ultimas movimentacoes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="arrow-left-right" class="h-4 w-4 text-gray-400"></i>
                Últimas Movimentações
            </h3>
            <a href="{{ route('movimentacoes.index') }}" class="inline-flex items-center gap-1 text-xs text-brand-600 hover:text-brand-700 font-medium">
                Ver todas <i data-lucide="arrow-right" class="h-3 w-3"></i>
            </a>
        </div>
        @forelse ($ultimasMovimentacoes as $mov)
            <div class="flex items-start gap-3 py-3 border-b border-gray-50 last:border-0">
                <div class="h-8 w-8 rounded-full bg-blue-50 flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="arrow-left-right" class="h-3.5 w-3.5 text-blue-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $mov->recluso?->nome_completo ?? 'Recluso removido' }}</p>
                        <span class="text-xs text-gray-400 shrink-0">{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y H:i') }}</span>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700 mt-1">
                        {{ $mov->tipo }}
                    </span>
                    <p class="text-xs text-gray-500 mt-1.5">{{ $mov->descricao }}</p>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400 py-3">Nenhuma movimentação registada ainda.</p>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
(function () {
    const situacaoLabels = @json($situacaoChartLabels);
    const situacaoValores = @json($situacaoChartValores);
    const situacaoCores = situacaoLabels.map(function (nome) {
        if (nome === 'Preventivo') return '#f59e0b';
        if (nome === 'Condenado') return '#ef4444';
        if (nome === 'Libertado') return '#9ca3af';
        return '#2563eb';
    });

    new Chart(document.getElementById('situacaoChart'), {
        type: 'doughnut',
        data: {
            labels: situacaoLabels,
            datasets: [{
                data: situacaoValores,
                backgroundColor: situacaoCores,
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 12 } } }
            }
        }
    });

    const blocos = @json($blocosChart);

    new Chart(document.getElementById('ocupacaoChart'), {
        type: 'bar',
        data: {
            labels: blocos.map(function (b) { return b.nome; }),
            datasets: [
                {
                    label: 'Ocupados',
                    data: blocos.map(function (b) { return b.ocupados; }),
                    backgroundColor: '#2563eb',
                    borderRadius: 4,
                    maxBarThickness: 40
                },
                {
                    label: 'Capacidade',
                    data: blocos.map(function (b) { return b.capacidade; }),
                    backgroundColor: '#dbeafe',
                    borderRadius: 4,
                    maxBarThickness: 40
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } } }
            },
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 12 } } } }
        }
    });
})();
</script>
@endsection
