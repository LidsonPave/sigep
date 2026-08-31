path = "resources/views/reclusos/index.blade.php"
with open(path) as f:
    content = f.read()

old = '''                <div class="flex items-center gap-1 justify-end shrink-0">
                    <a href="{{ route('reclusos.show', $recluso) }}" class="h-8 w-8 flex items-center justify-center rounded-md text-gray-400 hover:text-brand-600 hover:bg-brand-50 transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-4 w-4"></i>
                    </a>
                    @can('update', $recluso)
                    <a href="{{ route('reclusos.edit', $recluso) }}" class="h-8 w-8 flex items-center justify-center rounded-md text-gray-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-4 w-4"></i>
                    </a>
                    @endcan
                    @can('delete', $recluso)
                    <form method="POST" action="{{ route('reclusos.destroy', $recluso) }}" onsubmit="return confirm('Tem a certeza que deseja eliminar este recluso? Esta ação pode ser revertida pelo Administrador.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-md text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                        </button>
                    </form>
                    @endcan
                </div>'''

new = '''                <div class="flex items-center gap-1.5 justify-end shrink-0">
                    <a href="{{ route('reclusos.show', $recluso) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $recluso)
                    <a href="{{ route('reclusos.edit', $recluso) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $recluso)
                    <form method="POST" action="{{ route('reclusos.destroy', $recluso) }}" onsubmit="return confirm('Tem a certeza que deseja eliminar este recluso? Esta ação pode ser revertida pelo Administrador.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Botoes de acao atualizados com sucesso.")
else:
    print("ATENCAO: padrao nao encontrado, nada alterado. Envia-me o conteudo atual para eu ajustar.")
