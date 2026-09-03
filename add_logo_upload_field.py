path = "resources/views/configuracoes/index.blade.php"
with open(path) as f:
    content = f.read()

old = '''                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Endereço</label>'''

new = '''                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logótipo da Instituição</label>
                    @if ($configuracao->logotipo)
                        <div class="flex items-center gap-3 mb-2">
                            <img src="{{ Storage::url($configuracao->logotipo) }}" class="h-14 w-14 rounded-lg object-contain border border-gray-200 bg-white p-1">
                            <span class="text-xs text-gray-500">Logótipo atual — escolhe um novo ficheiro para substituir.</span>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 mb-2">Ainda não foi configurado. Enquanto não existir, os relatórios PDF mostram só o nome da instituição em texto.</p>
                    @endif
                    <input type="file" name="logotipo" accept="image/*"
                           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:text-sm file:font-medium hover:file:bg-brand-100">
                    @error('logotipo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Endereço</label>'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("OK: campo de logotipo adicionado")
else:
    print("ATENCAO: padrao nao encontrado")
