<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Data Real de Início da Prisão Preventiva *</label>
    <input type="date" name="data_inicio" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
           value="{{ old('data_inicio', optional($prisaoPreventiva ?? null)->data_inicio?->format('Y-m-d')) }}">
    <p class="text-xs text-gray-400 mt-1">A data real da captura/detenção — não é a data de entrada no sistema nem a data de abertura do processo.</p>
    @error('data_inicio')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Enquadramento Especial (se aplicável)</label>
    @php $categoriaAtual = old('categoria_especial', optional($prisaoPreventiva ?? null)->categoria_especial ?? 'nenhuma'); @endphp
    <select name="categoria_especial" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        <option value="nenhuma" {{ $categoriaAtual === 'nenhuma' ? 'selected' : '' }}>Nenhum (prazo normal: 4 meses)</option>
        <option value="terrorismo_violenta_organizada" {{ $categoriaAtual === 'terrorismo_violenta_organizada' ? 'selected' : '' }}>Terrorismo / Criminalidade Violenta ou Organizada (6 meses)</option>
        <option value="pena_superior_8_anos" {{ $categoriaAtual === 'pena_superior_8_anos' ? 'selected' : '' }}>Pena máxima superior a 8 anos (6 meses)</option>
    </select>
    @error('categoria_especial')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-pt', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }
});
</script>
