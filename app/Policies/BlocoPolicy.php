<?php

namespace App\Policies;

use App\Models\Bloco;
use App\Models\User;

class BlocoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, Bloco $bloco): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, Bloco $bloco): bool
    {
        return $user->can('operar');
    }

    public function delete(User $user, Bloco $bloco): bool
    {
        return false; // RN05: so o Administrador, via Gate::before.
    }
}
