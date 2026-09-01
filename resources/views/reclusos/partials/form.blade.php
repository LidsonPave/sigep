@csrf
@if(isset($recluso)) @method('PUT') @endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Coluna da fotografia --}}
    <div class="md:col-span-1">
        <label class="block text-sm font-medium text-gray-700 mb-2">Fotografia</label>
        <div class="flex flex-col items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl p-6">
            <div id="preview-container" class="h-28 w-28 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                @if (isset($recluso) && $recluso->fotografia)
                    <img src="{{ Storage::url($recluso->fotografia) }}" id="preview-img" class="h-full w-full object-cover">
                @else
                    <i data-lucide="user" class="h-10 w-10 text-gray-400" id="preview-icon"></i>
                    <img src="" id="preview-img" class="h-full w-full object-cover hidden">
                @endif
            </div>
            <label class="cursor-pointer text-sm text-brand-600 hover:text-brand-700 font-medium">
                Escolher foto
                <input type="file" name="fotografia" accept="image/*" class="hidden" onchange="previewFoto(this)">
            </label>
            <p class="text-xs text-gray-400 text-center">JPG ou PNG, até 2MB</p>
            @error('fotografia')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- Coluna dos dados --}}
    <div class="md:col-span-2 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                <input type="text" name="nome_completo" value="{{ old('nome_completo', $recluso->nome_completo ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('nome_completo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">BI *</label>
                <input type="text" name="bi" value="{{ old('bi', $recluso->bi ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('bi')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento *</label>
                <input type="date" name="data_nascimento" value="{{ old('data_nascimento', isset($recluso) ? $recluso->data_nascimento->format('Y-m-d') : '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('data_nascimento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sexo *</label>
                <select name="sexo" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach (['Masculino', 'Feminino'] as $opcao)
                        <option value="{{ $opcao }}" {{ old('sexo', $recluso->sexo ?? '') === $opcao ? 'selected' : '' }}>{{ $opcao }}</option>
                    @endforeach
                </select>
                @error('sexo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nacionalidade *</label>
                <input type="text" name="nacionalidade" value="{{ old('nacionalidade', $recluso->nacionalidade ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('nacionalidade')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Pai</label>
                <input type="text" name="nome_pai" value="{{ old('nome_pai', $recluso->nome_pai ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Mãe</label>
                <input type="text" name="nome_mae" value="{{ old('nome_mae', $recluso->nome_mae ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contacto</label>
                <input type="text" name="contacto" value="{{ old('contacto', $recluso->contacto ?? '') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de Entrada *</label>
                <input type="date" name="data_entrada" value="{{ old('data_entrada', isset($recluso) ? $recluso->data_entrada->format('Y-m-d') : now()->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('data_entrada')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            @if (!isset($recluso))
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica Inicial *</label>
                <select name="situacao_juridica_id" id="situacao_juridica_id"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach ($situacoes as $situacao)
                        <option value="{{ $situacao->id }}" {{ old('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                            {{ $situacao->nome }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Um novo recluso entra sempre sob custódia. "Libertado" só é registado depois, via processo judicial.</p>
                @error('situacao_juridica_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            @else
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica</label>
                <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500">
                    {{ $recluso->situacaoJuridica?->nome }} <span class="text-xs">(alterar apenas via Processo Judicial)</span>
                </div>
            </div>
            @endif

            <div id="cela-field">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cela @unless(isset($recluso))<span class="text-red-500">*</span>@endunless
                </label>
                <select name="cela_id"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">{{ isset($recluso) ? 'Sem cela (libertado / não internado)' : 'Selecione a cela' }}</option>
                    @foreach ($blocos as $bloco)
                        <optgroup label="Bloco {{ $bloco->nome }} ({{ $bloco->tipo_ocupacao }})" data-tipo="{{ $bloco->tipo_ocupacao }}">
                            @foreach ($bloco->celas as $cela)
                                <option value="{{ $cela->id }}" {{ old('cela_id', $recluso->cela_id ?? '') == $cela->id ? 'selected' : '' }}>
                                    {{ $bloco->nome }}-{{ $cela->numero }} ({{ $cela->status }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @if (!isset($recluso))
                    <p class="text-xs text-gray-400 mt-1">Obrigatória: um novo recluso entra sempre sob custódia numa cela.</p>
                @endif
                @error('cela_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea name="observacoes" rows="3"
                      class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $recluso->observacoes ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="flex flex-col sm:flex-row gap-3 justify-end mt-6 pt-6 border-t border-gray-100">
    <a href="{{ isset($recluso) ? route('reclusos.show', $recluso) : route('reclusos.index') }}"
       class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
        Cancelar
    </a>
    <button type="submit"
            class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shadow-sm">
        <i data-lucide="save" class="h-4 w-4"></i>
        Guardar
    </button>
</div>

<script>
function previewFoto(input) {
    const img = document.getElementById('preview-img');
    const icon = document.getElementById('preview-icon');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (icon) icon.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Decisao D: filtrar celas disponiveis conforme a situacao juridica escolhida (so no cadastro).
function filtrarCelasPorSituacao() {
    const situacaoSelect = document.getElementById('situacao_juridica_id');
    const celaSelect = document.querySelector('select[name="cela_id"]');
    if (!situacaoSelect || !celaSelect) return;

    const situacaoNome = situacaoSelect.options[situacaoSelect.selectedIndex]?.text?.trim();
    const optgroups = celaSelect.querySelectorAll('optgroup');

    optgroups.forEach(og => {
        const tipo = og.getAttribute('data-tipo');
        const compativel = !situacaoNome || tipo === situacaoNome;
        og.hidden = !compativel;
        og.querySelectorAll('option').forEach(opt => { opt.disabled = !compativel; });
    });

    const selecionada = celaSelect.options[celaSelect.selectedIndex];
    if (selecionada && selecionada.disabled) {
        celaSelect.value = '';
    }
}

const situacaoSelectEl = document.getElementById('situacao_juridica_id');
if (situacaoSelectEl) {
    situacaoSelectEl.addEventListener('change', filtrarCelasPorSituacao);
    document.addEventListener('DOMContentLoaded', filtrarCelasPorSituacao);
}
</script>
