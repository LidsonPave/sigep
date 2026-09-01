path = "resources/views/reclusos/partials/form.blade.php"
with open(path) as f:
    content = f.read()

# Marcar cada optgroup com o tipo_ocupacao do bloco, para o JS filtrar.
old_optgroup = '''                        <optgroup label="Bloco {{ $bloco->nome }}">'''
new_optgroup = '''                        <optgroup label="Bloco {{ $bloco->nome }} ({{ $bloco->tipo_ocupacao }})" data-tipo="{{ $bloco->tipo_ocupacao }}">'''

if old_optgroup in content:
    content = content.replace(old_optgroup, new_optgroup)
    print("OK: optgroup marcado com data-tipo")
else:
    print("ATENCAO: optgroup nao encontrado")

# So aplicar o JS de filtragem no cadastro (situacao_juridica_id existe so ali).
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
</script>'''

if old_script in content:
    content = content.replace(old_script, new_script)
    print("OK: script de filtragem adicionado")
else:
    print("ATENCAO: script antigo nao encontrado")

with open(path, "w") as f:
    f.write(content)
