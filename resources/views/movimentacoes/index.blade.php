@extends('layouts.app')

@section('title', 'Movimentações')
@section('page-title', 'Movimentações')
@section('breadcrumb', 'Dashboard / Movimentações')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Movimentações</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $movimentacoes->total() }} registo(s) no histórico</p>
        </div>
        @can('create', App\Models\Movimentacao::class)
        <button type="button" id="btn-abrir-modal-mov"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center min-h-[44px]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Nova Movimentação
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
        <form method="GET" action="{{ route('movimentacoes.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso..."
                       class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <select name="tipo" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os tipos</option>
                @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Transferência', 'Alteração Jurídica', 'Libertação', 'Outro'] as $tipoOpcao)
                    <option value="{{ $tipoOpcao }}" {{ request('tipo') === $tipoOpcao ? 'selected' : '' }}>{{ $tipoOpcao }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-2 sm:p-3">
        <h2 class="text-xs font-semibold text-gray-500 uppercase tracking-wide px-2 sm:px-3 pt-2 pb-1 flex items-center gap-2">
            <i data-lucide="history" class="h-3.5 w-3.5"></i>
            Histórico de Movimentações
        </h2>

        @forelse ($movimentacoes as $mov)
            @php
                $corPonto = match($mov->tipo) {
                    'Entrada' => 'bg-green-500',
                    'Saída Temporária' => 'bg-amber-500',
                    'Regresso de Saída' => 'bg-blue-500',
                    'Transferência Interna', 'Transferência' => 'bg-indigo-500',
                    'Alteração Jurídica' => 'bg-purple-500',
                    'Libertação' => 'bg-gray-700',
                    default => 'bg-gray-400',
                };
                $corBadge = match($mov->tipo) {
                    'Entrada' => 'bg-green-50 text-green-700',
                    'Saída Temporária' => 'bg-amber-50 text-amber-700',
                    'Regresso de Saída' => 'bg-blue-50 text-blue-700',
                    'Transferência Interna', 'Transferência' => 'bg-indigo-50 text-indigo-700',
                    'Alteração Jurídica' => 'bg-purple-50 text-purple-700',
                    'Libertação' => 'bg-gray-100 text-gray-700',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <div class="flex gap-3 px-2 sm:px-3 py-3">
                <div class="flex flex-col items-center shrink-0 pt-1.5">
                    <div class="h-2.5 w-2.5 rounded-full {{ $corPonto }} shrink-0"></div>
                    @if (! $loop->last)
                        <div class="w-px flex-1 bg-gray-200 mt-1" style="min-height: 1.5rem;"></div>
                    @endif
                </div>
                <div class="flex-1 min-w-0 pb-1">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0 flex items-center gap-2 flex-wrap">
                            <a href="{{ route('movimentacoes.show', $mov) }}" class="text-sm font-semibold text-gray-900 hover:text-brand-600">
                                {{ $mov->recluso?->nome_completo ?? 'Recluso removido' }}
                            </a>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $corBadge }}">
                                {{ $mov->tipo }}
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('movimentacoes.show', $mov) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                                <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                            </a>
                            @can('update', $mov)
                            <button type="button" class="js-btn-editar-mov h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                                    data-url="{{ route('movimentacoes.editarModal', $mov) }}" data-nome="{{ $mov->recluso?->nome_completo ?? 'Recluso removido' }}">
                                <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                            </button>
                            @endcan
                        </div>
                    </div>
                    @if ($mov->origem || $mov->destino)
                        <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5">
                            <span>{{ $mov->origem ?: '—' }}</span>
                            <i data-lucide="arrow-right" class="h-3 w-3 text-gray-300 shrink-0"></i>
                            <span>{{ $mov->destino ?: '—' }}</span>
                        </p>
                    @endif
                    <p class="text-sm text-gray-600 mt-1">{{ $mov->descricao }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($mov->data_movimentacao)->format('d/m/Y \à\s H:i') }}</p>
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhuma movimentação encontrada.</div>
        @endforelse
    </div>

    @if ($movimentacoes->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $movimentacoes->links('pagination.sigep', ['itemLabel' => 'movimentações']) }}
        </div>
    @endif
</div>

{{-- Modal: Nova Movimentação --}}
<div id="modal-nova-mov" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Nova Movimentação</h2>
                <p class="text-xs text-gray-500 mt-0.5">Regista uma movimentação no histórico do recluso.</p>
            </div>
            <button type="button" id="btn-fechar-modal-mov" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('movimentacoes.store') }}" id="form-nova-mov" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Recluso <span class="text-red-500">*</span></label>
                    <select name="recluso_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Selecione</option>
                        @foreach ($reclusos as $recluso)
                            <option value="{{ $recluso->id }}" {{ old('recluso_id') == $recluso->id ? 'selected' : '' }}>
                                {{ $recluso->nome_completo }} ({{ $recluso->bi }})
                            </option>
                        @endforeach
                    </select>
                    <p id="erro-recluso_id">@error('recluso_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo <span class="text-red-500">*</span></label>
                    <select name="tipo" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Selecione</option>
                        @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Outro'] as $tipoOpcao)
                            <option value="{{ $tipoOpcao }}" {{ old('tipo') === $tipoOpcao ? 'selected' : '' }}>{{ $tipoOpcao }}</option>
                        @endforeach
                    </select>
                    <p id="erro-tipo">@error('tipo')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição <span class="text-red-500">*</span></label>
                    <input type="text" name="descricao" value="{{ old('descricao') }}" placeholder="Ex: Saída para audiência no Tribunal de Beira"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-descricao">@error('descricao')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Origem</label>
                        <input type="text" name="origem" value="{{ old('origem') }}" placeholder="Opcional"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Destino</label>
                        <input type="text" name="destino" value="{{ old('destino') }}" placeholder="Opcional"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data/Hora <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="data_movimentacao" value="{{ old('data_movimentacao', now()->format('Y-m-d\TH:i')) }}"
                           max="{{ now()->format('Y-m-d\TH:i') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p id="erro-data_movimentacao">@error('data_movimentacao')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
                    <textarea name="observacoes" rows="3" placeholder="Opcional" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
                </div>

                <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                    <button type="button" class="js-mov-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                        Cancelar
                    </button>
                    <button type="submit" class="js-mov-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                        <i data-lucide="save" class="h-4 w-4"></i> <span class="js-mov-guardar-texto">Registar Movimentação</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Movimentação --}}
<div id="modal-editar-mov" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Movimentação</h2>
                <p id="editar-mov-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-mov" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-mov-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-mov');
        const modal = document.getElementById('modal-nova-mov');
        const btnFechar = document.getElementById('btn-fechar-modal-mov');
        const form = document.getElementById('form-nova-mov');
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
            if (e.target.closest('.js-mov-cancelar')) fecharModal();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.js-mov-guardar');
            const texto = form.querySelector('.js-mov-guardar-texto');
            if (btn) btn.disabled = true;
            if (texto) texto.textContent = 'A guardar...';
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('movimentacoes.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    (function () {
        const modal = document.getElementById('modal-editar-mov');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-mov');
        const corpo = document.getElementById('editar-mov-corpo');
        const subtitulo = document.getElementById('editar-mov-subtitulo');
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
            const btn = e.target.closest('.js-btn-editar-mov');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-mov .js-mov-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-mov-guardar');
            const btnTexto = form.querySelector('.js-mov-guardar-texto');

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
