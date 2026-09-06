<div>
    <div class="flex items-center justify-between mb-1">
        <label class="block text-sm font-medium text-gray-700" id="crime-label">
            {{ $rotuloInicial ?? 'Acusação / Crime Imputado' }} *
        </label>
        <label class="flex items-center gap-1.5 text-xs text-gray-500 select-none cursor-pointer">
            <input type="checkbox" id="toggle-crime-outro" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
                   {{ old('crime_outro', $processo->crime_outro ?? null) ? 'checked' : '' }}>
            Não está na lista (especificar)
        </label>
    </div>

    <select name="crime_id" id="crime_id_select"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
            {{ old('crime_outro', $processo->crime_outro ?? null) ? 'disabled' : '' }}>
        <option value="">Selecione</option>
        @foreach ($crimes as $crime)
            <option value="{{ $crime->id }}" {{ old('crime_id', $processo->crime_id ?? '') == $crime->id ? 'selected' : '' }}>
                {{ $crime->nome }}
            </option>
        @endforeach
    </select>

    <input type="text" name="crime_outro" id="crime_outro_input"
           value="{{ old('crime_outro', $processo->crime_outro ?? '') }}"
           placeholder="Descreva o crime/acusação"
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm mt-2 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500 {{ old('crime_outro', $processo->crime_outro ?? null) ? '' : 'hidden' }}"
           {{ old('crime_outro', $processo->crime_outro ?? null) ? '' : 'disabled' }}>

    <p id="erro-crime_id">@error('crime_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
    <p id="erro-crime_outro">@error('crime_outro')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<script>
(function () {
    const checkbox = document.getElementById('toggle-crime-outro');
    const select = document.getElementById('crime_id_select');
    const input = document.getElementById('crime_outro_input');
    if (!checkbox || !select || !input) return;

    checkbox.addEventListener('change', () => {
        if (checkbox.checked) {
            select.disabled = true;
            select.value = '';
            input.disabled = false;
            input.classList.remove('hidden');
        } else {
            select.disabled = false;
            input.disabled = true;
            input.value = '';
            input.classList.add('hidden');
        }
    });
})();
</script>
