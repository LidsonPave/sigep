@csrf

<div class="space-y-6">
    {{-- IDENTIFICACAO --}}
    <div>
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Identificação</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recluso <span class="text-red-500">*</span></label>
                <select name="recluso_id" id="recluso_select"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach ($reclusos as $recluso)
                        <option value="{{ $recluso->id }}" data-situacao="{{ $recluso->situacaoJuridica?->nome }}" {{ old('recluso_id') == $recluso->id ? 'selected' : '' }}>
                            {{ $recluso->nome_completo }} ({{ $recluso->bi }}) — {{ $recluso->situacaoJuridica?->nome }}
                        </option>
                    @endforeach
                </select>
                @error('recluso_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                @include('processos.partials.campos-crime')
            </div>
        </div>
    </div>

    {{-- PROCESSO --}}
    <div class="pt-5 border-t border-gray-100">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Processo</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Número do Processo <span class="text-red-500">*</span></label>
                <input type="text" name="numero_processo" value="{{ old('numero_processo') }}" placeholder="Ex: 1001/2026"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('numero_processo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de Abertura <span class="text-red-500">*</span></label>
                <input type="date" name="data_abertura" value="{{ old('data_abertura') }}" class="data-pt-processo w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('data_abertura')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tribunal <span class="text-red-500">*</span></label>
                <input type="text" name="tribunal" value="{{ old('tribunal') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('tribunal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    {{-- OBSERVACOES --}}
    <div class="pt-5 border-t border-gray-100">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Observações</h3>
        <textarea name="observacoes" rows="4" placeholder="Informações adicionais sobre o processo (opcional)."
                  class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
    </div>
</div>

<div class="flex gap-3 justify-end pt-6 mt-2 border-t border-gray-100">
    <button type="button" id="processo-form-cancelar"
            class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
        Cancelar
    </button>
    <button type="submit" id="processo-form-guardar"
            class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
        <i data-lucide="save" class="h-4 w-4"></i>
        <span id="processo-form-guardar-texto">Guardar</span>
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
(function () {
    // Rotulo do crime conforme situacao do recluso escolhido (logica inalterada).
    const recluso = document.getElementById('recluso_select');
    const label = document.getElementById('crime-label');
    function atualizarRotuloCrime() {
        if (!recluso || !label) return;
        const situacao = recluso.options[recluso.selectedIndex]?.dataset?.situacao;
        label.textContent = (situacao === 'Condenado' ? 'Crime pelo qual foi Condenado' : 'Acusação / Crime Imputado') + ' *';
    }
    if (recluso) recluso.addEventListener('change', atualizarRotuloCrime);

    const form = document.getElementById('processo-form-cancelar')?.closest('form');
    const btnGuardar = document.getElementById('processo-form-guardar');

    // Cancelar: fecha o modal se existir, senao volta a listagem (funciona nos dois contextos).
    document.getElementById('processo-form-cancelar')?.addEventListener('click', function () {
        if (typeof window.fecharModalNovoProcesso === 'function') {
            window.fecharModalNovoProcesso();
        } else {
            window.location.href = '{{ route("processos.index") }}';
        }
    });

    // Estado de carregamento no Guardar, para impedir duplo clique.
    if (form && btnGuardar) {
        form.addEventListener('submit', function () {
            btnGuardar.disabled = true;
            const texto = document.getElementById('processo-form-guardar-texto');
            if (texto) texto.textContent = 'A guardar...';
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        atualizarRotuloCrime();
        if (window.flatpickr) {
            flatpickr('.data-pt-processo', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
        }
    });
})();
</script>
