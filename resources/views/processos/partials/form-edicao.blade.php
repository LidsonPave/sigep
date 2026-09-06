@csrf
@method('PUT')

<div class="space-y-6">
    {{-- IDENTIFICACAO --}}
    <div>
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Identificação</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Recluso</label>
                <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500">
                    {{ $processo->recluso->nome_completo }} ({{ $processo->recluso->bi }}) — {{ $processo->situacaoJuridica?->nome }}
                </div>
                <p class="text-xs text-gray-400 mt-1">Não é possível alterar o recluso associado a um processo já existente.</p>
            </div>
            <div>
                @php $rotuloInicial = $processo->rotulo_crime; @endphp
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
                <input type="text" name="numero_processo" value="{{ old('numero_processo', $processo->numero_processo) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p id="erro-numero_processo">@error('numero_processo')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de Abertura <span class="text-red-500">*</span></label>
                <input type="date" name="data_abertura" value="{{ old('data_abertura', $processo->data_abertura->format('Y-m-d')) }}" class="data-pt-processo w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p id="erro-data_abertura">@error('data_abertura')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tribunal <span class="text-red-500">*</span></label>
                <input type="text" name="tribunal" value="{{ old('tribunal', $processo->tribunal) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p id="erro-tribunal">@error('tribunal')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
            </div>
        </div>
    </div>

    {{-- OBSERVACOES --}}
    <div class="pt-5 border-t border-gray-100">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Observações</h3>
        <textarea name="observacoes" rows="4" placeholder="Informações adicionais sobre o processo (opcional)."
                  class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $processo->observacoes) }}</textarea>
    </div>
</div>

<div class="flex gap-3 justify-end pt-6 mt-2 border-t border-gray-100">
    <button type="button" class="processo-form-cancelar-edicao inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
        Cancelar
    </button>
    <button type="submit" class="processo-form-guardar-edicao inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
        <i data-lucide="save" class="h-4 w-4"></i>
        <span class="processo-form-guardar-edicao-texto">Guardar</span>
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-pt-processo', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }
    if (window.lucide) lucide.createIcons();
});
</script>
