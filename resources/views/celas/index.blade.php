@extends('layouts.app')

@section('title', 'Blocos e Celas')
@section('page-title', 'Blocos e Celas')
@section('breadcrumb', 'Dashboard / Celas')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Blocos e Celas</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $blocos->count() }} bloco(s) &middot; {{ $blocos->sum('celas_count') }} cela(s) no total</p>
        </div>
        @can('create', App\Models\Bloco::class)
        <div class="flex flex-col sm:flex-row gap-2">
            <button type="button" id="btn-abrir-modal-cela"
                    class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors justify-center min-h-[44px]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Nova Cela
            </button>
            <button type="button" id="btn-abrir-modal-bloco"
                    class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm justify-center min-h-[44px]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Novo Bloco
            </button>
        </div>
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

    @forelse ($blocos as $bloco)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @php
                $capacidadeBloco = $bloco->celas->sum('capacidade_maxima');
                $ocupacaoBloco = $bloco->celas->sum('reclusos_count');
                $vagasBloco = max($capacidadeBloco - $ocupacaoBloco, 0);
            @endphp
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 sm:px-5 py-3.5 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="h-10 w-10 rounded-lg flex items-center justify-center shrink-0 {{ $bloco->tipo_ocupacao === 'Preventivo' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700' }}">
                        <i data-lucide="building-2" class="h-5 w-5"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-900">Bloco {{ $bloco->nome }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $bloco->sexo ?? '—' }} &middot; {{ $bloco->tipo_ocupacao ?? '—' }} &middot; {{ $bloco->celas_count }} cela(s)</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-xs text-gray-500 shrink-0 pl-[52px] sm:pl-0">
                    <span>Capacidade: <strong class="text-gray-700">{{ $capacidadeBloco }}</strong></span>
                    <span>Ocupação: <strong class="text-gray-700">{{ $ocupacaoBloco }}</strong></span>
                    <span>Vagas: <strong class="{{ $vagasBloco > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $vagasBloco }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5">
                    @can('update', $bloco)
                    <button type="button" class="js-btn-editar-bloco h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar bloco"
                            data-url="{{ route('celas.blocos.editarModal', $bloco) }}" data-nome="Bloco {{ $bloco->nome }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $bloco)
                    <form method="POST" action="{{ route('celas.blocos.destroy', $bloco) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar este bloco?">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar bloco">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>

            <div class="divide-y divide-gray-50">
                @forelse ($bloco->celas as $cela)
                    @php
                        $ocupacao = $cela->reclusos_count ?? 0;
                        $percentual = $cela->capacidade_maxima > 0 ? round(($ocupacao / $cela->capacidade_maxima) * 100) : 0;
                        $corBarra = match(true) {
                            $percentual >= 100 => 'bg-red-500',
                            $percentual >= 75 => 'bg-amber-500',
                            default => 'bg-green-500',
                        };
                        $corNivel = match(true) {
                            $percentual >= 100 => 'bg-red-50 text-red-700',
                            $percentual >= 75 => 'bg-amber-50 text-amber-700',
                            default => 'bg-green-50 text-green-700',
                        };
                        $rotuloNivel = match(true) {
                            $percentual >= 100 => 'Lotação',
                            $percentual >= 75 => 'Próxima da Capacidade',
                            default => 'Confortável',
                        };
                    @endphp
                    <div class="flex items-center gap-4 px-4 sm:px-5 py-3.5">
                        <div class="w-14 shrink-0 text-sm font-semibold text-gray-900">{{ $bloco->nome }}-{{ $cela->numero }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="text-gray-600 font-medium">{{ $ocupacao }} / {{ $cela->capacidade_maxima }} vagas ocupadas</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium {{ $corNivel }} shrink-0">
                                    {{ $rotuloNivel }}
                                </span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $corBarra }} rounded-full transition-all" style="width: {{ min($percentual, 100) }}%"></div>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-1">{{ $cela->status }}</p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            @can('update', $cela)
                            <button type="button" class="js-btn-editar-cela h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar cela"
                                    data-url="{{ route('celas.celas.editarModal', $cela) }}" data-nome="{{ $bloco->nome }}-{{ $cela->numero }}">
                                <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                            </button>
                            @endcan
                            @can('delete', $cela)
                            <form method="POST" action="{{ route('celas.celas.destroy', $cela) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar esta cela?">
                                @csrf @method('DELETE')
                                <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar cela">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <div class="px-4 sm:px-5 py-6 text-center text-sm text-gray-400">
                        Nenhuma cela cadastrada neste bloco ainda.
                    </div>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-12 text-center text-sm text-gray-500">
            Nenhum bloco cadastrado. Comece por criar um bloco.
        </div>
    @endforelse
