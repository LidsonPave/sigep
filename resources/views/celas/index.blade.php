@extends('layouts.app')

@section('title', 'Blocos e Celas')
@section('page-title', 'Blocos e Celas')
@section('breadcrumb', 'Dashboard / Celas')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Blocos e Celas</h1>
            <p class="text-sm text-gray-500">{{ $blocos->count() }} blocos, {{ $blocos->sum('celas_count') }} celas no total</p>
        </div>
        @can('create', App\Models\Bloco::class)
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('celas.celas.create') }}"
               class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors justify-center">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Nova Cela
            </a>
            <a href="{{ route('celas.blocos.create') }}"
               class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm justify-center">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Novo Bloco
            </a>
        </div>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 flex items-center gap-2">
            <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    @forelse ($blocos as $bloco)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex items-center justify-between px-4 sm:px-5 py-3.5 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg flex items-center justify-center {{ $bloco->tipo_ocupacao === 'Preventivo' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700' }}">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Bloco {{ $bloco->nome }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $bloco->tipo_ocupacao === 'Preventivo' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700' }}">
                            {{ $bloco->tipo_ocupacao }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    @can('update', $bloco)
                    <a href="{{ route('celas.blocos.edit', $bloco) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar bloco">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $bloco)
                    <form method="POST" action="{{ route('celas.blocos.destroy', $bloco) }}" onsubmit="return confirm('Eliminar este bloco?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar bloco">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse ($bloco->celas as $cela)
                    @php
                        $ocupacao = $cela->reclusos_count ?? 0;
                        $percentual = $cela->capacidade_maxima > 0 ? round(($ocupacao / $cela->capacidade_maxima) * 100) : 0;
                        $corBarra = $percentual >= 100 ? 'bg-red-500' : ($percentual >= 75 ? 'bg-amber-500' : 'bg-green-500');
                    @endphp
                    <div class="flex items-center gap-4 px-4 sm:px-5 py-3">
                        <div class="w-16 shrink-0 text-sm font-medium text-gray-700">{{ $bloco->nome }}-{{ $cela->numero }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                <span>{{ $ocupacao }}/{{ $cela->capacidade_maxima }} ocupação</span>
                                <span>{{ $cela->status }}</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $corBarra }} rounded-full" style="width: {{ min($percentual, 100) }}%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            @can('update', $cela)
                            <a href="{{ route('celas.celas.edit', $cela) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar cela">
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            </a>
                            @endcan
                            @can('delete', $cela)
                            <form method="POST" action="{{ route('celas.celas.destroy', $cela) }}" onsubmit="return confirm('Eliminar esta cela?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar cela">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <div class="px-4 sm:px-5 py-6 text-center text-sm text-gray-400">
                        Nenhuma cela cadastrada neste bloco ainda.
                    </div>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-12 text-center text-sm text-gray-500">
            Nenhum bloco cadastrado. Comece por criar um bloco.
        </div>
    @endforelse
</div>
@endsection
