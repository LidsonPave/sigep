@extends('layouts.app')

@section('title', 'Reclusos')
@section('page-title', 'Reclusos')
@section('breadcrumb', 'Dashboard / Reclusos')

@section('content')
<div class="space-y-4">
    @php
        $tituloCategoria = match ((string) request('situacao_juridica_id')) {
            '1' => 'Preventivos',
            '2' => 'Condenados',
            '3' => 'Libertados',
            default => null,
        };
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Reclusos{{ $tituloCategoria ? ' — ' . $tituloCategoria : '' }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $reclusos->total() }} registados{{ $tituloCategoria ? ' nesta categoria' : ' no sistema' }}</p>
        </div>
        @can('create', App\Models\Recluso::class)
        <button type="button" id="btn-abrir-modal-recluso"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center min-h-[44px]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Novo Recluso
        </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Separação por sexo: respeita a situação e a pesquisa actuais --}}
    @php
        $base = \App\Models\Recluso::query()
            ->when(request('q'), fn ($query, $busca) => $query->where(fn ($w) => $w
                ->where('nome_completo', 'like', "%{$busca}%")
                ->orWhere('bi', 'like', "%{$busca}%")))
            ->when(request('situacao_juridica_id'), fn ($query, $id) => $query->where('situacao_juridica_id', $id));

        $abas = [
            '' => ['Todos', (clone $base)->count()],
            'Masculino' => ['Homens', (clone $base)->where('sexo', 'Masculino')->count()],
            'Feminino' => ['Mulheres', (clone $base)->where('sexo', 'Feminino')->count()],
        ];
    @endphp
    <div class="grid grid-cols-3 gap-1 rounded-xl border border-gray-200 bg-white p-1 sm:inline-grid sm:w-auto">
        @foreach ($abas as $valor => [$rotulo, $total])
            @php $activa = (string) request('sexo') === (string) $valor; @endphp
            <a href="{{ route('reclusos.index', array_filter(['q' => request('q'), 'situacao_juridica_id' => request('situacao_juridica_id'), 'sexo' => $valor])) }}"
               class="flex min-h-[44px] items-center justify-center gap-2 rounded-lg px-4 text-sm font-medium transition-colors {{ $activa ? 'bg-brand-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                <span>{{ $rotulo }}</span>
                <span class="rounded-full px-2 py-0.5 text-xs {{ $activa ? 'bg-white/20' : 'bg-gray-100 text-gray-500' }}">{{ $total }}</span>
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('reclusos.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome ou BI..."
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
            <input type="hidden" name="sexo" value="{{ request('sexo') }}">
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filtrar
            </button>
        </form>
    </div>

    <div class="space-y-3 md:space-y-0 md:bg-white md:rounded-xl md:border md:border-gray-200 md:overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[auto_1fr_120px_140px_120px_110px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Foto</span>
            <span>Nome</span>
            <span>BI</span>
            <span>Situação</span>
            <span>Cela</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($reclusos as $recluso)
            @php
                $corSituacao = match($recluso->situacaoJuridica?->nome) {
                    'Preventivo' => 'bg-amber-50 text-amber-700',
                    'Condenado' => 'bg-red-50 text-red-700',
                    'Libertado' => 'bg-gray-100 text-gray-600',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp

            {{-- Cartao mobile --}}
            <div class="md:hidden bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    @if ($recluso->fotografia)
                        <img src="{{ Storage::url($recluso->fotografia) }}" alt="{{ $recluso->nome_completo }}" class="h-11 w-11 rounded-full object-cover shrink-0">
                    @else
                        <div class="h-11 w-11 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-medium shrink-0">
                            {{ strtoupper(substr($recluso->nome_completo, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('reclusos.show', $recluso) }}" class="text-sm font-semibold text-gray-900 hover:text-brand-600 truncate block">
                            {{ $recluso->nome_completo }}
                        </a>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $recluso->bi }}</p>
                    </div>
                    <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $corSituacao }}">
                        {{ $recluso->situacaoJuridica?->nome ?? '—' }}
                    </span>
                </div>
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                    <span class="text-xs text-gray-400">
                        {{ $recluso->cela ? $recluso->cela->bloco->nome . '-' . $recluso->cela->numero : 'Sem cela' }}
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('reclusos.show', $recluso) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                            <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </a>
                        @can('update', $recluso)
                        <button type="button" class="js-btn-editar-recluso h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                                data-url="{{ route('reclusos.editarModal', $recluso) }}" data-nome="{{ $recluso->nome_completo }}">
                            <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                        @endcan
                        @can('delete', $recluso)
                        <form method="POST" action="{{ route('reclusos.destroy', $recluso) }}" class="js-form-confirmar" data-confirmar-mensagem="Tem a certeza que deseja eliminar este recluso? Esta ação pode ser revertida pelo Administrador.">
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
            <div class="hidden md:grid md:grid-cols-[auto_1fr_120px_140px_120px_110px] gap-4 items-center px-4 py-3.5 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="shrink-0">
                    @if ($recluso->fotografia)
                        <img src="{{ Storage::url($recluso->fotografia) }}" alt="{{ $recluso->nome_completo }}" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-medium">
                            {{ strtoupper(substr($recluso->nome_completo, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <a href="{{ route('reclusos.show', $recluso) }}" class="text-sm font-semibold text-gray-900 hover:text-brand-600 truncate">
                    {{ $recluso->nome_completo }}
                </a>
                <span class="text-sm text-gray-500">{{ $recluso->bi }}</span>
                <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corSituacao }}">
                    {{ $recluso->situacaoJuridica?->nome ?? '—' }}
                </span>
                <span class="text-sm text-gray-500">
                    {{ $recluso->cela ? $recluso->cela->bloco->nome . '-' . $recluso->cela->numero : '—' }}
                </span>
                <div class="flex items-center gap-2 justify-end shrink-0">
                    <a href="{{ route('reclusos.show', $recluso) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </a>
                    @can('update', $recluso)
                    <button type="button" class="js-btn-editar-recluso h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                            data-url="{{ route('reclusos.editarModal', $recluso) }}" data-nome="{{ $recluso->nome_completo }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $recluso)
                    <form method="POST" action="{{ route('reclusos.destroy', $recluso) }}" class="js-form-confirmar" data-confirmar-mensagem="Tem a certeza que deseja eliminar este recluso? Esta ação pode ser revertida pelo Administrador.">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500 bg-white rounded-xl border border-gray-200 md:border-0 md:bg-transparent">
                Nenhum recluso encontrado.
            </div>
        @endforelse
    </div>

    @if ($reclusos->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $reclusos->links('pagination.sigep', ['itemLabel' => 'reclusos']) }}
        </div>
    @endif
</div>

{{-- Modal: Novo Recluso --}}
<div id="modal-novo-recluso" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-3xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Novo Recluso</h2>
                <p class="text-xs text-gray-500 mt-0.5">Registe os dados do recluso e a cela de custódia inicial.</p>
            </div>
            <button type="button" id="btn-fechar-modal-recluso" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            @if ($semCapacidadeCompativel)
                <div class="rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800 flex items-start gap-2">
                    <i data-lucide="alert-triangle" class="h-4 w-4 mt-0.5 shrink-0"></i>
                    <span>Não existe atualmente nenhuma cela disponível em blocos classificados (Preventivo/Condenado). Cadastre blocos e celas antes de registar um novo recluso.</span>
                </div>
            @else
                <form method="POST" action="{{ route('reclusos.store') }}" enctype="multipart/form-data" id="form-novo-recluso">
                    @include('reclusos.partials.form', ['recluso' => null, 'situacoes' => $situacoesCriacao, 'blocos' => $blocosCriacao])
                </form>
            @endif
        </div>
    </div>
</div>

{{-- Modal: Editar Recluso --}}
<div id="modal-editar-recluso" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-3xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Recluso</h2>
                <p id="editar-recluso-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-recluso" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-recluso-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== Modal: Novo Recluso =====
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-recluso');
        const modal = document.getElementById('modal-novo-recluso');
        const btnFechar = document.getElementById('btn-fechar-modal-recluso');
        const form = document.getElementById('form-novo-recluso');
        if (!btnAbrir || !modal) return;

        let formTocado = false;
        if (form) {
            form.addEventListener('input', () => { formTocado = true; });
            form.addEventListener('change', () => { formTocado = true; });
        }

        function abrirModal() {
            modal.classList.remove('hidden');
            formTocado = false;
            if (window.lucide) lucide.createIcons();
        }
        async function fecharModal() {
            if (formTocado && !(await window.confirmarAcao('Tens a certeza que queres fechar? Os dados preenchidos serão perdidos.'))) return;
            modal.classList.add('hidden');
        }

        btnAbrir.addEventListener('click', abrirModal);
        btnFechar?.addEventListener('click', fecharModal);
        modal.addEventListener('click', function (e) { if (e.target === modal) fecharModal(); });
        modal.addEventListener('click', function (e) {
            if (e.target.closest('.js-recluso-cancelar')) fecharModal();
        });

        if (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                try {
                    const resp = await fetch(form.action, {
                        method: 'POST', body: new FormData(form),
                        headers: { 'Accept': 'application/json' }, redirect: 'manual',
                    });
                    if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                        window.location.href = '{{ route('reclusos.index') }}';
                        return;
                    }
                    form.submit();
                } catch (err) {
                    form.submit();
                }
            });
        }
    })();

    // ===== Modal: Editar Recluso (delegacao de eventos) =====
    (function () {
        const modal = document.getElementById('modal-editar-recluso');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-recluso');
        const corpo = document.getElementById('editar-recluso-corpo');
        const subtitulo = document.getElementById('editar-recluso-subtitulo');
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
                const formInjetado = corpo.querySelector('form');
                if (formInjetado && window.inicializarFormRecluso) {
                    inicializarFormRecluso(formInjetado);
                }
            } catch (err) {
                corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
            }
        }

        btnFechar?.addEventListener('click', fechar);
        modal.addEventListener('click', function (e) { if (e.target === modal) fechar(); });

        // Delegacao: um so listener no documento, robusto independentemente da ordem de carregamento.
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-btn-editar-recluso');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-recluso .js-recluso-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-recluso-guardar');
            const btnTexto = form.querySelector('.js-recluso-guardar-texto');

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