</div>

{{-- Modal: Nova Cela --}}
<div id="modal-nova-cela" class="{{ $errors->hasAny(['bloco_id', 'numero', 'capacidade_maxima', 'status']) ? '' : 'hidden' }} fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Nova Cela</h2>
                <p class="text-xs text-gray-500 mt-0.5">Associe a um bloco e defina a capacidade máxima.</p>
            </div>
            <button type="button" id="btn-fechar-modal-cela" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('celas.celas.store') }}" id="form-nova-cela" class="space-y-4">
                @csrf
                @include('celas.celas._campos', ['cela' => null, 'blocos' => $blocosParaCriacaoCela])
                <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                    <button type="button" class="js-cela-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                        Cancelar
                    </button>
                    <button type="submit" class="js-cela-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                        <i data-lucide="save" class="h-4 w-4"></i> <span class="js-cela-guardar-texto">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Cela --}}
<div id="modal-editar-cela" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Cela</h2>
                <p id="editar-cela-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-cela" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-cela-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== Modal: Nova Cela =====
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-cela');
        const modal = document.getElementById('modal-nova-cela');
        const btnFechar = document.getElementById('btn-fechar-modal-cela');
        const form = document.getElementById('form-nova-cela');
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
            if (e.target.closest('.js-cela-cancelar')) fecharModal();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.js-cela-guardar');
            const texto = form.querySelector('.js-cela-guardar-texto');
            if (btn) btn.disabled = true;
            if (texto) texto.textContent = 'A guardar...';
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('celas.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    // ===== Modal: Editar Cela (delegacao de eventos) =====
    (function () {
        const modal = document.getElementById('modal-editar-cela');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-cela');
        const corpo = document.getElementById('editar-cela-corpo');
        const subtitulo = document.getElementById('editar-cela-subtitulo');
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
            const btn = e.target.closest('.js-btn-editar-cela');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-cela .js-cela-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-cela-guardar');
            const btnTexto = form.querySelector('.js-cela-guardar-texto');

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

{{-- Modal: Novo Bloco --}}
<div id="modal-novo-bloco" class="{{ $errors->hasAny(['nome', 'tipo_ocupacao']) ? '' : 'hidden' }} fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Novo Bloco</h2>
                <p class="text-xs text-gray-500 mt-0.5">Defina o nome e o tipo de ocupação do bloco.</p>
            </div>
            <button type="button" id="btn-fechar-modal-bloco" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('celas.blocos.store') }}" id="form-novo-bloco" class="space-y-4">
                @csrf
                @include('celas.blocos._campos', ['bloco' => null])
                <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                    <button type="button" class="js-bloco-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                        Cancelar
                    </button>
                    <button type="submit" class="js-bloco-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                        <i data-lucide="save" class="h-4 w-4"></i> <span class="js-bloco-guardar-texto">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Bloco --}}
<div id="modal-editar-bloco" class="hidden fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-lg rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Bloco</h2>
                <p id="editar-bloco-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-bloco" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-bloco-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-bloco');
        const modal = document.getElementById('modal-novo-bloco');
        const btnFechar = document.getElementById('btn-fechar-modal-bloco');
        const form = document.getElementById('form-novo-bloco');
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
            if (e.target.closest('.js-bloco-cancelar')) fecharModal();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.js-bloco-guardar');
            const texto = form.querySelector('.js-bloco-guardar-texto');
            if (btn) btn.disabled = true;
            if (texto) texto.textContent = 'A guardar...';
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('celas.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    (function () {
        const modal = document.getElementById('modal-editar-bloco');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-bloco');
        const corpo = document.getElementById('editar-bloco-corpo');
        const subtitulo = document.getElementById('editar-bloco-subtitulo');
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
            const btn = e.target.closest('.js-btn-editar-bloco');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-bloco .js-bloco-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-bloco-guardar');
            const btnTexto = form.querySelector('.js-bloco-guardar-texto');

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
