@extends('layouts.app')

@section('title', 'Alertas')
@section('page-title', 'Alertas')
@section('breadcrumb', 'Dashboard / Alertas')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Alertas</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $totalCount }} caso(s) a acompanhar &middot; situações que exigem atenção</p>
    </div>

    {{-- Resumo por prioridade --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
            <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-red-500 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="h-6 w-6 sm:h-7 sm:w-7 text-white"></i>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-red-600">{{ $vencidosCount }}</p>
                <p class="text-sm text-gray-500">Vencidos</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
            <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-orange-500 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="h-6 w-6 sm:h-7 sm:w-7 text-white"></i>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-orange-600">{{ $proximosCount }}</p>
                <p class="text-sm text-gray-500">Próximos do Vencimento</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
            <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-amber-400 flex items-center justify-center shrink-0">
                <i data-lucide="info" class="h-6 w-6 sm:h-7 sm:w-7 text-white"></i>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-amber-600">{{ $semPrazoCount }}</p>
                <p class="text-sm text-gray-500">Sem Prazo Legal Definido</p>
            </div>
        </div>
    </div>

    {{-- Pesquisa e filtro --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('alertas.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="estado" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os estados</option>
                <option value="vencido" {{ request('estado') === 'vencido' ? 'selected' : '' }}>Vencido</option>
                <option value="proximo" {{ request('estado') === 'proximo' ? 'selected' : '' }}>Próximo do Vencimento</option>
                <option value="sem_prazo" {{ request('estado') === 'sem_prazo' ? 'selected' : '' }}>Sem Prazo Definido</option>
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtros
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden lg:grid lg:grid-cols-[1.5fr_1.3fr_1.4fr_100px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso / Processo</span>
            <span>Fase</span>
            <span>Prazo</span>
            <span>Data</span>
            <span>Estado</span>
        </div>

        @forelse ($alertasPaginados as $pp)
            @php
                $corFaixa = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-500',
                    'proximo' => 'bg-orange-500',
                    default => 'bg-amber-400',
                };
                $corTipo = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-orange-50 text-orange-700',
                    default => 'bg-amber-50 text-amber-700',
                };
                $diasExibicao = match($pp->calculo['estado']) {
                    'vencido' => '-' . abs($pp->calculo['diasRestantes']),
                    'proximo' => '+' . $pp->calculo['diasRestantes'],
                    default => '—',
                };
                $mensagem = match($pp->calculo['estado']) {
                    'vencido' => 'Excedido há ' . abs($pp->calculo['diasRestantes']) . ' dia(s).',
                    'proximo' => 'Termina em ' . $pp->calculo['diasRestantes'] . ' dia(s).',
                    default => $pp->calculo['diasDecorridos'] . ' dia(s) decorridos.',
                };
                $dataExibicao = $pp->calculo['dataLimite'] ? $pp->calculo['dataLimite']->format('d/m/Y') : '—';
            @endphp
            <a href="{{ route('prisao-preventiva.show', $pp) }}" class="flex border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="w-1 shrink-0 {{ $corFaixa }}"></div>
                <div class="flex-1 min-w-0">
                    {{-- Mobile: compacto, 3 linhas por alerta --}}
                    <div class="lg:hidden px-4 py-3 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $pp->processo->recluso->nome_completo }}</p>
                            <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $corTipo }}">
                                {{ $pp->calculo['estadoLabel'] }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 truncate">{{ $pp->processo->numero_processo }} &middot; {{ $pp->calculo['fase'] }}</p>
                        <p class="text-xs text-gray-500">{{ $mensagem }}{{ $dataExibicao !== '—' ? ' · Limite ' . $dataExibicao : '' }}</p>
                    </div>

                    {{-- Desktop: tabela completa --}}
                    <div class="hidden lg:grid lg:grid-cols-[1.5fr_1.3fr_1.4fr_100px_90px] gap-4 items-center px-4 py-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $pp->processo->recluso->nome_completo }}</p>
                            <p class="text-xs text-gray-400">{{ $pp->processo->numero_processo }}</p>
                        </div>
                        <p class="text-sm text-gray-600 truncate">{{ $pp->calculo['fase'] }}</p>
                        <div class="min-w-0">
                            <p class="text-sm text-gray-700">{{ $mensagem }}</p>
                            @if ($diasExibicao !== '—')
                                <p class="text-xs text-gray-400">{{ $diasExibicao }} dia(s)</p>
                            @endif
                        </div>
                        <span class="text-sm text-gray-500">{{ $dataExibicao }}</span>
                        <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corTipo }}">
                            {{ $pp->calculo['estadoLabel'] }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Sem alertas pendentes — tudo dentro do prazo.</div>
        @endforelse
    </div>

    @if ($alertasPaginados->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $alertasPaginados->links('pagination.sigep', ['itemLabel' => 'alertas']) }}
        </div>
    @endif
</div>
@endsection
