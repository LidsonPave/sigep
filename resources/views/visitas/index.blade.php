@extends('layouts.app')

@section('title', 'Visitas')
@section('page-title', 'Visitas')
@section('breadcrumb', 'Dashboard / Visitas')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Visitas</h1>
            <p class="text-sm text-gray-500">{{ $visitas->total() }} registadas no sistema</p>
        </div>
        @can('create', App\Models\Visita::class)
        <a href="{{ route('visitas.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Nova Visita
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
        <form method="GET" action="{{ route('visitas.index') }}" class="relative">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso ou visitante..."
                   class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_1fr_100px_150px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso</span>
            <span>Visitante</span>
            <span>Data</span>
            <span>Horário</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($visitas as $visita)
            <div class="flex flex-col md:grid md:grid-cols-[1fr_1fr_100px_150px_90px] gap-2 md:gap-4 md:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <a href="{{ route('visitas.show', $visita) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                    {{ $visita->recluso->nome_completo }}
                </a>
                <span class="text-sm text-gray-600">{{ $visita->visitante->nome_completo }}</span>
                <span class="text-sm text-gray-500">{{ $visita->data_visita->format('d/m/Y') }}</span>
                <span class="text-sm text-gray-500">{{ substr($visita->hora_entrada, 0, 5) }}{{ $visita->hora_saida ? ' - ' . substr($visita->hora_saida, 0, 5) : '' }}</span>
                <div class="flex items-center gap-1.5 md:justify-end">
                    <a href="{{ route('visitas.show', $visita) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $visita)
                    <a href="{{ route('visitas.edit', $visita) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $visita)
                    <form method="POST" action="{{ route('visitas.destroy', $visita) }}" onsubmit="return confirm('Eliminar esta visita?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhuma visita encontrada.</div>
        @endforelse
    </div>

    @if ($visitas->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $visitas->links() }}
        </div>
    @endif
</div>
@endsection
