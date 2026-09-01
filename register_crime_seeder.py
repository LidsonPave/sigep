path = "database/seeders/DatabaseSeeder.php"
with open(path) as f:
    content = f.read()
if "CrimeSeeder::class" not in content:
    content = content.replace("BlocoCelaSeeder::class,", "BlocoCelaSeeder::class,\n            CrimeSeeder::class,")
    with open(path, "w") as f:
        f.write(content)
    print("Registado.")
else:
    print("Ja estava registado.")
