<?php

namespace App\Providers;

use App\Services\PrisaoPreventivaCalculoService;
use App\Models\Configuracao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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

        // Alertas: calculados uma vez por pedido, disponiveis no cabecalho em todas as paginas.
        View::composer('components.header', function ($view) {
            $alertasCount = 0;
            $alertasVencidosCount = 0;
            $alertasRecentes = collect();

            if (Auth::check() && Gate::allows('consultar')) {
                $servico = app(PrisaoPreventivaCalculoService::class);
                $todos = $servico->todosComCalculo();
                $alertas = $todos->filter(fn ($pp) => in_array($pp->calculo['estado'], ['vencido', 'proximo', 'sem_prazo'], true));

                $alertasCount = $alertas->count();
                $alertasVencidosCount = $todos->where('calculo.estado', 'vencido')->count();
                $alertasRecentes = $alertas->take(5);
            }

            $view->with('alertasCount', $alertasCount);
            $view->with('alertasVencidosCount', $alertasVencidosCount);
            $view->with('alertasRecentes', $alertasRecentes);
        });

        // Logotipo institucional: disponivel na sidebar (paginas autenticadas) e no login.
        View::composer(['components.sidebar', 'auth.login'], function ($view) {
            $view->with('configuracaoInstituicao', Configuracao::atual());
        });
    }
}
