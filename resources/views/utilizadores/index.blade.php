@extends('layouts.app')

@section('title', 'Utilizadores')
@section('page-title', 'Utilizadores')
@section('breadcrumb', 'Dashboard / Utilizadores')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-lg font-semibold text-gray-800">Utilizadores</h1>
            <p class="text-sm text-gray-500">{{ $users->total() }} registados no sistema</p>
        </div>
        @can('create', App\Models\User::class)
        <a href="{{ route('utilizadores.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Utilizador
        </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 flex items-center gap-2">
            <i data-lucide="alert-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_1fr_140px_100px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Nome</span>
            <span>E-mail</span>
            <span>Perfil</span>
            <span>Estado</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($users as $user)
            <div class="flex flex-col md:grid md:grid-cols-[1fr_1fr_140px_100px_90px] gap-2 md:gap-4 md:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="flex items-center gap-2.5">
                    @if ($user->foto)
                        <img src="{{ Storage::url($user->foto) }}" class="h-8 w-8 rounded-full object-cover shrink-0">
                    @else
                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-medium shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-sm font-medium text-gray-800">{{ $user->name }}</span>
                </div>
                <span class="text-sm text-gray-600">{{ $user->email }}</span>
                <span class="text-sm text-gray-600">{{ $user->role?->nome ?? '—' }}</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium w-fit {{ $user->status === 'ativo' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $user->status === 'ativo' ? 'Ativo' : 'Inativo' }}
                </span>
                <div class="flex items-center gap-1.5 md:justify-end">
                    @can('update', $user)
                    <a href="{{ route('utilizadores.edit', $user) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                    @can('delete', $user)
                    <form method="POST" action="{{ route('utilizadores.destroy', $user) }}" onsubmit="return confirm('Eliminar este utilizador?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-7 w-7 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhum utilizador encontrado.</div>
        @endforelse
    </div>

    @if ($users->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
