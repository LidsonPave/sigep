path = "resources/views/reclusos/show.blade.php"
with open(path) as f:
    content = f.read()

old = '''        @can('update', $recluso)
        <a href="{{ route('reclusos.edit', $recluso) }}"
           class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan'''

new = '''        @can('update', $recluso)
        <a href="{{ route('reclusos.edit', $recluso) }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center shadow-sm">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Botao de editar do detalhe atualizado.")
else:
    print("Padrao nao encontrado no show.blade.php, sem alteracoes.")
