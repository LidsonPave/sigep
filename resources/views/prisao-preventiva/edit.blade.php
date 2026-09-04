@extends('layouts.app')

@section('title', 'Editar Dados Iniciais')
@section('page-title', 'Editar Dados Iniciais')
@section('breadcrumb', 'Dashboard / Prisão Preventiva / Editar')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6 max-w-md mx-auto">
    <div class="mb-4 pb-4 border-b border-gray-100">
        <p class="text-xs text-gray-500">Processo</p>
        <p class="text-sm font-medium text-gray-800">{{ $prisaoPreventiva->processo->numero_processo }} — {{ $prisaoPreventiva->processo->recluso->nome_completo }}</p>
    </div>

    <form method="POST" action="{{ route('prisao-preventiva.update', $prisaoPreventiva) }}" class="space-y-4">
        @csrf @method('PUT')

        @include('prisao-preventiva.partials.campos')

        <p class="text-xs text-gray-400">Para corrigir a Dedução da Acusação, Notificação, Pronúncia, etc., usa "Registar Acontecimento" na página de detalhe.</p>

        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('prisao-preventiva.show', $prisaoPreventiva) }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Guardar
            </button>
        </div>
    </form>
</div>
@endsection
