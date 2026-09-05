@extends('layouts.app')

@section('title', 'Reclusos')
@section('page-title', 'Reclusos')
@section('breadcrumb', 'Dashboard / Reclusos')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        @php
            $tituloCategoria = match ((string) request('situacao_juridica_id')) {
                '1' => 'Preventivos',
                '2' => 'Condenados',
                '3' => 'Libertados',
                default => null,
            };
        @endphp
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Reclusos{{ $tituloCategoria ? ' — ' . $tituloCategoria : '' }}</h1>
            <p class="text-sm text-gray-500">{{ $reclusos->total() }} registados{{ $tituloCategoria ? ' nesta categoria' : ' no sistema' }}</p>
        </div>
        @can('create', App\Models\Recluso::class)
        <a href="{{ route('reclusos.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Recluso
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
        <form method="GET" action="{{ route('reclusos.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome ou BI..."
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
            <button type="submit" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filtrar
            </button>
        </form>
    </div>

    {{-- Tabela em desktop / cartoes empilhados em mobile --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        {{-- Cabecalho so em desktop --}}
        <div class="hidden md:grid md:grid-cols-[auto_1fr_120px_140px_120px_100px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Foto</span>
            <span>Nome</span>
            <span>BI</span>
            <span>Situação</span>
            <span>Cela</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($reclusos as $recluso)
            <div class="flex md:grid md:grid-cols-[auto_1fr_120px_140px_120px_100px] gap-4 items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="shrink-0">
                    @if ($recluso->fotografia)
                        <img src="{{ Storage::url($recluso->fotografia) }}" alt="{{ $recluso->nome_completo }}" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-medium">
                            {{ strtoupper(substr($recluso->nome_completo, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="min-w-0 flex-1 md:flex-none">
                    <a href="{{ route('reclusos.show', $recluso) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600 truncate block">
                        {{ $recluso->nome_completo }}
                    </a>
                    <p class="text-xs text-gray-500 md:hidden">{{ $recluso->bi }}</p>
                </div>

                <span class="hidden md:block text-sm text-gray-600">{{ $recluso->bi }}</span>

                <span class="hidden md:inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium
                    {{ match($recluso->situacaoJuridica?->nome) {
                        'Preventivo' => 'bg-amber-50 text-amber-700',
                        'Condenado' => 'bg-red-50 text-red-700',
                        'Libertado' => 'bg-gray-100 text-gray-600',
                        default => 'bg-gray-100 text-gray-600',
                    } }}">
                    {{ $recluso->situacaoJuridica?->nome ?? '—' }}
                </span>

                <span class="hidden md:block text-sm text-gray-600">
                    {{ $recluso->cela ? $recluso->cela->bloco->nome . '-' . $recluso->cela->numero : '—' }}
                </span>

                <div class="flex items-center gap-1.5 justify-end shrink-0">
                    <a href="{{ route('reclusos.show', $recluso) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $recluso)
                    <a href="{{ route('reclusos.edit', $recluso) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $recluso)
                    <form method="POST" action="{{ route('reclusos.destroy', $recluso) }}" onsubmit="return confirm('Tem a certeza que deseja eliminar este recluso? Esta ação pode ser revertida pelo Administrador.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">
                Nenhum recluso encontrado.
            </div>
        @endforelse
    </div>

    @if ($reclusos->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $reclusos->links() }}
        </div>
    @endif
</div>
@endsection
