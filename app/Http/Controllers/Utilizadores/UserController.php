<?php

namespace App\Http\Controllers\Utilizadores;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('role')->orderBy('name')->paginate(15);

        return view('utilizadores.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        $roles = Role::orderBy('nome')->get();

        return view('utilizadores.create', compact('roles'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $dados = $request->validated();
        $dados['password'] = Hash::make($dados['password']);
        $dados['email_verified_at'] = now();

        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('utilizadores', 'public');
        } else {
            unset($dados['foto']);
        }

        $novoUtilizador = User::create($dados);

        \App\Support\Auditoria::registar('Criar Utilizador', 'users', $novoUtilizador->id, "Criou o utilizador {$novoUtilizador->name} ({$novoUtilizador->email}).");

        return redirect()->route('utilizadores.index')->with('success', 'Utilizador criado com sucesso.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $roles = Role::orderBy('nome')->get();

        return view('utilizadores.edit', compact('user', 'roles'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $dados = $request->validated();

        if (filled($dados['password'])) {
            $dados['password'] = Hash::make($dados['password']);
        } else {
            unset($dados['password']);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $dados['foto'] = $request->file('foto')->store('utilizadores', 'public');
        } else {
            unset($dados['foto']);
        }

        $user->update($dados);

        \App\Support\Auditoria::registar('Editar Utilizador', 'users', $user->id, "Atualizou o utilizador {$user->name} ({$user->email}).");

        return redirect()->route('utilizadores.index')->with('success', 'Utilizador atualizado com sucesso.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Não pode eliminar o seu próprio utilizador.');
        }

        $nomeUser = $user->name;
        $emailUser = $user->email;
        $user->delete();

        \App\Support\Auditoria::registar('Eliminar Utilizador', 'users', $user->id, "Eliminou o utilizador {$nomeUser} ({$emailUser}).");

        return redirect()->route('utilizadores.index')->with('success', 'Utilizador eliminado com sucesso.');
    }
}
