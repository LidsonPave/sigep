<?php

namespace App\Policies;

use App\Models\PrisaoPreventiva;
use App\Models\User;

class PrisaoPreventivaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, PrisaoPreventiva $prisaoPreventiva): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, PrisaoPreventiva $prisaoPreventiva): bool
    {
        return $user->can('operar');
    }

    // Sem metodo delete: dados de acompanhamento legal, sem rota de eliminacao (mesma cautela de movimentacoes).
}
