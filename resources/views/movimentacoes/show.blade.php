@extends('layouts.app')

@section('title', 'Detalhe da Movimentação')
@section('page-title', 'Detalhe da Movimentação')
@section('breadcrumb', 'Dashboard / Movimentações / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('movimentacoes.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar à listagem
        </a>
        @can('update', $movimentacao)
        <a href="{{ route('movimentacoes.edit', $movimentacao) }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center shadow-sm">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start justify-between flex-wrap gap-3 mb-4">
            <div>
                <p class="text-xs text-gray-500">Recluso</p>
                <a href="{{ route('reclusos.show', $movimentacao->recluso) }}" class="text-lg font-semibold text-gray-800 hover:text-brand-600">
                    {{ $movimentacao->recluso->nome_completo }}
                </a>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                {{ $movimentacao->tipo }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div class="sm:col-span-2">
                <dt class="text-gray-500">Descrição</dt>
                <dd class="text-gray-800">{{ $movimentacao->descricao }}</dd>
            </div>
            @if ($movimentacao->origem)
            <div>
                <dt class="text-gray-500">Origem</dt>
                <dd class="text-gray-800">{{ $movimentacao->origem }}</dd>
            </div>
            @endif
            @if ($movimentacao->destino)
            <div>
                <dt class="text-gray-500">Destino</dt>
                <dd class="text-gray-800">{{ $movimentacao->destino }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-gray-500">Data/Hora</dt>
                <dd class="text-gray-800">{{ \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Registado por</dt>
                <dd class="text-gray-800">{{ $movimentacao->user->name ?? '—' }}</dd>
            </div>
        </dl>

        @if ($movimentacao->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $movimentacao->observacoes }}</p>
        @endif
    </div>
</div>
@endsection
