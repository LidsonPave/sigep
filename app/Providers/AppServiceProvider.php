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

        // Consulta: os tres perfis podem ver dados dos modulos operacionais.
        Gate::define('consultar', function ($user) {
            return in_array($user->role?->nome, ['Administrador', 'Diretor', 'Agente Prisional'], true);
        });

        // Operar: criar/editar dados operacionais (Reclusos, Processos, Celas, Visitas, Movimentacoes).
        // Diretor nunca opera; Agente Prisional opera.
        Gate::define('operar', function ($user) {
            return in_array($user->role?->nome, ['Administrador', 'Agente Prisional'], true);
        });

        // Relatorios: Administrador e Diretor (consulta e geracao). Agente Prisional NAO tem acesso.
        Gate::define('ver-relatorios', function ($user) {
            return in_array($user->role?->nome, ['Administrador', 'Diretor'], true);
        });

        Gate::define('gerir-utilizadores', function ($user) {
            return $user->role?->nome === 'Administrador';
        });

        Gate::define('ver-auditoria', function ($user) {
            return $user->role?->nome === 'Administrador';
        });

        Gate::define('gerir-configuracoes', function ($user) {
            return $user->role?->nome === 'Administrador';
        });
    }
}
