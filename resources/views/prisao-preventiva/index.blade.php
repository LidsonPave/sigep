@extends('layouts.app')

@section('title', 'Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">Prisão Preventiva</h1>
        <p class="text-sm text-gray-500">{{ $registos->count() }} processo(s) em acompanhamento</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @php
            $contagens = ['vencido' => 0, 'proximo' => 0, 'dentro_prazo' => 0, 'sem_prazo' => 0];
            foreach ($registos as $r) { $contagens[$r->calculo['estado']] = ($contagens[$r->calculo['estado']] ?? 0) + 1; }
        @endphp
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-red-50 text-red-700">
            <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i> {{ $contagens['vencido'] }} Vencido(s)
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50 text-amber-700">
            <i data-lucide="alert-triangle" class="h-3.5 w-3.5"></i> {{ $contagens['proximo'] }} Próximo(s)
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-green-50 text-green-700">
            <i data-lucide="check-circle" class="h-3.5 w-3.5"></i> {{ $contagens['dentro_prazo'] }} Dentro do Prazo
        </span>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-gray-100 text-gray-600">
            <i data-lucide="info" class="h-3.5 w-3.5"></i> {{ $contagens['sem_prazo'] }} Sem Prazo
        </span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('prisao-preventiva.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="estado" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os estados</option>
                <option value="vencido" {{ request('estado') === 'vencido' ? 'selected' : '' }}>Vencido</option>
                <option value="proximo" {{ request('estado') === 'proximo' ? 'selected' : '' }}>Próximo do Vencimento</option>
                <option value="dentro_prazo" {{ request('estado') === 'dentro_prazo' ? 'selected' : '' }}>Dentro do Prazo</option>
                <option value="sem_prazo" {{ request('estado') === 'sem_prazo' ? 'selected' : '' }}>Sem Prazo Definido</option>
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden lg:grid lg:grid-cols-[1.3fr_1fr_1.2fr_100px_150px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso / Processo</span>
            <span>Acusação / Crime</span>
            <span>Fase Atual</span>
            <span>Início</span>
            <span>Estado</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($registos as $pp)
            @php
                $corBadge = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-amber-50 text-amber-700',
                    'dentro_prazo' => 'bg-green-50 text-green-700',
                    default => 'bg-gray-100 text-gray-600',
                };
                $corFaixa = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-500',
                    'proximo' => 'bg-amber-500',
                    'dentro_prazo' => 'bg-green-500',
                    default => 'bg-gray-300',
                };
            @endphp
            <a href="{{ route('prisao-preventiva.show', $pp) }}" class="flex border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="w-1 shrink-0 {{ $corFaixa }}"></div>
                <div class="flex-1 flex flex-col lg:grid lg:grid-cols-[1.3fr_1fr_1.2fr_100px_150px_90px] gap-1 lg:gap-4 lg:items-center px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $pp->processo->recluso->nome_completo }}</p>
                        <p class="text-xs text-gray-400">{{ $pp->processo->numero_processo }}</p>
                    </div>
                    <p class="text-sm text-gray-600">{{ $pp->processo->crime_descricao }}</p>
                    <p class="text-sm text-gray-600">{{ $pp->calculo['fase'] }}</p>
                    <p class="text-sm text-gray-500">{{ $pp->data_inicio->format('d/m/Y') }}</p>
                    <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corBadge }}">
                        {{ $pp->calculo['estadoLabel'] }}
                    </span>
                    <div class="hidden lg:flex justify-end">
                        <i data-lucide="chevron-right" class="h-4 w-4 text-gray-300"></i>
                    </div>
                </div>
            </a>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">
                Nenhum processo em acompanhamento ainda.<br>
                <span class="text-xs text-gray-400">Abre um Processo Judicial e usa "Iniciar Acompanhamento de Prisão Preventiva".</span>
            </div>
        @endforelse
    </div>
</div>
@endsection
