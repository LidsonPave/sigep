@extends('layouts.app')

@section('title', 'Detalhe da Visita')
@section('page-title', 'Detalhe da Visita')
@section('breadcrumb', 'Dashboard / Visitas / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('visitas.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar à listagem
        </a>
        @can('update', $visita)
        <a href="{{ route('visitas.edit', $visita) }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center shadow-sm">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <dt class="text-gray-500">Recluso</dt>
                <dd class="text-gray-800 font-medium">
                    <a href="{{ route('reclusos.show', $visita->recluso) }}" class="hover:text-brand-600">{{ $visita->recluso->nome_completo }}</a>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Visitante</dt>
                <dd class="text-gray-800 font-medium">{{ $visita->visitante->nome_completo }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Documento do Visitante</dt>
                <dd class="text-gray-800">{{ $visita->visitante->documento }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Parentesco</dt>
                <dd class="text-gray-800">{{ $visita->visitante->parentesco ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Data</dt>
                <dd class="text-gray-800">{{ $visita->data_visita->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Horário</dt>
                <dd class="text-gray-800">{{ substr($visita->hora_entrada, 0, 5) }}{{ $visita->hora_saida ? ' - ' . substr($visita->hora_saida, 0, 5) : ' (em curso)' }}</dd>
            </div>
        </dl>

        @if ($visita->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $visita->observacoes }}</p>
        @endif
    </div>
</div>
@endsection
