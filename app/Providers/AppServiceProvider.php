<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Administrador tem sempre acesso total a qualquer Gate/Policy do sistema.
        Gate::before(function ($user, string $ability) {
            return $user->role && $user->role->nome === 'Administrador' ? true : null;
        });

        // Gates transversais de perfil (Diretor = so consulta; Agente Prisional = operacao diaria).
        Gate::define('consultar', function ($user) {
            return in_array($user->role?->nome, ['Administrador', 'Diretor', 'Agente Prisional'], true);
        });

        Gate::define('operar', function ($user) {
            return in_array($user->role?->nome, ['Administrador', 'Agente Prisional'], true);
        });

        Gate::define('gerir-utilizadores', function ($user) {
            return $user->role?->nome === 'Administrador';
        });

        Gate::define('ver-auditoria', function ($user) {
            return $user->role?->nome === 'Administrador';
        });
    }
}
