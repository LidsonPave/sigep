<?php

namespace App\Policies;

use App\Models\Movimentacao;
use App\Models\User;

class MovimentacaoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, Movimentacao $movimentacao): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, Movimentacao $movimentacao): bool
    {
        return $user->can('operar');
    }

    // Nao existe metodo delete: por decisao RN05, movimentacoes nunca sao eliminadas,
    // nem fisica nem logicamente, nem mesmo pelo Administrador. Nao ha rota de destroy.
}
