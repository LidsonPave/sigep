<div>
    <div class="flex items-center justify-between mb-1">
        <label class="block text-sm font-medium text-gray-700">Visitante *</label>
        <label class="flex items-center gap-1.5 text-xs text-gray-500 select-none cursor-pointer">
            <input type="checkbox" id="toggle-novo-visitante" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
                   {{ old('visitante_nome') ? 'checked' : '' }}>
            Novo visitante (não está na lista)
        </label>
    </div>

    <select name="visitante_id" id="visitante_id_select"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
            {{ old('visitante_nome') ? 'disabled' : '' }}>
        <option value="">Selecione</option>
        @foreach ($visitantes as $v)
            <option value="{{ $v->id }}" {{ old('visitante_id') == $v->id ? 'selected' : '' }}>
                {{ $v->nome_completo }} ({{ $v->documento }})
            </option>
        @endforeach
    </select>

    <div id="novo-visitante-campos" class="space-y-3 mt-3 {{ old('visitante_nome') ? '' : 'hidden' }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <input type="text" name="visitante_nome" value="{{ old('visitante_nome') }}" placeholder="Nome completo"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('visitante_nome')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <input type="text" name="visitante_documento" value="{{ old('visitante_documento') }}" placeholder="Documento (BI)"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('visitante_documento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <input type="text" name="visitante_contacto" value="{{ old('visitante_contacto') }}" placeholder="Contacto"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <div>
                <input type="text" name="visitante_parentesco" value="{{ old('visitante_parentesco') }}" placeholder="Parentesco"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
        </div>
    </div>
    @error('visitante_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<script>
(function () {
    const checkbox = document.getElementById('toggle-novo-visitante');
    const select = document.getElementById('visitante_id_select');
    const campos = document.getElementById('novo-visitante-campos');
    if (!checkbox || !select || !campos) return;

    checkbox.addEventListener('change', () => {
        const inputs = campos.querySelectorAll('input');
        if (checkbox.checked) {
            select.disabled = true;
            select.value = '';
            campos.classList.remove('hidden');
            inputs.forEach(i => i.disabled = false);
        } else {
            select.disabled = false;
            campos.classList.add('hidden');
            inputs.forEach(i => { i.disabled = true; i.value = ''; });
        }
    });
})();
</script>
