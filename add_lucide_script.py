path = "resources/views/layouts/app.blade.php"
with open(path) as f:
    content = f.read()

marker = '<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>'
injection = marker + '''

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>'''

if "unpkg.com/lucide" not in content:
    content = content.replace(marker, injection)
    with open(path, "w") as f:
        f.write(content)
    print("Script Lucide inserido.")
else:
    print("Script Lucide já existia, nada alterado.")
