@extends('layouts.app')

@section('title', 'Editar Bloco')
@section('page-title', 'Editar Bloco')
@section('breadcrumb', 'Dashboard / Celas / Editar Bloco')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 max-w-lg">
    <form method="POST" action="{{ route('celas.blocos.update', $bloco) }}" class="space-y-4">
        @csrf @method('PUT')
        @include('celas.blocos._campos')
        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('celas.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Guardar
            </button>
        </div>
    </form>
</div>
@endsection
