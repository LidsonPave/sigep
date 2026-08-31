<?php

namespace App\Policies;

use App\Models\Recluso;
use App\Models\User;

class ReclusoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, Recluso $recluso): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, Recluso $recluso): bool
    {
        return $user->can('operar');
    }

    public function delete(User $user, Recluso $recluso): bool
    {
        // RN05: eliminacao logica restrita ao Administrador (via Gate::before).
        return false;
    }
}
