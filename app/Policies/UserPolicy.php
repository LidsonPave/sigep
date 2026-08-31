<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->nome === 'Administrador';
    }

    public function view(User $user, User $model): bool
    {
        return $user->role?->nome === 'Administrador';
    }

    public function create(User $user): bool
    {
        return $user->role?->nome === 'Administrador';
    }

    public function update(User $user, User $model): bool
    {
        return $user->role?->nome === 'Administrador';
    }

    public function delete(User $user, User $model): bool
    {
        // RN05: eliminacao logica restrita ao Administrador, e nunca a si proprio.
        return $user->role?->nome === 'Administrador' && $user->id !== $model->id;
    }
}
