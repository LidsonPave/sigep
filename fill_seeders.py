import glob

files = {
    "database/seeders/RoleSeeder.php": '''<?php

namespace Database\\Seeders;

use App\\Models\\Role;
use Illuminate\\Database\\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nome' => 'Administrador', 'descricao' => 'Acesso total ao sistema, gestao de utilizadores e configuracoes'],
            ['nome' => 'Diretor', 'descricao' => 'Acesso de consulta a reclusos, processos, alertas e relatorios'],
            ['nome' => 'Agente Prisional', 'descricao' => 'Operacao diaria: reclusos, processos, celas, visitas, movimentacoes'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nome' => $role['nome']], $role);
        }
    }
}
''',

    "database/seeders/SituacaoJuridicaSeeder.php": '''<?php

namespace Database\\Seeders;

use App\\Models\\SituacaoJuridica;
use Illuminate\\Database\\Seeder;

class SituacaoJuridicaSeeder extends Seeder
{
    public function run(): void
    {
        $situacoes = [
            ['nome' => 'Preventivo', 'descricao' => 'Recluso em prisao preventiva, aguardando julgamento'],
            ['nome' => 'Condenado', 'descricao' => 'Recluso com sentenca condenatoria a cumprir pena'],
            ['nome' => 'Libertado', 'descricao' => 'Recluso libertado, ja nao internado na unidade'],
        ];

        foreach ($situacoes as $situacao) {
            SituacaoJuridica::firstOrCreate(['nome' => $situacao['nome']], $situacao);
        }
    }
}
''',

    "database/seeders/AdminUserSeeder.php": '''<?php

namespace Database\\Seeders;

use App\\Models\\Role;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('nome', 'Administrador')->first();

        if (! $adminRole) {
            $this->command->error('Role Administrador nao encontrada. Corra o RoleSeeder primeiro.');
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@sigep.local'],
            [
                'name' => 'Administrador SIGEP',
                'password' => Hash::make('sigep_admin_2026'),
                'role_id' => $adminRole->id,
                'status' => 'ativo',
                'email_verified_at' => now(),
            ]
        );
    }
}
''',
}

for path, content in files.items():
    matches = glob.glob(path) if "*" in path else [path]
    with open(path, "w") as f:
        f.write(content)
    print(f"OK: {path}")
