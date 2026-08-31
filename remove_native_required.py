path = "resources/views/reclusos/partials/form.blade.php"
with open(path) as f:
    content = f.read()

old = '''                <select name="cela_id" @unless(isset($recluso)) required @endunless
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">'''

new = '''                <select name="cela_id"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Atributo 'required' nativo removido; validacao fica so no servidor.")
else:
    print("ATENCAO: padrao nao encontrado.")
