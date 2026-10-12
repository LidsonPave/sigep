@extends('layouts.app')

@section('title', 'Relatórios')
@section('page-title', 'Relatórios')
@section('breadcrumb', 'Dashboard / Relatórios')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Relatórios</h1>
        <p class="text-sm text-gray-500 mt-0.5">Escolhe o relatório, define os filtros, e gera o PDF institucional.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-4">
        {{-- Painel de filtros --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit">
            <form method="GET" action="{{ route('relatorios.index') }}" id="filtro-form" class="space-y-5">

                {{-- Passo 1: Tipo de relatorio, como grelha visual --}}
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">1. Tipo de Relatório</h3>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ([
                            'reclusos' => ['Reclusos', 'users'],
                            'processos' => ['Processos', 'scale'],
                            'prisao-preventiva' => ['Prisão Preventiva', 'timer'],
                            'visitas' => ['Visitas', 'users-round'],
                            'movimentacoes' => ['Movimentações', 'arrow-left-right'],
                            'celas' => ['Ocupação Celas', 'bed'],
                        ] as $valor => $opcao)
                            <label class="flex flex-col items-center gap-1.5 border border-gray-200 rounded-lg px-2 py-3 text-xs text-center cursor-pointer transition-colors hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700 text-gray-600">
                                <input type="radio" name="tipo" value="{{ $valor }}" class="sr-only" onchange="document.getElementById('filtro-form').submit()" {{ $tipo === $valor ? 'checked' : '' }}>
                                <i data-lucide="{{ $opcao[1] }}" class="h-5 w-5"></i>
                                {{ $opcao[0] }}
                            </label>
                        @endforeach
                    </div>
                </div>

                @if ($tipo)
                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">2. Filtros</h3>
                    <div class="space-y-3">
                        @if (in_array($tipo, ['reclusos', 'processos']))
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica</label>
                            <select name="situacao_juridica_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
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
                            <select name="bloco_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                                <option value="">Todos</option>
                                @foreach ($blocos as $bloco)
                                    <option value="{{ $bloco->id }}" {{ request('bloco_id') == $bloco->id ? 'selected' : '' }}>Bloco {{ $bloco->nome }} ({{ $bloco->tipo_ocupacao }})</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if ($tipo === 'prisao-preventiva')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Acompanhamentos</label>
                            <select name="acompanhamento" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                                @foreach (['todos' => 'Todos', 'ativos' => 'Activos', 'encerrados' => 'Encerrados'] as $valor => $rotulo)
                                    <option value="{{ $valor }}" {{ request('acompanhamento', 'todos') === $valor ? 'selected' : '' }}>{{ $rotulo }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if ($tipo === 'movimentacoes')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Movimentação</label>
                            <select name="tipo_movimentacao" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                                <option value="">Todos</option>
                                @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Transferência', 'Alteração Jurídica', 'Libertação', 'Término da Prisão Preventiva', 'Outro'] as $tipoMov)
                                    <option value="{{ $tipoMov }}" {{ request('tipo_movimentacao') === $tipoMov ? 'selected' : '' }}>{{ $tipoMov }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if (in_array($tipo, ['reclusos', 'processos', 'visitas', 'movimentacoes', 'prisao-preventiva']))
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">De</label>
                                <input type="date" name="data_inicio" value="{{ request('data_inicio') }}"
                                       class="data-pt-relatorio w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Até</label>
                                <input type="date" name="data_fim" value="{{ request('data_fim') }}"
                                       class="data-pt-relatorio w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            </div>
                        </div>
                        @endif
                    </div>

                    <button type="submit" class="w-full mt-4 inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                        <i data-lucide="filter" class="h-4 w-4"></i>
                        Aplicar Filtros
                    </button>
                </div>
                @endif
            </form>

            @if ($tipo && $resultados !== null)
            <div class="pt-4 mt-4 border-t border-gray-100">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">3. Gerar</h3>
                <a href="{{ route('relatorios.pdf') }}?{{ http_build_query(request()->all()) }}" target="_blank" id="btn-gerar-pdf"
                   class="w-full inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                    <i data-lucide="file-down" class="h-4 w-4"></i>
                    <span id="btn-gerar-pdf-texto">Gerar PDF</span>
                </a>
            </div>
            @endif
        </div>

        {{-- Resultados --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            @if (! $tipo)
                <div class="flex flex-col items-center justify-center text-center py-16">
                    <i data-lucide="file-bar-chart" class="h-10 w-10 text-gray-300 mb-3"></i>
                    <p class="text-sm font-medium text-gray-600">Relatórios Administrativos</p>
                    <p class="text-xs text-gray-400 mt-1">Escolhe um tipo de relatório ao lado para começar.</p>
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

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-pt-relatorio', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }

    const btnGerar = document.getElementById('btn-gerar-pdf');
    if (btnGerar) {
        btnGerar.addEventListener('click', function () {
            const texto = document.getElementById('btn-gerar-pdf-texto');
            if (texto) {
                const original = texto.textContent;
                texto.textContent = 'A gerar...';
                btnGerar.classList.add('opacity-70', 'pointer-events-none');
                setTimeout(function () {
                    texto.textContent = original;
                    btnGerar.classList.remove('opacity-70', 'pointer-events-none');
                }, 2500);
            }
        });
    }
});
</script>
@endsection
