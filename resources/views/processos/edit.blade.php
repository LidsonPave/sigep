@extends('layouts.app')

@section('title', 'Editar Processo Judicial')
@section('page-title', 'Editar Processo Judicial')
@section('breadcrumb', 'Dashboard / Processos Judiciais / Editar')

@section('content')
<div class="fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Processo Judicial</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $processo->numero_processo }} — {{ $processo->recluso->nome_completo }}</p>
            </div>
            <a href="{{ route('processos.show', $processo) }}" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5"></i>
            </a>
        </div>

        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('processos.update', $processo) }}">
                @include('processos.partials.form-edicao')
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('.processo-form-cancelar-edicao')?.addEventListener('click', function () {
        window.location.href = '{{ route("processos.show", $processo) }}';
    });
});
</script>
@endsection
