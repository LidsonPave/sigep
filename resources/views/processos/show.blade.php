@extends('layouts.app')

@section('title', $processo->numero_processo)
@section('page-title', 'Processo ' . $processo->numero_processo)
@section('breadcrumb', 'Dashboard / Processos Judiciais / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('processos.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700 shrink-0">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar
        </a>
        @can('update', $processo)
        <a href="{{ route('processos.edit', $processo) }}"
           class="inline-flex items-center gap-1.5 bg-amber-400 hover:bg-amber-500 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition-colors shadow-sm shrink-0">
            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
            Editar
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="flex items-start justify-between flex-wrap gap-3">
            <div>
                <p class="text-xs text-gray-500">Nº do Processo</p>
                <p class="text-lg font-semibold text-gray-800">{{ $processo->numero_processo }}</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                {{ match($processo->situacaoJuridica?->nome) {
                    'Preventivo' => 'bg-amber-50 text-amber-700',
                    'Condenado' => 'bg-red-50 text-red-700',
                    'Libertado' => 'bg-gray-100 text-gray-600',
                    default => 'bg-gray-100 text-gray-600',
                } }}">
                {{ $processo->situacaoJuridica?->nome ?? '—' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mt-5 text-sm">
            <div>
                <dt class="text-gray-500">Recluso</dt>
                <dd class="text-gray-800 font-medium">
                    <a href="{{ route('reclusos.show', $processo->recluso) }}" class="hover:text-brand-600">
                        {{ $processo->recluso->nome_completo }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-gray-500">{{ $processo->rotulo_crime }}</dt>
                <dd class="text-gray-800">{{ $processo->crime_descricao }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Tribunal</dt>
                <dd class="text-gray-800">{{ $processo->tribunal }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Data de Abertura</dt>
                <dd class="text-gray-800">{{ $processo->data_abertura->format('d/m/Y') }}</dd>
            </div>
        </dl>

        @if ($processo->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $processo->observacoes }}</p>
        @endif
    </div>

    @if ($processo->prisaoPreventiva || $processo->situacaoJuridica?->nome === 'Preventivo')
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="timer" class="h-4 w-4 text-gray-400"></i>
            Prisão Preventiva
        </h3>

        @if ($processo->prisaoPreventiva)
            @php
                $corPP = match($calculoPrisaoPreventiva['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-amber-50 text-amber-700',
                    'dentro_prazo' => 'bg-green-50 text-green-700',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <a href="{{ route('prisao-preventiva.show', $processo->prisaoPreventiva) }}"
               class="flex items-center justify-between gap-3 -mx-1 px-1 py-1 rounded-lg hover:bg-gray-50 transition-colors">
                <div class="min-w-0">
                    <p class="text-xs text-gray-500 truncate">{{ $calculoPrisaoPreventiva['fase'] }}</p>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium mt-1 {{ $corPP }}">
                        {{ $calculoPrisaoPreventiva['estadoLabel'] }}
                    </span>
                </div>
                <div class="flex items-center gap-1 shrink-0 text-brand-600">
                    <span class="text-xs font-medium">Ver Completo</span>
                    <i data-lucide="chevron-right" class="h-4 w-4"></i>
                </div>
            </a>
        @else
            <p class="text-sm text-gray-400 mb-3">Ainda não existe acompanhamento de prisão preventiva para este processo.</p>
            @can('create', App\Models\PrisaoPreventiva::class)
            <a href="{{ route('prisao-preventiva.create', ['processo_id' => $processo->id]) }}"
               class="inline-flex items-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors shadow-sm">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Iniciar Acompanhamento de Prisão Preventiva
            </a>
            @endcan
        @endif
    </div>
    @endif

    @can('alterarSituacao', $processo)
    @if (count($transicoesPermitidas) > 0)
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-1 flex items-center gap-2">
            <i data-lucide="repeat" class="h-4 w-4 text-gray-400"></i>
            Alterar Situação Jurídica
        </h3>
        <p class="text-xs text-gray-500 mb-4">Situação atual: <strong>{{ $processo->situacaoJuridica?->nome }}</strong></p>

        <form method="POST" action="{{ route('processos.alterarSituacao', $processo) }}" class="space-y-4"
              onsubmit="return confirm('Confirma a alteração da situação jurídica? Esta ação regista histórico e movimentação, e pode libertar ou transferir o recluso.');">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nova Situação *</label>
                <select name="nova_situacao_juridica_id" id="nova_situacao_select"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach ($situacoes as $situacao)
                        <option value="{{ $situacao->id }}" data-nome="{{ $situacao->nome }}" {{ old('nova_situacao_juridica_id') == $situacao->id ? 'selected' : '' }}>
                            {{ $situacao->nome }}
                        </option>
                    @endforeach
                </select>
                @error('nova_situacao_juridica_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div id="nova-cela-field" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nova Cela (bloco Condenado) *</label>
                <select name="cela_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Selecione</option>
                    @foreach ($celasCondenado as $cela)
                        <option value="{{ $cela->id }}" {{ old('cela_id') == $cela->id ? 'selected' : '' }}>
                            {{ $cela->bloco->nome }}-{{ $cela->numero }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">A cela atual está num bloco Preventivo e fica incompatível com a nova situação — é necessário transferir.</p>
                @error('cela_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data/Hora da Alteração *</label>
                <input type="text" name="data_alteracao" value="{{ old('data_alteracao', now()->format('Y-m-d H:i')) }}"
                       class="data-hora-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('data_alteracao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observações (ex: motivo da decisão)</label>
                <textarea name="observacoes" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
            </div>

            <button type="submit"
                    class="inline-flex items-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="repeat" class="h-4 w-4"></i>
                Confirmar Alteração
            </button>
        </form>
    </div>
    @endif
    @endcan

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="clipboard-list" class="h-4 w-4 text-gray-400"></i>
            Histórico de Situação Jurídica deste Processo
        </h3>
        @forelse ($processo->historicoSituacoes as $historico)
            <div class="flex items-center gap-2 py-2.5 border-b border-gray-50 last:border-0 text-sm">
                <span class="text-gray-500">{{ $historico->situacaoAnterior?->nome ?? 'Inicial' }}</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-gray-300"></i>
                <span class="text-gray-800 font-medium">{{ $historico->situacaoNova?->nome }}</span>
                <span class="text-xs text-gray-400 ml-auto">{{ $historico->data_alteracao->format('d/m/Y H:i') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Sem alterações de situação jurídica registadas neste processo ainda.</p>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
(function () {
    const select = document.getElementById('nova_situacao_select');
    const celaField = document.getElementById('nova-cela-field');
    if (!select || !celaField) return;

    function toggle() {
        const nome = select.options[select.selectedIndex]?.dataset?.nome;
        celaField.classList.toggle('hidden', nome !== 'Condenado');
    }
    select.addEventListener('change', toggle);
    document.addEventListener('DOMContentLoaded', toggle);
})();

document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-hora-pt', {
            dateFormat: 'Y-m-d H:i',
            altInput: true,
            altFormat: 'd/m/Y H:i',
            enableTime: true,
            time_24hr: true,
            maxDate: 'today'
        });
    }
});
</script>
@endsection
