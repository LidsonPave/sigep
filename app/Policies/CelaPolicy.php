<?php

namespace App\Policies;

use App\Models\Cela;
use App\Models\User;

class CelaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, Cela $cela): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, Cela $cela): bool
    {
        return $user->can('operar');
    }

    public function delete(User $user, Cela $cela): bool
    {
        return false; // RN05: so o Administrador, via Gate::before.
    }
}
