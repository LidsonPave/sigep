@extends('layouts.app')

@section('title', 'Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Prisão Preventiva</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $registos->count() }} acompanhamento(s) encontrado(s)</p>
    </div>

    @php
        $contagens = ['vencido' => 0, 'proximo' => 0, 'dentro_prazo' => 0, 'sem_prazo' => 0];
        foreach ($registos as $r) { $contagens[$r->calculo['estado']] = ($contagens[$r->calculo['estado']] ?? 0) + 1; }
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-red-50 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="h-5 w-5 text-red-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xl font-bold text-gray-900 leading-none">{{ $contagens['vencido'] }}</p>
                <p class="text-xs text-gray-500 mt-1 truncate">Vencido(s)</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-orange-50 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="h-5 w-5 text-orange-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xl font-bold text-gray-900 leading-none">{{ $contagens['proximo'] }}</p>
                <p class="text-xs text-gray-500 mt-1 truncate">Próximo(s)</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-green-50 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="h-5 w-5 text-green-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xl font-bold text-gray-900 leading-none">{{ $contagens['dentro_prazo'] }}</p>
                <p class="text-xs text-gray-500 mt-1 truncate">Dentro do Prazo</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-3.5 flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-amber-50 flex items-center justify-center shrink-0">
                <i data-lucide="info" class="h-5 w-5 text-amber-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xl font-bold text-gray-900 leading-none">{{ $contagens['sem_prazo'] }}</p>
                <p class="text-xs text-gray-500 mt-1 truncate">Sem Prazo</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('prisao-preventiva.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="acompanhamento" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm">
                @foreach (['ativos' => 'Activos', 'encerrados' => 'Encerrados', 'todos' => 'Todos os acompanhamentos'] as $valor => $rotulo)
                    <option value="{{ $valor }}" {{ request('acompanhamento', request('estado') === 'encerrado' ? 'encerrados' : 'ativos') === $valor ? 'selected' : '' }}>{{ $rotulo }}</option>
                @endforeach
            </select>
            <select name="estado" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os estados</option>
                <option value="vencido" {{ request('estado') === 'vencido' ? 'selected' : '' }}>Vencido</option>
                <option value="proximo" {{ request('estado') === 'proximo' ? 'selected' : '' }}>Próximo do Vencimento</option>
                <option value="dentro_prazo" {{ request('estado') === 'dentro_prazo' ? 'selected' : '' }}>Dentro do Prazo</option>
                <option value="sem_prazo" {{ request('estado') === 'sem_prazo' ? 'selected' : '' }}>Sem Prazo Definido</option>
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtrar
            </button>
        </form>
    </div>

    @if ($registos->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-12 text-center text-sm text-gray-500">
            Nenhum acompanhamento corresponde aos filtros seleccionados.<br>
            <span class="text-xs text-gray-400">Abre um Processo Judicial e usa "Iniciar Acompanhamento de Prisão Preventiva".</span>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($registos as $pp)
                @php
                    $corBadge = match($pp->calculo['estado']) {
                        'vencido' => 'bg-red-50 text-red-700',
                        'proximo' => 'bg-orange-50 text-orange-700',
                        'dentro_prazo' => 'bg-green-50 text-green-700',
                        'encerrado' => 'bg-gray-100 text-gray-600',
                        default => 'bg-amber-50 text-amber-700',
                    };
                    $corFaixa = match($pp->calculo['estado']) {
                        'vencido' => 'bg-red-500',
                        'proximo' => 'bg-orange-500',
                        'dentro_prazo' => 'bg-green-500',
                        'encerrado' => 'bg-gray-400',
                        default => 'bg-amber-400',
                    };
                @endphp
                <a href="{{ route('prisao-preventiva.show', $pp) }}"
                   class="group flex bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md hover:border-gray-300 transition-all">
                    <div class="w-1.5 shrink-0 {{ $corFaixa }}"></div>
                    <div class="flex-1 p-4 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-base font-semibold text-gray-900 truncate">{{ $pp->processo->recluso->nome_completo }}</h3>
                            <i data-lucide="chevron-right" class="h-4 w-4 text-gray-300 group-hover:text-gray-500 shrink-0 mt-1 transition-colors"></i>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $pp->processo->numero_processo }} &middot; {{ $pp->processo->crime_descricao }}</p>

                        <div class="flex items-center gap-1.5 mt-3 text-xs text-gray-600">
                            <i data-lucide="git-branch" class="h-3.5 w-3.5 text-gray-400 shrink-0"></i>
                            <span class="truncate">{{ $pp->calculo['fase'] }}</span>
                        </div>

                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                            <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                                <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                {{ $pp->data_inicio->format('d/m/Y') }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $corBadge }}">
                                {{ $pp->calculo['estadoLabel'] }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
