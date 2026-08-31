path = "database/seeders/DatabaseSeeder.php"
with open(path) as f:
    content = f.read()

old_block = """        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
"""

if old_block in content:
    content = content.replace(old_block, "")
    # também remover o import de User, se ficou sem uso
    if "User::" not in content:
        content = content.replace("use App\\Models\\User;\n", "")
    with open(path, "w") as f:
        f.write(content)
    print("Bloco de teste removido.")
else:
    print("Bloco não encontrado tal como esperado — a mostrar conteúdo atual para inspeção manual:")
    print(content)
