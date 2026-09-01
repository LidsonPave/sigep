<?php

namespace App\Policies;

use App\Models\ProcessoJudicial;
use App\Models\User;

class ProcessoJudicialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('consultar');
    }

    public function view(User $user, ProcessoJudicial $processo): bool
    {
        return $user->can('consultar');
    }

    public function create(User $user): bool
    {
        return $user->can('operar');
    }

    public function update(User $user, ProcessoJudicial $processo): bool
    {
        return $user->can('operar');
    }

    public function alterarSituacao(User $user, ProcessoJudicial $processo): bool
    {
        return $user->can('operar');
    }

    public function delete(User $user, ProcessoJudicial $processo): bool
    {
        return false; // RN05: so o Administrador, via Gate::before.
    }
}
