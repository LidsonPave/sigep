<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('nome', 'Administrador')->first();

        if (! $adminRole) {
            $this->command->error('Role Administrador nao encontrada. Corra o RoleSeeder primeiro.');
            return;
        }

        $senha = config('sigep.admin_password');

        if (blank($senha) || strlen($senha) < 12) {
            $this->command->error('Defina SIGEP_ADMIN_PASSWORD no ficheiro .env (minimo 12 caracteres) e volte a correr o seeder.');
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@sigep.local'],
            [
                'name' => 'Administrador SIGEP',
                'password' => Hash::make($senha),
                'role_id' => $adminRole->id,
                'status' => 'ativo',
                'email_verified_at' => now(),
            ]
        );
    }
}
