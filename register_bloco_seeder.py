path = "database/seeders/DatabaseSeeder.php"
with open(path) as f:
    content = f.read()

if "BlocoCelaSeeder::class" not in content:
    content = content.replace(
        "AdminUserSeeder::class,",
        "AdminUserSeeder::class,\n            BlocoCelaSeeder::class,"
    )
    with open(path, "w") as f:
        f.write(content)
    print("DatabaseSeeder atualizado.")
else:
    print("Ja estava registado.")
