<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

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
