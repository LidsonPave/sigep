@extends('layouts.app')

@section('title', 'Processos Judiciais')
@section('page-title', 'Processos Judiciais')
@section('breadcrumb', 'Dashboard / Processos Judiciais')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Processos Judiciais</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $processos->total() }} processo(s) registado(s) no sistema</p>
        </div>
        @can('create', App\Models\ProcessoJudicial::class)
        <button type="button" id="btn-abrir-modal-processo"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center min-h-[44px]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Processo
        </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('processos.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por número de processo ou nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="situacao_juridica_id" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todas as situações</option>
                @foreach ($situacoes as $situacao)
                    <option value="{{ $situacao->id }}" {{ request('situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                        {{ $situacao->nome }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtros
            </button>
        </form>
    </div>

    <div class="space-y-3 md:space-y-0 md:bg-white md:rounded-xl md:border md:border-gray-200 md:overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[130px_1fr_1fr_110px_100px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Nº Processo</span>
            <span>Recluso</span>
            <span>Crime / Acusação</span>
            <span>Data Abertura</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($processos as $processo)
            @php
                $corPPBadge = isset($processo->calculoPP) ? match($processo->calculoPP['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-orange-50 text-orange-700',
                    'sem_prazo' => 'bg-amber-50 text-amber-700',
                    'dentro_prazo' => 'bg-green-50 text-green-700',
                    default => 'bg-gray-100 text-gray-600',
                } : null;
            @endphp

            {{-- Cartao mobile --}}
            <div class="md:hidden bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <a href="{{ route('processos.show', $processo) }}" class="text-sm font-semibold text-gray-800 hover:text-brand-600">
                            {{ $processo->numero_processo }}
                        </a>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $processo->recluso->nome_completo }}</p>
                    </div>
                    @if ($corPPBadge)
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium {{ $corPPBadge }}">
                            <i data-lucide="timer" class="h-2.5 w-2.5"></i>
                            {{ $processo->calculoPP['estadoLabel'] }}
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 mt-2">{{ $processo->crime_descricao }}</p>
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                    <span class="text-xs text-gray-400">{{ $processo->data_abertura->format('d/m/Y') }}</span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('processos.show', $processo) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                            <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </a>
                        @can('update', $processo)
                        <button type="button"
                                class="js-btn-editar-processo h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                                data-url="{{ route('processos.editarModal', $processo) }}"
                                data-nome="{{ $processo->numero_processo }} — {{ $processo->recluso->nome_completo }}">
                            <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                        @endcan
                        @can('delete', $processo)
                        <form method="POST" action="{{ route('processos.destroy', $processo) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar este processo?">
                            @csrf @method('DELETE')
                            <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Linha desktop --}}
            <div class="hidden md:grid md:grid-cols-[130px_1fr_1fr_110px_100px] gap-4 items-center px-4 py-3.5 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div>
                    <a href="{{ route('processos.show', $processo) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                        {{ $processo->numero_processo }}
                    </a>
                    @if ($corPPBadge)
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium {{ $corPPBadge }}">
                                <i data-lucide="timer" class="h-2.5 w-2.5"></i>
                                {{ $processo->calculoPP['estadoLabel'] }}
                            </span>
                        </div>
                    @endif
                </div>
                <span class="text-sm text-gray-600">{{ $processo->recluso->nome_completo }}</span>
                <span class="text-sm text-gray-600 truncate">{{ $processo->crime_descricao }}</span>
                <span class="text-sm text-gray-500">{{ $processo->data_abertura->format('d/m/Y') }}</span>
                <div class="flex items-center gap-2 justify-end">
                    <a href="{{ route('processos.show', $processo) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </a>
                    @can('update', $processo)
                    <button type="button"
                            class="js-btn-editar-processo h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                            data-url="{{ route('processos.editarModal', $processo) }}"
                            data-nome="{{ $processo->numero_processo }} — {{ $processo->recluso->nome_completo }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $processo)
                    <form method="POST" action="{{ route('processos.destroy', $processo) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar este processo?">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500 bg-white rounded-xl border border-gray-200 md:border-0 md:bg-transparent">Nenhum processo judicial encontrado.</div>
        @endforelse
    </div>

    @if ($processos->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $processos->links('pagination.sigep', ['itemLabel' => 'processos']) }}
        </div>
    @endif
</div>

{{-- Modal: Novo Processo Judicial --}}
<div id="modal-novo-processo" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Novo Processo Judicial</h2>
                <p class="text-xs text-gray-500 mt-0.5">Registe os dados do processo judicial e associe-o ao respetivo recluso.</p>
            </div>
            <button type="button" id="btn-fechar-modal-processo" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('processos.store') }}" id="form-novo-processo">
                @include('processos.partials.form-criacao')
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Processo Judicial --}}
<div id="modal-editar-processo" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Processo Judicial</h2>
                <p id="editar-processo-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-processo-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-processo');
        const modal = document.getElementById('modal-novo-processo');
        const btnFechar = document.getElementById('btn-fechar-modal-processo');
        const form = document.getElementById('form-novo-processo');
        if (!btnAbrir || !modal || !form) return;

        let formTocado = false;
        form.addEventListener('input', () => { formTocado = true; });
        form.addEventListener('change', () => { formTocado = true; });

        function abrirModal() {
            modal.classList.remove('hidden');
            formTocado = false;
        }
        function fecharModalDireto() {
            modal.classList.add('hidden');
        }
        window.fecharModalNovoProcesso = fecharModalDireto;

        btnAbrir.addEventListener('click', abrirModal);
        btnFechar.addEventListener('click', async function () {
            if (formTocado && !(await window.confirmarAcao('Tens a certeza que queres fechar? Os dados preenchidos serão perdidos.'))) return;
            fecharModalDireto();
        });
        modal.addEventListener('click', async function (e) {
            if (e.target !== modal) return;
            if (formTocado && !(await window.confirmarAcao('Tens a certeza que queres fechar? Os dados preenchidos serão perdidos.'))) return;
            fecharModalDireto();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('processos.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    (function () {
        const modal = document.getElementById('modal-editar-processo');
        const btnFechar = document.getElementById('btn-fechar-modal-editar');
        const corpo = document.getElementById('editar-processo-corpo');
        const subtitulo = document.getElementById('editar-processo-subtitulo');
        if (!modal || !corpo) return;

        function fecharModalEditar() {
            modal.classList.add('hidden');
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
        }

        async function abrirModalEditar(url, nome) {
            modal.classList.remove('hidden');
            if (subtitulo) subtitulo.textContent = nome || '';
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
            try {
                const resp = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                corpo.innerHTML = await resp.text();
                if (window.lucide) lucide.createIcons();
                if (window.flatpickr) {
                    flatpickr(corpo.querySelectorAll('.data-pt-processo'), { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
                }
            } catch (err) {
                corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
            }
        }

        btnFechar?.addEventListener('click', fecharModalEditar);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) fecharModalEditar();
        });

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-btn-editar-processo');
            if (!btn) return;
            e.preventDefault();
            abrirModalEditar(btn.dataset.url, btn.dataset.nome);
        });

        corpo.addEventListener('click', function (e) {
            if (e.target.closest('.processo-form-cancelar-edicao')) fecharModalEditar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.processo-form-guardar-edicao');
            const btnTexto = form.querySelector('.processo-form-guardar-edicao-texto');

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
