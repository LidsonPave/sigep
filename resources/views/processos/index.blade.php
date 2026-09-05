@extends('layouts.app')

@section('title', 'Processos Judiciais')
@section('page-title', 'Processos Judiciais')
@section('breadcrumb', 'Dashboard / Processos Judiciais')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Processos Judiciais</h1>
            <p class="text-sm text-gray-500">{{ $processos->total() }} registados no sistema</p>
        </div>
        @can('create', App\Models\ProcessoJudicial::class)
        <a href="{{ route('processos.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Processo
        </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('processos.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por número de processo ou nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="situacao_juridica_id" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todas as situações</option>
                @foreach ($situacoes as $situacao)
                    <option value="{{ $situacao->id }}" {{ request('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                        {{ $situacao->nome }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtros
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[110px_1fr_1fr_110px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Nº Processo</span>
            <span>Recluso</span>
            <span>Crime / Acusação</span>
            <span>Data Abertura</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($processos as $processo)
            <div class="flex flex-col md:grid md:grid-cols-[110px_1fr_1fr_110px_90px] gap-2 md:gap-4 md:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div>
                    <a href="{{ route('processos.show', $processo) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                        {{ $processo->numero_processo }}
                    </a>
                    @if (isset($processo->calculoPP))
                        @php
                            $corPPBadge = match($processo->calculoPP['estado']) {
                                'vencido' => 'bg-red-50 text-red-700',
                                'proximo' => 'bg-amber-50 text-amber-700',
                                'dentro_prazo' => 'bg-green-50 text-green-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <div>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium mt-0.5 {{ $corPPBadge }}">
                                PP: {{ $processo->calculoPP['estadoLabel'] }}
                            </span>
                        </div>
                    @endif
                </div>
                <span class="text-sm text-gray-600">{{ $processo->recluso->nome_completo }}</span>
                <span class="text-sm text-gray-600 truncate">{{ $processo->crime_descricao }}</span>
                <span class="text-sm text-gray-500">{{ $processo->data_abertura->format('d/m/Y') }}</span>
                <div class="flex items-center gap-1.5 md:justify-end">
                    <a href="{{ route('processos.show', $processo) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $processo)
                    <a href="{{ route('processos.edit', $processo) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $processo)
                    <form method="POST" action="{{ route('processos.destroy', $processo) }}" onsubmit="return confirm('Eliminar este processo?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhum processo judicial encontrado.</div>
        @endforelse
    </div>

    @if ($processos->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $processos->links() }}
        </div>
    @endif
</div>
@endsection
