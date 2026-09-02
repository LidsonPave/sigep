@extends('layouts.app')

@section('title', 'Movimentações')
@section('page-title', 'Movimentações')
@section('breadcrumb', 'Dashboard / Movimentações')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Movimentações</h1>
            <p class="text-sm text-gray-500">{{ $movimentacoes->total() }} registadas no sistema</p>
        </div>
        @can('create', App\Models\Movimentacao::class)
        <a href="{{ route('movimentacoes.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Nova Movimentação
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
        <form method="GET" action="{{ route('movimentacoes.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="tipo" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os tipos</option>
                @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Transferência', 'Alteração Jurídica', 'Libertação', 'Outro'] as $tipoOpcao)
                    <option value="{{ $tipoOpcao }}" {{ request('tipo') === $tipoOpcao ? 'selected' : '' }}>{{ $tipoOpcao }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_150px_1fr_140px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso</span>
            <span>Tipo</span>
            <span>Descrição</span>
            <span>Data</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($movimentacoes as $mov)
            <div class="flex flex-col md:grid md:grid-cols-[1fr_150px_1fr_140px_90px] gap-2 md:gap-4 md:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <a href="{{ route('movimentacoes.show', $mov) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                    {{ $mov->recluso->nome_completo }}
                </a>
                <span class="inline-flex w-fit items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700">
                    {{ $mov->tipo }}
                </span>
                <span class="text-sm text-gray-600 truncate">{{ $mov->descricao }}</span>
                <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y H:i') }}</span>
                <div class="flex items-center gap-1.5 md:justify-end">
                    <a href="{{ route('movimentacoes.show', $mov) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $mov)
                    <a href="{{ route('movimentacoes.edit', $mov) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhuma movimentação encontrada.</div>
        @endforelse
    </div>

    @if ($movimentacoes->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $movimentacoes->links() }}
        </div>
    @endif
</div>
@endsection
