<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visita;

class VisitaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, Visita $visita): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, Visita $visita): bool
    {
        return $user->can('operar');
    }

    public function delete(User $user, Visita $visita): bool
    {
        return false; // RN05: so o Administrador, via Gate::before.
    }
}
