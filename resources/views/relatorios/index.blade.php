@extends('layouts.app')

@section('title', 'Relatórios')
@section('page-title', 'Relatórios')
@section('breadcrumb', 'Dashboard / Relatórios')

@section('content')
<div class="space-y-4">
    <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-4">
        {{-- Painel de filtros --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit">
            <h2 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i data-lucide="filter" class="h-4 w-4 text-gray-400"></i>
                Filtros
            </h2>

            <form method="GET" action="{{ route('relatorios.index') }}" id="filtro-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Relatório *</label>
                    <select name="tipo" id="tipo_select" onchange="document.getElementById('filtro-form').submit()"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Selecione um relatório</option>
                        <option value="reclusos" {{ $tipo === 'reclusos' ? 'selected' : '' }}>Reclusos</option>
                        <option value="processos" {{ $tipo === 'processos' ? 'selected' : '' }}>Processos Judiciais</option>
                        <option value="visitas" {{ $tipo === 'visitas' ? 'selected' : '' }}>Visitas</option>
                        <option value="movimentacoes" {{ $tipo === 'movimentacoes' ? 'selected' : '' }}>Movimentações</option>
                        <option value="celas" {{ $tipo === 'celas' ? 'selected' : '' }}>Ocupação das Celas</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Prisão Preventiva ainda não disponível — módulo pendente de validação jurídica.</p>
                </div>

                @if (in_array($tipo, ['reclusos', 'processos']))
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica</label>
                    <select name="situacao_juridica_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Todas</option>
                        @foreach ($situacoes as $situacao)
                            <option value="{{ $situacao->id }}" {{ request('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>{{ $situacao->nome }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if (in_array($tipo, ['reclusos', 'celas']))
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bloco</label>
                    <select name="bloco_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Todos</option>
                        @foreach ($blocos as $bloco)
                            <option value="{{ $bloco->id }}" {{ request('bloco_id') == $bloco->id ? 'selected' : '' }}>Bloco {{ $bloco->nome }} ({{ $bloco->tipo_ocupacao }})</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if ($tipo === 'movimentacoes')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Movimentação</label>
                    <select name="tipo_movimentacao" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Todos</option>
                        @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Transferência', 'Alteração Jurídica', 'Libertação', 'Outro'] as $tipoMov)
                            <option value="{{ $tipoMov }}" {{ request('tipo_movimentacao') === $tipoMov ? 'selected' : '' }}>{{ $tipoMov }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if (in_array($tipo, ['reclusos', 'processos', 'visitas', 'movimentacoes']))
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">De</label>
                        <input type="date" name="data_inicio" value="{{ request('data_inicio') }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Até</label>
                        <input type="date" name="data_fim" value="{{ request('data_fim') }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    </div>
                </div>
                @endif

                @if ($tipo)
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm">
                    <i data-lucide="search" class="h-4 w-4"></i>
                    Aplicar Filtros
                </button>
                @endif
            </form>

            @if ($tipo && $resultados !== null)
            <a href="{{ route('relatorios.pdf') }}?{{ http_build_query(request()->all()) }}" target="_blank"
               class="w-full mt-3 inline-flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="file-down" class="h-4 w-4"></i>
                Exportar PDF
            </a>
            @endif
        </div>

        {{-- Resultados --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            @if (! $tipo)
                <div class="flex flex-col items-center justify-center text-center py-16">
                    <i data-lucide="file-bar-chart" class="h-10 w-10 text-gray-300 mb-3"></i>
                    <p class="text-sm font-medium text-gray-600">Relatórios Administrativos</p>
                    <p class="text-xs text-gray-400 mt-1">Seleciona os filtros ao lado para gerar o relatório desejado.</p>
                </div>
            @else
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-semibold text-gray-700">{{ $resultados->count() }} registo(s) encontrado(s)</h2>
                </div>

                @if (count($filtrosAplicados) > 0)
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach ($filtrosAplicados as $rotulo => $valor)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-brand-50 text-brand-700">
                            {{ $rotulo }}: {{ $valor }}
                        </span>
                    @endforeach
                </div>
                @endif

                <div class="overflow-x-auto -mx-5">
                    <div class="min-w-[640px] px-5">
                        @includeIf('relatorios.tabelas.' . $tipo)
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
