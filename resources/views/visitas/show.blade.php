@extends('layouts.app')

@section('title', 'Detalhe da Visita')
@section('page-title', 'Detalhe da Visita')
@section('breadcrumb', 'Dashboard / Visitas / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('visitas.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 px-2.5 py-1.5 -ml-2.5 rounded-lg transition-colors font-medium">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar
        </a>
        @can('update', $visita)
        <button type="button" class="js-btn-editar-visita inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors justify-center shadow-sm min-h-[44px]"
                data-url="{{ route('visitas.editarModal', $visita) }}" data-nome="{{ $visita->recluso->nome_completo }}">
            <i data-lucide="pencil" class="h-4 w-4 pointer-events-none"></i>
            Editar
        </button>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h1 class="text-xl font-bold text-gray-900 mb-4">Visita de {{ $visita->visitante->nome_completo }}</h1>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <dt class="text-gray-500">Recluso</dt>
                <dd class="text-gray-800 font-medium">
                    <a href="{{ route('reclusos.show', $visita->recluso) }}" class="hover:text-brand-600">{{ $visita->recluso->nome_completo }}</a>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">Visitante</dt>
                <dd class="text-gray-800 font-medium">{{ $visita->visitante->nome_completo }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Documento do Visitante</dt>
                <dd class="text-gray-800">{{ $visita->visitante->documento }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Parentesco</dt>
                <dd class="text-gray-800">{{ $visita->visitante->parentesco ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Data</dt>
                <dd class="text-gray-800">{{ $visita->data_visita->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Horário</dt>
                <dd class="text-gray-800">{{ substr($visita->hora_entrada, 0, 5) }}{{ $visita->hora_saida ? ' - ' . substr($visita->hora_saida, 0, 5) : ' (em curso)' }}</dd>
            </div>
        </dl>

        @if ($visita->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $visita->observacoes }}</p>
        @endif
    </div>
</div>

{{-- Modal: Editar Visita (mesma rota/fragmento ja usado na listagem) --}}
<div id="modal-editar-visita-show" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Visita</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $visita->recluso->nome_completo }}</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-visita-show" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-visita-show-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modal-editar-visita-show');
    const btnFechar = document.getElementById('btn-fechar-modal-editar-visita-show');
    const corpo = document.getElementById('editar-visita-show-corpo');
    if (!modal || !corpo) return;

    // Esta pagina nao tem um modal "Registar Visita" que defina previamente as funcoes
    // partilhadas (pesquisa de visitante, toggle novo visitante) - por isso, ao injetar o
    // fragmento via innerHTML, os seus <script> nao executam sozinhos. Corrigido recriando-os.
    function reexecutarScripts(container) {
        container.querySelectorAll('script').forEach(function (oldScript) {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
            newScript.textContent = oldScript.textContent;
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });
    }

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
            reexecutarScripts(corpo);
            if (window.lucide) lucide.createIcons();
        } catch (err) {
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
        }
    }

    document.querySelectorAll('.js-btn-editar-visita').forEach(function (btn) {
        btn.addEventListener('click', function () { abrir(btn.dataset.url); });
    });

    btnFechar.addEventListener('click', fechar);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
        if (e.target.closest('.js-visita-cancelar')) fechar();
    });

    corpo.addEventListener('submit', async function (e) {
        e.preventDefault();
        const form = e.target;
        const btnGuardar = form.querySelector('.js-visita-guardar');
        const btnTexto = form.querySelector('.js-visita-guardar-texto');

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
