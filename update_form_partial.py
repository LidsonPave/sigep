path = "resources/views/reclusos/partials/form.blade.php"
with open(path) as f:
    content = f.read()

old_situacao_select = '''            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Situação Jurídica Inicial *</label>
                <select name="situacao_juridica_id" id="situacao_juridica_id" onchange="toggleCela()"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach ($situacoes as $situacao)
                        <option value="{{ $situacao->id }}" data-nome="{{ $situacao->nome }}" {{ old('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                            {{ $situacao->nome }}
                        </option>
                    @endforeach
                </select>
                @error('situacao_juridica_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>'''

new_situacao_select = '''            <div>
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
            </div>'''

old_cela_select = '''            <div id="cela-field">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cela <span id="cela-obrigatoria" class="text-red-500">*</span>
                </label>
                <select name="cela_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Sem cela (libertado / não internado)</option>
                    @foreach ($blocos as $bloco)
                        <optgroup label="Bloco {{ $bloco->nome }}">
                            @foreach ($bloco->celas as $cela)
                                <option value="{{ $cela->id }}" {{ old('cela_id', $recluso->cela_id ?? '') == $cela->id ? 'selected' : '' }}>
                                    {{ $bloco->nome }}-{{ $cela->numero }} ({{ $cela->status }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('cela_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>'''

new_cela_select = '''            <div id="cela-field">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Cela @unless(isset($recluso))<span class="text-red-500">*</span>@endunless
                </label>
                <select name="cela_id" @unless(isset($recluso)) required @endunless
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">{{ isset($recluso) ? 'Sem cela (libertado / não internado)' : 'Selecione a cela' }}</option>
                    @foreach ($blocos as $bloco)
                        <optgroup label="Bloco {{ $bloco->nome }}">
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
            </div>'''

old_script = '''<script>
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

function toggleCela() {
    const select = document.getElementById('situacao_juridica_id');
    if (!select) return;
    const nome = select.options[select.selectedIndex]?.dataset?.nome;
    const asterisco = document.getElementById('cela-obrigatoria');
    if (asterisco) asterisco.style.display = (nome && nome !== 'Libertado') ? 'inline' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleCela);
</script>'''

new_script = '''<script>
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
</script>'''

replacements = [
    (old_situacao_select, new_situacao_select, "select de situacao"),
    (old_cela_select, new_cela_select, "select de cela"),
    (old_script, new_script, "script (remocao do toggleCela)"),
]

for old, new, label in replacements:
    if old in content:
        content = content.replace(old, new)
        print(f"OK: {label}")
    else:
        print(f"ATENCAO: padrao nao encontrado para: {label}")

with open(path, "w") as f:
    f.write(content)
