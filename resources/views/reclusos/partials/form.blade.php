@csrf
@if(isset($recluso)) @method('PUT') @endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- Coluna da fotografia --}}
    <div class="md:col-span-1">
        <label class="block text-sm font-medium text-gray-700 mb-2">Fotografia</label>
        <div class="flex flex-col items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl p-6">
            <div class="h-28 w-28 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                @if (isset($recluso) && $recluso->fotografia)
                    <img src="{{ Storage::url($recluso->fotografia) }}" class="js-preview-img h-full w-full object-cover">
                @else
                    <i data-lucide="user" class="js-preview-icon h-10 w-10 text-gray-400"></i>
                    <img src="" class="js-preview-img h-full w-full object-cover hidden">
                @endif
            </div>
            <label class="cursor-pointer text-sm text-brand-600 hover:text-brand-700 font-medium">
                Escolher foto
                <input type="file" name="fotografia" accept="image/*" class="hidden" onchange="previewFotoRecluso(this)">
            </label>
            <p class="text-xs text-gray-400 text-center">JPG ou PNG, até 2MB</p>
            <p id="erro-fotografia">@error('fotografia')<span class="text-xs text-red-600 block">{{ $message }}</span>@enderror</p>
        </div>
    </div>

    {{-- Coluna dos dados, organizada por grupos --}}
    <div class="md:col-span-2 space-y-6">

        {{-- IDENTIFICACAO --}}
        <div>
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Identificação</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo <span class="text-red-500">*</span></label>
                    <input type="text" name="nome_completo" value="{{ old('nome_completo', $recluso->nome_completo ?? '') }}" placeholder="Ex: Armando Júlio Cossa"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-nome_completo">@error('nome_completo')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">BI <span class="text-red-500">*</span></label>
                    <input type="text" name="bi" value="{{ old('bi', $recluso->bi ?? '') }}" placeholder="Nº do Bilhete de Identidade"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-bi">@error('bi')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento <span class="text-red-500">*</span></label>
                    <input type="date" name="data_nascimento" value="{{ old('data_nascimento', isset($recluso) ? $recluso->data_nascimento->format('Y-m-d') : '') }}"
                           class="data-pt-recluso w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-data_nascimento">@error('data_nascimento')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sexo <span class="text-red-500">*</span></label>
                    <select name="sexo" class="js-sexo-select w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
                            onchange="atualizarFiltroCelas(this.closest('form'))">
                        <option value="">Selecione</option>
                        @foreach (['Masculino', 'Feminino'] as $opcao)
                            <option value="{{ $opcao }}" {{ old('sexo', $recluso->sexo ?? '') === $opcao ? 'selected' : '' }}>{{ $opcao }}</option>
                        @endforeach
                    </select>
                    <p id="erro-sexo">@error('sexo')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nacionalidade <span class="text-red-500">*</span></label>
                    <input type="text" name="nacionalidade" value="{{ old('nacionalidade', $recluso->nacionalidade ?? '') }}" placeholder="Ex: Moçambicana"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-nacionalidade">@error('nacionalidade')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Pai</label>
                    <input type="text" name="nome_pai" value="{{ old('nome_pai', $recluso->nome_pai ?? '') }}" placeholder="Opcional"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Mãe</label>
                    <input type="text" name="nome_mae" value="{{ old('nome_mae', $recluso->nome_mae ?? '') }}" placeholder="Opcional"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contacto</label>
                    <input type="text" name="contacto" value="{{ old('contacto', $recluso->contacto ?? '') }}" placeholder="Opcional"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                </div>
            </div>
        </div>

        {{-- SITUACAO --}}
        <div class="pt-5 border-t border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Situação</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if (!isset($recluso))
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica Inicial <span class="text-red-500">*</span></label>
                    <select name="situacao_juridica_id" class="js-situacao-select w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
                            onchange="atualizarFiltroCelas(this.closest('form'))">
                        <option value="">Selecione</option>
                        @foreach ($situacoes as $situacao)
                            <option value="{{ $situacao->id }}" {{ old('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                                {{ $situacao->nome }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Um novo recluso entra sempre sob custódia. "Libertado" só é registado depois, via processo judicial.</p>
                    <p id="erro-situacao_juridica_id">@error('situacao_juridica_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica</label>
                    <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500">
                        {{ $recluso->situacaoJuridica?->nome }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Alterar apenas via Processo Judicial.</p>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Cela @unless(isset($recluso))<span class="text-red-500">*</span>@endunless
                    </label>
                    <select name="cela_id" class="js-cela-select w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
                            data-situacao-fixa="{{ $recluso->situacaoJuridica?->nome ?? '' }}">
                        <option value="">{{ isset($recluso) ? 'Sem cela (libertado / não internado)' : 'Selecione a cela' }}</option>
                        @foreach ($blocos as $bloco)
                            <optgroup label="Bloco {{ $bloco->nome }} — {{ $bloco->sexo }} · {{ $bloco->tipo_ocupacao }}" data-tipo="{{ $bloco->tipo_ocupacao }}" data-sexo="{{ $bloco->sexo }}">
                                @foreach ($bloco->celas as $cela)
                                    <option value="{{ $cela->id }}" {{ old('cela_id', $recluso->cela_id ?? '') == $cela->id ? 'selected' : '' }}>
                                        {{ $bloco->nome }}-{{ $cela->numero }} ({{ $cela->status }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @if (!isset($recluso))
                        <p class="text-xs text-gray-400 mt-1">Só mostra celas compatíveis com o sexo e a situação escolhidos acima.</p>
                    @endif
                    <p id="erro-cela_id">@error('cela_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>
            </div>
        </div>

        {{-- ENTRADA --}}
        <div class="pt-5 border-t border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Entrada</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data de Entrada <span class="text-red-500">*</span></label>
                    <input type="date" name="data_entrada" value="{{ old('data_entrada', isset($recluso) ? $recluso->data_entrada->format('Y-m-d') : now()->format('Y-m-d')) }}"
                           class="data-pt-recluso w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-data_entrada">@error('data_entrada')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>
            </div>
        </div>

        {{-- OBSERVACOES --}}
        <div class="pt-5 border-t border-gray-100">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Observações</h3>
            <textarea name="observacoes" rows="3" placeholder="Informações adicionais sobre o recluso (opcional)."
                      class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $recluso->observacoes ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="flex flex-col sm:flex-row gap-3 justify-end mt-6 pt-6 border-t border-gray-100">
    <button type="button" class="js-recluso-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition-colors min-h-[44px]">
        Cancelar
    </button>
    <button type="submit" class="js-recluso-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shadow-sm min-h-[44px]">
        <i data-lucide="save" class="h-4 w-4"></i>
        <span class="js-recluso-guardar-texto">Guardar</span>
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
function previewFotoRecluso(input) {
    const form = input.closest('form');
    if (!form) return;
    const img = form.querySelector('.js-preview-img');
    const icon = form.querySelector('.js-preview-icon');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            if (img) { img.src = e.target.result; img.classList.remove('hidden'); }
            if (icon) icon.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function atualizarFiltroCelas(form) {
    if (!form) return;
    const celaSelect = form.querySelector('.js-cela-select');
    if (!celaSelect) return;

    // Sexo e situacao sao criterios independentes (nao substituem um ao outro) - uma
    // cela so fica disponivel se bater certo com os DOIS ao mesmo tempo.
    const sexoSelect = form.querySelector('.js-sexo-select');
    const situacaoSelect = form.querySelector('.js-situacao-select');

    const sexoEscolhido = sexoSelect ? sexoSelect.value : '';
    // Em edicao nao ha select de situacao (fica fixa) - usa o valor gravado no proprio select de cela.
    const situacaoNome = situacaoSelect
        ? (situacaoSelect.options[situacaoSelect.selectedIndex]?.text?.trim() || '')
        : (celaSelect.dataset.situacaoFixa || '');

    const optgroups = celaSelect.querySelectorAll('optgroup');
    optgroups.forEach(og => {
        const tipo = og.getAttribute('data-tipo');
        const sexo = og.getAttribute('data-sexo');
        const compativelSituacao = !situacaoNome || tipo === situacaoNome;
        const compativelSexo = !sexoEscolhido || sexo === sexoEscolhido;
        const compativel = compativelSituacao && compativelSexo;
        og.hidden = !compativel;
        og.querySelectorAll('option').forEach(opt => { opt.disabled = !compativel; });
    });

    const selecionada = celaSelect.options[celaSelect.selectedIndex];
    if (selecionada && selecionada.disabled) {
        celaSelect.value = '';
    }
}

function inicializarFormRecluso(form) {
    if (!form) return;
    atualizarFiltroCelas(form);
    if (window.flatpickr) {
        flatpickr(form.querySelectorAll('.data-pt-recluso'), { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }

    form.addEventListener('submit', function () {
        const btn = form.querySelector('.js-recluso-guardar');
        const texto = form.querySelector('.js-recluso-guardar-texto');
        if (btn) btn.disabled = true;
        if (texto) texto.textContent = 'A guardar...';
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        if (form.querySelector('.js-situacao-select, .data-pt-recluso')) {
            inicializarFormRecluso(form);
        }
    });
});
</script>
