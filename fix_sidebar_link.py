path = "resources/views/components/sidebar.blade.php"
with open(path) as f:
    content = f.read()

old = '''        <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-300 hover:bg-white/5 hover:text-white">
            <i data-lucide="users" class="h-[18px] w-[18px] shrink-0"></i>
            <span>Reclusos</span>
        </a>'''

new = '''        <a href="{{ route('reclusos.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ request()->routeIs('reclusos.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="users" class="h-[18px] w-[18px] shrink-0"></i>
            <span>Reclusos</span>
        </a>'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Link 'Reclusos' atualizado com sucesso.")
else:
    print("ATENCAO: padrao exato nao encontrado. Conteudo atual do bloco Reclusos para inspecao manual:")
    import re
    match = re.search(r'<a[^>]*>\s*<i data-lucide="users"[^>]*></i>\s*<span>Reclusos</span>\s*</a>', content, re.DOTALL)
    print(match.group(0) if match else "Nao encontrado nem com regex.")
