path = "database/seeders/DatabaseSeeder.php"
with open(path) as f:
    content = f.read()

content = content.replace(
    "use Illuminate\\Database\\Seeder;",
    "use Illuminate\\Database\\Seeder;"
)

if "RoleSeeder::class" not in content:
    content = content.replace(
        "public function run(): void\n    {",
        "public function run(): void\n    {\n        $this->call([\n            RoleSeeder::class,\n            SituacaoJuridicaSeeder::class,\n            AdminUserSeeder::class,\n        ]);"
    )
    with open(path, "w") as f:
        f.write(content)
    print("DatabaseSeeder atualizado.")
else:
    print("Ja estava registado.")
