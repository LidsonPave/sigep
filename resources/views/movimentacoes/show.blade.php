@extends('layouts.app')

@section('title', 'Detalhe da Movimentação')
@section('page-title', 'Detalhe da Movimentação')
@section('breadcrumb', 'Dashboard / Movimentações / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('movimentacoes.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 px-2.5 py-1.5 -ml-2.5 rounded-lg transition-colors font-medium">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar
        </a>
        @can('update', $movimentacao)
        <button type="button" class="js-btn-editar-mov inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors justify-center shadow-sm min-h-[44px]"
                data-url="{{ route('movimentacoes.editarModal', $movimentacao) }}" data-nome="{{ $movimentacao->recluso?->nome_completo ?? 'Recluso removido' }}">
            <i data-lucide="pencil" class="h-4 w-4 pointer-events-none"></i>
            Editar
        </button>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start justify-between flex-wrap gap-3 mb-4">
            <div>
                <p class="text-xs text-gray-500">Recluso</p>
                @if ($movimentacao->recluso)
                <a href="{{ route('reclusos.show', $movimentacao->recluso) }}" class="text-xl font-bold text-gray-900 hover:text-brand-600">
                    {{ $movimentacao->recluso->nome_completo }}
                </a>
                @else
                <p class="text-xl font-bold text-gray-400">Recluso removido</p>
                @endif
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                {{ $movimentacao->tipo }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div class="sm:col-span-2">
                <dt class="text-gray-500">Descrição</dt>
                <dd class="text-gray-800">{{ $movimentacao->descricao }}</dd>
            </div>
            @if ($movimentacao->origem)
            <div>
                <dt class="text-gray-500">Origem</dt>
                <dd class="text-gray-800">{{ $movimentacao->origem }}</dd>
            </div>
            @endif
            @if ($movimentacao->destino)
            <div>
                <dt class="text-gray-500">Destino</dt>
                <dd class="text-gray-800">{{ $movimentacao->destino }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-gray-500">Data/Hora</dt>
                <dd class="text-gray-800">{{ \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Registado por</dt>
                <dd class="text-gray-800">{{ $movimentacao->user->name ?? '—' }}</dd>
            </div>
        </dl>

        @if ($movimentacao->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $movimentacao->observacoes }}</p>
        @endif
    </div>
</div>

{{-- Modal: Editar Movimentacao (mesma rota/fragmento ja usado na listagem) --}}
<div id="modal-editar-mov-show" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Movimentação</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $movimentacao->recluso?->nome_completo ?? 'Recluso removido' }}</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-mov-show" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-mov-show-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modal-editar-mov-show');
    const btnFechar = document.getElementById('btn-fechar-modal-editar-mov-show');
    const corpo = document.getElementById('editar-mov-show-corpo');
    if (!modal || !corpo) return;

    function fechar() {
        modal.classList.add('hidden');
        corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
    }

    async function abrir(url) {
        modal.classList.remove('hidden');
        corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
        try {
            const resp = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            corpo.innerHTML = await resp.text();
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
        }
    }

    document.querySelectorAll('.js-btn-editar-mov').forEach(function (btn) {
        btn.addEventListener('click', function () { abrir(btn.dataset.url); });
    });

    btnFechar.addEventListener('click', fechar);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
        if (e.target.closest('.js-mov-cancelar')) fechar();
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
});
</script>
@endsection
