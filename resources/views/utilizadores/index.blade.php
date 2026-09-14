@extends('layouts.app')

@section('title', 'Utilizadores')
@section('page-title', 'Utilizadores')
@section('breadcrumb', 'Dashboard / Utilizadores')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Utilizadores</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $users->total() }} registado(s) no sistema</p>
        </div>
        @can('create', App\Models\User::class)
        <button type="button" id="btn-abrir-modal-user"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center min-h-[44px]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Utilizador
        </button>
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

    <div class="space-y-3 md:space-y-0 md:bg-white md:rounded-xl md:border md:border-gray-200 md:overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_1fr_130px_100px_100px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Nome</span>
            <span>E-mail</span>
            <span>Perfil</span>
            <span>Estado</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($users as $user)
            @php
                $corPerfil = match($user->role?->nome) {
                    'Administrador' => 'bg-indigo-50 text-indigo-700',
                    'Diretor' => 'bg-purple-50 text-purple-700',
                    'Agente Prisional' => 'bg-blue-50 text-blue-700',
                    default => 'bg-gray-100 text-gray-600',
                };
                $corEstado = $user->status === 'ativo' ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500';
            @endphp

            {{-- Cartao mobile --}}
            <div class="md:hidden bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    @if ($user->foto)
                        <img src="{{ Storage::url($user->foto) }}" class="h-10 w-10 rounded-full object-cover shrink-0">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-medium shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 mt-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $corPerfil }}">
                        {{ $user->role?->nome ?? '—' }}
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $corEstado }}">
                        {{ $user->status === 'ativo' ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <div class="flex items-center justify-end gap-2 mt-3 pt-3 border-t border-gray-50">
                    @can('update', $user)
                    <button type="button" class="js-btn-editar-user h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                            data-url="{{ route('utilizadores.editarModal', $user) }}" data-nome="{{ $user->name }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $user)
                    <form method="POST" action="{{ route('utilizadores.destroy', $user) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar este utilizador?">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>

            {{-- Linha desktop --}}
            <div class="hidden md:grid md:grid-cols-[1fr_1fr_130px_100px_100px] gap-4 items-center px-4 py-3.5 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="flex items-center gap-2.5 min-w-0">
                    @if ($user->foto)
                        <img src="{{ Storage::url($user->foto) }}" class="h-9 w-9 rounded-full object-cover shrink-0">
                    @else
                        <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-medium shrink-0">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <span class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</span>
                </div>
                <span class="text-sm text-gray-600 truncate">{{ $user->email }}</span>
                <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corPerfil }}">
                    {{ $user->role?->nome ?? '—' }}
                </span>
                <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corEstado }}">
                    {{ $user->status === 'ativo' ? 'Ativo' : 'Inativo' }}
                </span>
                <div class="flex items-center gap-2 justify-end shrink-0">
                    @can('update', $user)
                    <button type="button" class="js-btn-editar-user h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                            data-url="{{ route('utilizadores.editarModal', $user) }}" data-nome="{{ $user->name }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $user)
                    <form method="POST" action="{{ route('utilizadores.destroy', $user) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar este utilizador?">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500 bg-white rounded-xl border border-gray-200 md:border-0 md:bg-transparent">Nenhum utilizador encontrado.</div>
        @endforelse
    </div>

    @if ($users->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $users->links('pagination.sigep', ['itemLabel' => 'utilizadores']) }}
        </div>
    @endif
</div>

{{-- Modal: Novo Utilizador --}}
<div id="modal-novo-user" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Novo Utilizador</h2>
                <p class="text-xs text-gray-500 mt-0.5">Cria um acesso ao sistema com o perfil adequado.</p>
            </div>
            <button type="button" id="btn-fechar-modal-user" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('utilizadores.store') }}" enctype="multipart/form-data" id="form-novo-user" class="space-y-4">
                @csrf
                @include('utilizadores.partials.campos', ['user' => null])
                <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                    <button type="button" class="js-user-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                        Cancelar
                    </button>
                    <button type="submit" class="js-user-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                        <i data-lucide="save" class="h-4 w-4"></i> <span class="js-user-guardar-texto">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Utilizador --}}
<div id="modal-editar-user" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Utilizador</h2>
                <p id="editar-user-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-user" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-user-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-user');
        const modal = document.getElementById('modal-novo-user');
        const btnFechar = document.getElementById('btn-fechar-modal-user');
        const form = document.getElementById('form-novo-user');
        if (!btnAbrir || !modal || !form) return;

        let formTocado = false;
        form.addEventListener('input', () => { formTocado = true; });
        form.addEventListener('change', () => { formTocado = true; });

        function abrirModal() { modal.classList.remove('hidden'); formTocado = false; if (window.lucide) lucide.createIcons(); }
        async function fecharModal() {
            if (formTocado && !(await window.confirmarAcao('Tens a certeza que queres fechar? Os dados preenchidos serão perdidos.'))) return;
            modal.classList.add('hidden');
        }

        btnAbrir.addEventListener('click', abrirModal);
        btnFechar?.addEventListener('click', fecharModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) fecharModal();
            if (e.target.closest('.js-user-cancelar')) fecharModal();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.js-user-guardar');
            const texto = form.querySelector('.js-user-guardar-texto');
            if (btn) btn.disabled = true;
            if (texto) texto.textContent = 'A guardar...';
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('utilizadores.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    (function () {
        const modal = document.getElementById('modal-editar-user');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-user');
        const corpo = document.getElementById('editar-user-corpo');
        const subtitulo = document.getElementById('editar-user-subtitulo');
        if (!modal || !corpo) return;

        function fechar() {
            modal.classList.add('hidden');
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
        }

        async function abrir(url, nome) {
            modal.classList.remove('hidden');
            if (subtitulo) subtitulo.textContent = nome || '';
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
            try {
                const resp = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                corpo.innerHTML = await resp.text();
                if (window.lucide) lucide.createIcons();
            } catch (err) {
                corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
            }
        }

        btnFechar?.addEventListener('click', fechar);
        modal.addEventListener('click', function (e) { if (e.target === modal) fechar(); });

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-btn-editar-user');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-user .js-user-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-user-guardar');
            const btnTexto = form.querySelector('.js-user-guardar-texto');

            form.querySelectorAll('[id^="erro-"]').forEach(el => el.textContent = '');
            if (btnGuardar) btnGuardar.disabled = true;
            if (btnTexto) btnTexto.textContent = 'A guardar...';

            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.reload();
                    return;
                }
                if (resp.status === 422) {
                    const dados = await resp.json();
                    Object.keys(dados.errors || {}).forEach(function (campo) {
                        const el = form.querySelector('#erro-' + campo);
                        if (el) el.textContent = dados.errors[campo][0];
                    });
                    if (btnGuardar) btnGuardar.disabled = false;
                    if (btnTexto) btnTexto.textContent = 'Guardar';
                    return;
                }
                window.location.reload();
            } catch (err) {
                if (btnGuardar) btnGuardar.disabled = false;
                if (btnTexto) btnTexto.textContent = 'Guardar';
            }
        });
    })();
});
</script>
@endsection
