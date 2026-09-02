@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Visão geral')

@section('content')
<div class="space-y-6">
    {{-- KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-gray-500">Total de Reclusos</p>
                <i data-lucide="users" class="h-4 w-4 text-gray-300"></i>
            </div>
            <p class="text-2xl font-semibold text-gray-800 mt-1">{{ $totalReclusos }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-gray-500">Preventivos</p>
                <i data-lucide="timer" class="h-4 w-4 text-amber-300"></i>
            </div>
            <p class="text-2xl font-semibold text-amber-600 mt-1">{{ $preventivos }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-gray-500">Condenados</p>
                <i data-lucide="scale" class="h-4 w-4 text-red-300"></i>
            </div>
            <p class="text-2xl font-semibold text-red-600 mt-1">{{ $condenados }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <p class="text-xs text-gray-500">Processos Judiciais</p>
                <i data-lucide="gavel" class="h-4 w-4 text-gray-300"></i>
            </div>
            <p class="text-2xl font-semibold text-gray-800 mt-1">{{ $totalProcessos }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Reclusos por situacao juridica --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i data-lucide="pie-chart" class="h-4 w-4 text-gray-400"></i>
                Reclusos por Situação Jurídica
            </h3>
            @php $maxSituacao = max($porSituacao->max('reclusos_count'), 1); @endphp
            <div class="space-y-3">
                @forelse ($porSituacao as $situacao)
                    @php
                        $cor = match($situacao->nome) {
                            'Preventivo' => 'bg-amber-500',
                            'Condenado' => 'bg-red-500',
                            'Libertado' => 'bg-gray-400',
                            default => 'bg-brand-500',
                        };
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                            <span>{{ $situacao->nome }}</span>
                            <span class="font-medium">{{ $situacao->reclusos_count }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $cor }} rounded-full" style="width: {{ ($situacao->reclusos_count / $maxSituacao) * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Sem dados ainda.</p>
                @endforelse
            </div>
        </div>

        {{-- Ocupacao de celas por bloco --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i data-lucide="bed" class="h-4 w-4 text-gray-400"></i>
                Ocupação por Bloco
            </h3>
            <div class="space-y-3">
                @forelse ($blocos as $bloco)
                    @php
                        $capacidadeTotal = $bloco->celas->sum('capacidade_maxima');
                        $ocupacaoTotal = $bloco->celas->sum('reclusos_count');
                        $percentual = $capacidadeTotal > 0 ? round(($ocupacaoTotal / $capacidadeTotal) * 100) : 0;
                        $cor = $percentual >= 100 ? 'bg-red-500' : ($percentual >= 75 ? 'bg-amber-500' : 'bg-green-500');
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                            <span>Bloco {{ $bloco->nome }} ({{ $bloco->tipo_ocupacao }})</span>
                            <span class="font-medium">{{ $ocupacaoTotal }}/{{ $capacidadeTotal }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $cor }} rounded-full" style="width: {{ min($percentual, 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Nenhum bloco cadastrado.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Ultimas movimentacoes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i data-lucide="arrow-left-right" class="h-4 w-4 text-gray-400"></i>
                Últimas Movimentações
            </h3>
            <a href="{{ route('movimentacoes.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Ver todas</a>
        </div>
        @forelse ($ultimasMovimentacoes as $mov)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0 text-sm">
                <div>
                    <p class="text-gray-800 font-medium">{{ $mov->recluso->nome_completo }}</p>
                    <p class="text-gray-500 text-xs">{{ $mov->tipo }} — {{ $mov->descricao }}</p>
                </div>
                <span class="text-xs text-gray-400 shrink-0 ml-2">{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y H:i') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Nenhuma movimentação registada ainda.</p>
        @endforelse
    </div>
</div>
@endsection
