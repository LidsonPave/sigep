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
