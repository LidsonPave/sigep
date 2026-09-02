path = "resources/views/configuracoes/index.blade.php"
with open(path) as f:
    content = f.read()

old = '''                <div class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Notificações de Alertas (Sistema)</p>
                        <p class="text-xs text-gray-500">Ativa/desativa notificações a nível institucional quando o módulo de Alertas estiver disponível.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                        <input type="checkbox" name="notificacoes_ativas" value="1" class="sr-only peer"
                               {{ old('notificacoes_ativas', $configuracao->notificacoes_ativas) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-brand-600 transition-colors"></div>
                        <div class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                    </label>
                </div>

                <div>'''

new = '''                <div>'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("OK: toggle removido")
else:
    print("ATENCAO: bloco de notificacoes nao encontrado tal como esperado")
