@extends('layouts.app')

@section('title', $recluso->nome_completo)
@section('page-title', $recluso->nome_completo)
@section('breadcrumb', 'Dashboard / Reclusos / Detalhe')

@section('content')
<div class="space-y-4 max-w-4xl mx-auto">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('reclusos.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 px-2.5 py-1.5 -ml-2.5 rounded-lg transition-colors font-medium">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar
        </a>
        @can('update', $recluso)
        <button type="button" id="btn-abrir-modal-editar-recluso-show"
                data-url="{{ route('reclusos.editarModal', $recluso) }}" data-nome="{{ $recluso->nome_completo }}"
                class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors justify-center shadow-sm min-h-[44px]">
            <i data-lucide="pencil" class="h-4 w-4 pointer-events-none"></i>
            Editar
        </button>
        @endcan
    </div>

    {{-- Cabecalho: foto, nome, BI, situacao --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row gap-5 items-start">
            @if ($recluso->fotografia)
                <img src="{{ Storage::url($recluso->fotografia) }}" class="h-20 w-20 sm:h-24 sm:w-24 rounded-full object-cover shrink-0 ring-2 ring-gray-50">
            @else
                <div class="h-20 w-20 sm:h-24 sm:w-24 rounded-full bg-navy-900 flex items-center justify-center text-white text-2xl font-semibold shrink-0 ring-2 ring-gray-50">
                    {{ strtoupper(substr($recluso->nome_completo, 0, 1)) }}
                </div>
            @endif

            <div class="flex-1 min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $recluso->nome_completo }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">BI: {{ $recluso->bi }}</p>

                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                        {{ match($recluso->situacaoJuridica?->nome) {
                            'Preventivo' => 'bg-amber-50 text-amber-700',
                            'Condenado' => 'bg-red-50 text-red-700',
                            'Libertado' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        } }}">
                        {{ $recluso->situacaoJuridica?->nome ?? '—' }}
                    </span>
                    @if ($recluso->cela)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                            <i data-lucide="door-open" class="h-3 w-3"></i>
                            {{ $recluso->cela->bloco->nome }}-{{ $recluso->cela->numero }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Identificacao --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="id-card" class="h-3.5 w-3.5"></i>
            Identificação
        </h3>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5 text-sm">
            <div>
                <dt class="text-xs text-gray-400">Nome Completo</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $recluso->nome_completo }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">BI</dt>
                <dd class="text-gray-800 font-medium mt-0.5">{{ $recluso->bi }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Data de Nascimento</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->data_nascimento->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Sexo</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->sexo }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Nacionalidade</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->nacionalidade }}</dd>
            </div>
            @if ($recluso->contacto)
            <div>
                <dt class="text-xs text-gray-400">Contacto</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->contacto }}</dd>
            </div>
            @endif
            @if ($recluso->nome_pai)
            <div>
                <dt class="text-xs text-gray-400">Nome do Pai</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->nome_pai }}</dd>
            </div>
            @endif
            @if ($recluso->nome_mae)
            <div>
                <dt class="text-xs text-gray-400">Nome da Mãe</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->nome_mae }}</dd>
            </div>
            @endif
        </dl>
    </div>

    {{-- Situacao Penal --}}
    <div class="bg-white rounded-xl border-2 border-gray-100 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="shield" class="h-3.5 w-3.5"></i>
            Situação Penal
        </h3>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-x-6 gap-y-3.5 text-sm">
            <div>
                <dt class="text-xs text-gray-400">Situação Jurídica</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                        {{ match($recluso->situacaoJuridica?->nome) {
                            'Preventivo' => 'bg-amber-50 text-amber-700',
                            'Condenado' => 'bg-red-50 text-red-700',
                            'Libertado' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        } }}">
                        {{ $recluso->situacaoJuridica?->nome ?? '—' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Cela Atual</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->cela ? $recluso->cela->bloco->nome . '-' . $recluso->cela->numero : 'Sem cela' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Data de Entrada</dt>
                <dd class="text-gray-800 mt-0.5">{{ $recluso->data_entrada->format('d/m/Y') }}</dd>
            </div>
        </dl>
        @if ($recluso->observacoes)
            <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $recluso->observacoes }}</p>
        @endif
    </div>

    {{-- Prisao Preventiva: so aparece se existir alguma associada a este recluso --}}
    @php $processosComPP = $recluso->processosJudiciais->filter(fn ($p) => $p->prisaoPreventiva); @endphp
    @if ($processosComPP->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                <i data-lucide="timer" class="h-3.5 w-3.5"></i>
                Prisão Preventiva
            </h3>
            <div class="space-y-3">
                @foreach ($processosComPP as $processo)
                    @php
                        $corPP = match($processo->calculoPP['estado']) {
                            'vencido' => 'bg-red-50 border-red-200 text-red-800',
                            'proximo' => 'bg-orange-50 border-orange-200 text-orange-800',
                            'sem_prazo' => 'bg-amber-50 border-amber-200 text-amber-800',
                            default => 'bg-green-50 border-green-200 text-green-800',
                        };
                    @endphp
                    <a href="{{ route('prisao-preventiva.show', $processo->prisaoPreventiva) }}" class="block rounded-lg border p-4 hover:opacity-90 transition-opacity {{ $corPP }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold">{{ $processo->calculoPP['estadoLabel'] }}</p>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0"></i>
                        </div>
                        <p class="text-xs opacity-80 mt-0.5">{{ $processo->calculoPP['fase'] }}</p>
                        <p class="text-xs mt-1.5 pt-1.5 border-t border-current/15">
                            Processo {{ $processo->numero_processo }}
                            @if ($processo->calculoPP['dataLimite'])
                                &middot; Limite {{ $processo->calculoPP['dataLimite']->format('d/m/Y') }}
                            @endif
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Processos Judiciais --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="scale" class="h-3.5 w-3.5"></i>
            Processos Judiciais ({{ $recluso->processosJudiciais->count() }})
        </h3>
        @forelse ($recluso->processosJudiciais as $processo)
            <a href="{{ route('processos.show', $processo) }}" class="flex items-center justify-between gap-3 py-3 border-b border-gray-50 last:border-0 hover:bg-gray-50/60 -mx-2 px-2 rounded-lg transition-colors">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate">{{ $processo->numero_processo }} &middot; {{ $processo->crime->nome }}</p>
                    <p class="text-gray-500 text-xs mt-0.5">{{ $processo->tribunal }} &middot; {{ $processo->data_abertura->format('d/m/Y') }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium
                        {{ match($processo->situacaoJuridica?->nome) {
                            'Preventivo' => 'bg-amber-50 text-amber-700',
                            'Condenado' => 'bg-red-50 text-red-700',
                            'Libertado' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        } }}">
                        {{ $processo->situacaoJuridica?->nome }}
                    </span>
                    <i data-lucide="chevron-right" class="h-4 w-4 text-gray-300 shrink-0"></i>
                </div>
            </a>
        @empty
            <p class="text-sm text-gray-400">Nenhum processo judicial registado.</p>
        @endforelse
    </div>

    {{-- Historico de situacao juridica --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="clipboard-list" class="h-3.5 w-3.5"></i>
            Histórico de Situação Jurídica
        </h3>
        @forelse ($recluso->historicoSituacoes as $historico)
            <div class="flex gap-3">
                <div class="flex flex-col items-center shrink-0 pt-1">
                    <div class="h-2 w-2 rounded-full bg-brand-600 shrink-0"></div>
                    @if (! $loop->last)
                        <div class="w-px flex-1 bg-gray-200 mt-1" style="min-height: 1.25rem;"></div>
                    @endif
                </div>
                <div class="flex-1 pb-3 flex items-center justify-between gap-2 text-sm">
                    <p class="text-gray-700">
                        <span class="text-gray-400">{{ $historico->situacaoAnterior?->nome ?? 'Inicial' }}</span>
                        <i data-lucide="arrow-right" class="inline h-3 w-3 text-gray-300 mx-1"></i>
                        <span class="font-medium text-gray-800">{{ $historico->situacaoNova?->nome }}</span>
                    </p>
                    <span class="text-xs text-gray-400 shrink-0">{{ $historico->data_alteracao->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400">Sem alterações registadas.</p>
        @endforelse
    </div>

    {{-- Movimentacoes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="arrow-left-right" class="h-3.5 w-3.5"></i>
            Movimentações
        </h3>
        @forelse ($recluso->movimentacoes as $mov)
            @php
                $corPontoMov = match($mov->tipo) {
                    'Entrada' => 'bg-green-500',
                    'Saída Temporária' => 'bg-amber-500',
                    'Regresso de Saída' => 'bg-blue-500',
                    'Transferência Interna', 'Transferência' => 'bg-indigo-500',
                    'Alteração Jurídica' => 'bg-purple-500',
                    'Libertação' => 'bg-gray-700',
                    default => 'bg-gray-400',
                };
            @endphp
            <div class="flex gap-3">
                <div class="flex flex-col items-center shrink-0 pt-1">
                    <div class="h-2 w-2 rounded-full {{ $corPontoMov }} shrink-0"></div>
                    @if (! $loop->last)
                        <div class="w-px flex-1 bg-gray-200 mt-1" style="min-height: 1.25rem;"></div>
                    @endif
                </div>
                <div class="flex-1 pb-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-medium text-gray-800">{{ $mov->tipo }}</span>
                        <span class="text-xs text-gray-400 shrink-0">{{ $mov->data_movimentacao->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-gray-500 text-xs mt-0.5">{{ $mov->descricao }}</p>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400">Sem movimentações registadas.</p>
        @endforelse
    </div>

    {{-- Visitas --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="users-round" class="h-3.5 w-3.5"></i>
            Visitas
        </h3>
        @forelse ($recluso->visitas as $visita)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0 text-sm">
                <span class="text-gray-800">{{ $visita->visitante->nome_completo }}</span>
                <span class="text-xs text-gray-400">{{ $visita->data_visita->format('d/m/Y') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Nenhuma visita registada.</p>
        @endforelse
    </div>
</div>

{{-- Modal: Editar Recluso (reaproveita a mesma rota/fragmento da listagem) --}}
<div id="modal-editar-recluso-show" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-3xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Recluso</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $recluso->nome_completo }}</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-recluso-show" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-recluso-show-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnAbrir = document.getElementById('btn-abrir-modal-editar-recluso-show');
    const modal = document.getElementById('modal-editar-recluso-show');
    const btnFechar = document.getElementById('btn-fechar-modal-editar-recluso-show');
    const corpo = document.getElementById('editar-recluso-show-corpo');
    if (!btnAbrir || !modal || !corpo) return;

    // Esta pagina nao tem um modal "Novo Recluso" que defina previamente as funcoes
    // partilhadas do formulario (previewFotoRecluso, filtrarCelasRecluso, etc.) - por isso,
    // ao injetar o fragmento via innerHTML, os seus <script> nao executam sozinhos
    // (limitacao normal do browser). Corrigido recriando cada <script> manualmente.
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

    btnAbrir.addEventListener('click', function () { abrir(btnAbrir.dataset.url); });
    btnFechar.addEventListener('click', fechar);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) fechar();
        if (e.target.closest('.js-recluso-cancelar')) fechar();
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
});
</script>
@endsection
