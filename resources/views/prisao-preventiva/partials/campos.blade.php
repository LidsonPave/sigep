<div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-800">
    Preenche apenas os campos correspondentes a acontecimentos que <strong>já ocorreram</strong>. Deixa os restantes em branco — o sistema calcula automaticamente a fase e o prazo aplicável a partir do que preencheres.
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Data de Início da Prisão Preventiva *</label>
        <input type="date" name="data_inicio" value="{{ old('data_inicio', optional($prisaoPreventiva ?? null)->data_inicio?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}"
               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        @error('data_inicio')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria Especial (nº 2 do art. 256.º)</label>
        <select name="categoria_especial" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @php $categoriaAtual = old('categoria_especial', optional($prisaoPreventiva ?? null)->categoria_especial ?? 'nenhuma'); @endphp
            <option value="nenhuma" {{ $categoriaAtual === 'nenhuma' ? 'selected' : '' }}>Nenhuma</option>
            <option value="terrorismo_violenta_organizada" {{ $categoriaAtual === 'terrorismo_violenta_organizada' ? 'selected' : '' }}>Terrorismo / Criminalidade Violenta ou Altamente Organizada</option>
            <option value="pena_superior_8_anos" {{ $categoriaAtual === 'pena_superior_8_anos' ? 'selected' : '' }}>Crime com pena máxima superior a 8 anos</option>
        </select>
        @error('categoria_especial')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div class="border-t border-gray-100 pt-4">
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Fase 1 → Fase 2 (Acusação)</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data de Dedução da Acusação</label>
            <input type="date" name="data_deducao_acusacao" value="{{ old('data_deducao_acusacao', optional($prisaoPreventiva ?? null)->data_deducao_acusacao?->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('data_deducao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data de Notificação da Acusação</label>
            <input type="date" name="data_notificacao_acusacao" value="{{ old('data_notificacao_acusacao', optional($prisaoPreventiva ?? null)->data_notificacao_acusacao?->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('data_notificacao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>
    <label class="flex items-center gap-2 mt-3 text-sm text-gray-600 select-none cursor-pointer w-fit">
        <input type="checkbox" name="ha_audiencia_preliminar" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
               {{ old('ha_audiencia_preliminar', optional($prisaoPreventiva ?? null)->ha_audiencia_preliminar ?? true) ? 'checked' : '' }}>
        Há lugar a audiência preliminar
    </label>
</div>

<div class="border-t border-gray-100 pt-4">
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Fase 2 → Fase 3 (Pronúncia)</p>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Data do Despacho de Pronúncia</label>
        <input type="date" name="data_despacho_pronuncia" value="{{ old('data_despacho_pronuncia', optional($prisaoPreventiva ?? null)->data_despacho_pronuncia?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}"
               class="w-full sm:w-1/2 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        <p class="text-xs text-gray-400 mt-1">A partir desta data, o sistema deixa de calcular um prazo legal (a lei não define um limite máximo nesta fase).</p>
        @error('data_despacho_pronuncia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div class="border-t border-gray-100 pt-4">
    <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
        <input type="checkbox" id="toggle-complexidade" name="excepcional_complexidade" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
               {{ old('excepcional_complexidade', optional($prisaoPreventiva ?? null)->excepcional_complexidade) ? 'checked' : '' }}>
        Excepcional complexidade declarada (nº 3 do art. 256.º — eleva o prazo para 12/16 meses)
    </label>
    <div id="campo-data-complexidade" class="mt-2 {{ old('excepcional_complexidade', optional($prisaoPreventiva ?? null)->excepcional_complexidade) ? '' : 'hidden' }}">
        <label class="block text-sm font-medium text-gray-700 mb-1">Data da Declaração de Excepcional Complexidade *</label>
        <input type="date" name="data_declaracao_complexidade" value="{{ old('data_declaracao_complexidade', optional($prisaoPreventiva ?? null)->data_declaracao_complexidade?->format('Y-m-d')) }}"
               max="{{ now()->format('Y-m-d') }}"
               class="w-full sm:w-1/2 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        @error('data_declaracao_complexidade')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div class="border-t border-gray-100 pt-4">
    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Após Condenação em 1ª Instância</p>
    <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
        <input type="checkbox" id="toggle-recurso" name="em_recurso" value="1" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
               {{ old('em_recurso', optional($prisaoPreventiva ?? null)->em_recurso) ? 'checked' : '' }}>
        Condenado em 1ª instância, processo em recurso
    </label>
    <div id="campos-recurso" class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2 {{ old('em_recurso', optional($prisaoPreventiva ?? null)->em_recurso) ? '' : 'hidden' }}">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data da Sentença de 1ª Instância *</label>
            <input type="date" name="data_sentenca_1a_instancia" value="{{ old('data_sentenca_1a_instancia', optional($prisaoPreventiva ?? null)->data_sentenca_1a_instancia?->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('data_sentenca_1a_instancia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pena Fixada (meses) *</label>
            <input type="number" min="1" name="pena_fixada_meses" value="{{ old('pena_fixada_meses', optional($prisaoPreventiva ?? null)->pena_fixada_meses) }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('pena_fixada_meses')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
    <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', optional($prisaoPreventiva ?? null)->observacoes) }}</textarea>
</div>

<script>
(function () {
    const toggleComplexidade = document.getElementById('toggle-complexidade');
    const campoComplexidade = document.getElementById('campo-data-complexidade');
    if (toggleComplexidade && campoComplexidade) {
        toggleComplexidade.addEventListener('change', () => campoComplexidade.classList.toggle('hidden', !toggleComplexidade.checked));
    }

    const toggleRecurso = document.getElementById('toggle-recurso');
    const camposRecurso = document.getElementById('campos-recurso');
    if (toggleRecurso && camposRecurso) {
        toggleRecurso.addEventListener('change', () => camposRecurso.classList.toggle('hidden', !toggleRecurso.checked));
    }
})();
</script>
