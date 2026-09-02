path = "resources/views/components/sidebar.blade.php"
with open(path) as f:
    content = f.read()

old = '''        <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-md text-gray-300 hover:bg-white/5 hover:text-white">
            <i data-lucide="users-round" class="h-[18px] w-[18px] shrink-0"></i>
            <span>Visitas</span>
        </a>'''

new = '''        <a href="{{ route('visitas.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ request()->routeIs('visitas.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="users-round" class="h-[18px] w-[18px] shrink-0"></i>
            <span>Visitas</span>
        </a>'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Link corrigido.")
else:
    print("ATENCAO: padrao nao encontrado.")
