<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Credenciais inválidas.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if ($user->status !== 'ativo') {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Esta conta está inativa. Contacte o Administrador.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        \App\Support\Auditoria::registar('Login', 'users', $user->id, "Iniciou sessão ({$user->name}).");

        $vencidos = app(\App\Services\PrisaoPreventivaCalculoService::class)
            ->todosComCalculo()
            ->where('calculo.estado', 'vencido')
            ->count();

        if ($vencidos > 0) {
            session()->flash('toast_alertas', "Existem {$vencidos} processo(s) com prazo de prisão preventiva vencido.");
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            \App\Support\Auditoria::registar('Logout', 'users', $user->id, "Terminou sessão ({$user->name}).");
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
