@extends('layouts.app')

@section('title', 'Novo Processo Judicial')
@section('page-title', 'Novo Processo Judicial')
@section('breadcrumb', 'Dashboard / Processos Judiciais / Novo')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 max-w-2xl">
    <form method="POST" action="{{ route('processos.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Recluso *</label>
            <select name="recluso_id" id="recluso_select"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Selecione</option>
                @foreach ($reclusos as $recluso)
                    <option value="{{ $recluso->id }}" data-situacao="{{ $recluso->situacaoJuridica?->nome }}" {{ old('recluso_id') == $recluso->id ? 'selected' : '' }}>
                        {{ $recluso->nome_completo }} ({{ $recluso->bi }}) — {{ $recluso->situacaoJuridica?->nome }}
                    </option>
                @endforeach
            </select>
            @error('recluso_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        @include('processos.partials.campos-crime')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Número do Processo *</label>
                <input type="text" name="numero_processo" value="{{ old('numero_processo') }}" placeholder="Ex: 1001/2026"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('numero_processo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de Abertura *</label>
                <input type="date" name="data_abertura" value="{{ old('data_abertura') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('data_abertura')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tribunal *</label>
            <input type="text" name="tribunal" value="{{ old('tribunal') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('tribunal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
        </div>

        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('processos.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Guardar
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    const recluso = document.getElementById('recluso_select');
    const label = document.getElementById('crime-label');
    if (!recluso || !label) return;

    function atualizarRotulo() {
        const situacao = recluso.options[recluso.selectedIndex]?.dataset?.situacao;
        label.textContent = (situacao === 'Condenado' ? 'Crime pelo qual foi Condenado' : 'Acusação / Crime Imputado') + ' *';
    }
    recluso.addEventListener('change', atualizarRotulo);
    document.addEventListener('DOMContentLoaded', atualizarRotulo);
})();
</script>
@endsection
