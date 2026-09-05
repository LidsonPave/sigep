@extends('layouts.app')

@section('title', 'Acompanhamento de Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva / Detalhe')

@section('content')
<div class="space-y-4 max-w-2xl mx-auto">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('prisao-preventiva.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Voltar
    </a>

    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        @if ($prisaoPreventiva->processo->recluso->fotografia)
            <img src="{{ Storage::url($prisaoPreventiva->processo->recluso->fotografia) }}" class="h-11 w-11 rounded-full object-cover shrink-0">
        @else
            <div class="h-11 w-11 rounded-full bg-navy-900 flex items-center justify-center text-white font-semibold shrink-0">
                {{ strtoupper(substr($prisaoPreventiva->processo->recluso->nome_completo, 0, 1)) }}
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <a href="{{ route('reclusos.show', $prisaoPreventiva->processo->recluso) }}" class="text-sm font-semibold text-gray-800 hover:text-brand-600 truncate block">
                {{ $prisaoPreventiva->processo->recluso->nome_completo }}
            </a>
            <p class="text-xs text-gray-500 truncate">
                <a href="{{ route('processos.show', $prisaoPreventiva->processo) }}" class="hover:text-brand-600">{{ $prisaoPreventiva->processo->numero_processo }}</a>
                · {{ $prisaoPreventiva->processo->crime_descricao }}
            </p>
        </div>
    </div>

    @php
        $corEstado = match($calculo['estado']) {
            'vencido' => 'bg-red-50 border-red-200 text-red-700',
            'proximo' => 'bg-amber-50 border-amber-200 text-amber-700',
            'dentro_prazo' => 'bg-green-50 border-green-200 text-green-700',
            default => 'bg-gray-50 border-gray-200 text-gray-600',
        };
        $iconeEstado = match($calculo['estado']) {
            'vencido' => 'alert-circle',
            'proximo' => 'alert-triangle',
            'dentro_prazo' => 'check-circle',
            default => 'info',
        };
    @endphp
    <div class="rounded-xl border p-4 {{ $corEstado }}">
        <div class="flex items-center gap-2.5">
            <i data-lucide="{{ $iconeEstado }}" class="h-5 w-5 shrink-0"></i>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold">{{ $calculo['estadoLabel'] }}</p>
                <p class="text-xs opacity-80">{{ $calculo['fase'] }}</p>
            </div>
            @if ($calculo['dataLimite'])
                <div class="text-right shrink-0">
                    <p class="text-[11px] opacity-70">Limite</p>
                    <p class="text-sm font-semibold">{{ $calculo['dataLimite']->format('d/m/Y') }}</p>
                </div>
            @endif
        </div>
        <div class="text-xs mt-2.5 pt-2.5 border-t border-current/20">
            @if ($calculo['dataLimite'])
                {{ $calculo['diasRestantes'] >= 0 ? $calculo['diasRestantes'] . ' dia(s) restante(s)' : abs($calculo['diasRestantes']) . ' dia(s) em atraso' }}
            @else
                {{ $calculo['diasDecorridos'] }} dia(s) decorridos nesta fase
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
        <button type="button" id="btn-toggle-acontecimento"
                class="w-full inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Registar Acontecimento
        </button>

        <div id="form-acontecimento-wrapper" class="hidden mt-4 pt-4 border-t border-gray-100">
            <form method="POST" action="{{ route('prisao-preventiva.acontecimento', $prisaoPreventiva) }}" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">O que aconteceu? *</label>
                    <select name="tipo_acontecimento" id="tipo_acontecimento_select"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Selecione</option>
                        <option value="deducao_acusacao">Dedução da Acusação</option>
                        <option value="notificacao_acusacao">Notificação da Acusação</option>
                        <option value="despacho_pronuncia">Despacho de Pronúncia</option>
                        <option value="excepcional_complexidade">Excepcional Complexidade Declarada</option>
                        <option value="condenacao_1a_instancia">Condenação em 1ª Instância</option>
                    </select>
                    @error('tipo_acontecimento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grupo-acontecimento hidden" data-tipo="deducao_acusacao">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data da Dedução da Acusação</label>
                    <input type="date" name="data_deducao_acusacao" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    @error('data_deducao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grupo-acontecimento hidden space-y-2" data-tipo="notificacao_acusacao">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data da Notificação da Acusação</label>
                    <input type="date" name="data_notificacao_acusacao" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    @error('data_notificacao_acusacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
                        <input type="checkbox" name="ha_audiencia_preliminar" value="1" checked class="rounded border-gray-300 text-brand-600">
                        Há lugar a audiência preliminar
                    </label>
                </div>

                <div class="grupo-acontecimento hidden" data-tipo="despacho_pronuncia">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data do Despacho de Pronúncia</label>
                    <input type="date" name="data_despacho_pronuncia" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">A partir daqui deixa de haver prazo legal máximo (acompanhamento passa a "sem prazo definido").</p>
                    @error('data_despacho_pronuncia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grupo-acontecimento hidden" data-tipo="excepcional_complexidade">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data da Declaração de Excepcional Complexidade</label>
                    <input type="date" name="data_declaracao_complexidade" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Eleva o prazo legal aplicável (12/16 meses).</p>
                    @error('data_declaracao_complexidade')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grupo-acontecimento hidden space-y-2" data-tipo="condenacao_1a_instancia">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data da Sentença de 1ª Instância</label>
                    <input type="date" name="data_sentenca_1a_instancia" class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    @error('data_sentenca_1a_instancia')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pena Fixada (meses)</label>
                    <input type="number" min="1" name="pena_fixada_meses" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    @error('pena_fixada_meses')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer w-fit">
                        <input type="checkbox" name="em_recurso" value="1" checked class="rounded border-gray-300 text-brand-600">
                        Processo em recurso
                    </label>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm">
                    <i data-lucide="save" class="h-4 w-4"></i> Guardar Acontecimento
                </button>
            </form>
        </div>
    </div>

    @php
        $etapas = collect([
            ['titulo' => 'Início da Prisão Preventiva', 'data' => $prisaoPreventiva->data_inicio],
            ['titulo' => 'Dedução da Acusação', 'data' => $prisaoPreventiva->data_deducao_acusacao],
            ['titulo' => 'Notificação da Acusação', 'data' => $prisaoPreventiva->data_notificacao_acusacao],
            ['titulo' => 'Despacho de Pronúncia', 'data' => $prisaoPreventiva->data_despacho_pronuncia],
        ]);
        if ($prisaoPreventiva->excepcional_complexidade) {
            $etapas->push(['titulo' => 'Excepcional Complexidade Declarada', 'data' => $prisaoPreventiva->data_declaracao_complexidade]);
        }
        if ($prisaoPreventiva->em_recurso) {
            $etapas->push(['titulo' => 'Sentença de 1ª Instância (Em Recurso)', 'data' => $prisaoPreventiva->data_sentenca_1a_instancia]);
        }
    @endphp

    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
            <i data-lucide="git-commit-horizontal" class="h-3.5 w-3.5"></i>
            Linha do Tempo
        </h3>
        @foreach ($etapas as $etapa)
            <div class="flex gap-3">
                <div class="flex flex-col items-center">
                    <div class="h-3 w-3 rounded-full shrink-0 {{ $etapa['data'] ? 'bg-brand-600' : 'bg-gray-300' }}"></div>
                    @if (! $loop->last)
                        <div class="w-0.5 flex-1 bg-gray-200 my-1" style="min-height: 1.75rem;"></div>
                    @endif
                </div>
                <div class="{{ $loop->last ? 'pb-0' : 'pb-4' }}">
                    <p class="text-sm font-medium {{ $etapa['data'] ? 'text-gray-800' : 'text-gray-400' }}">{{ $etapa['titulo'] }}</p>
                    <p class="text-xs {{ $etapa['data'] ? 'text-gray-500' : 'text-gray-300' }}">
                        {{ $etapa['data'] ? $etapa['data']->format('d/m/Y') : 'Pendente' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <details class="bg-white rounded-xl border border-gray-200 overflow-hidden group">
        <summary class="p-4 sm:p-5 text-xs font-semibold text-gray-500 uppercase tracking-wide cursor-pointer flex items-center justify-between select-none">
            <span class="flex items-center gap-2"><i data-lucide="scale" class="h-3.5 w-3.5"></i> Ver Informações Jurídicas</span>
            <i data-lucide="chevron-down" class="h-4 w-4 transition-transform group-open:rotate-180"></i>
        </summary>
        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-0 border-t border-gray-100">
            <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm mt-3">
                <div>
                    <dt class="text-xs text-gray-500">Enquadramento Especial</dt>
                    <dd class="text-gray-800">
                        @switch($prisaoPreventiva->categoria_especial)
                            @case('terrorismo_violenta_organizada') Terrorismo / Violenta / Organizada @break
                            @case('pena_superior_8_anos') Pena máx. superior a 8 anos @break
                            @default Nenhum
                        @endswitch
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Audiência Preliminar</dt>
                    <dd class="text-gray-800">{{ $prisaoPreventiva->ha_audiencia_preliminar ? 'Sim' : 'Não' }}</dd>
                </div>
                @if ($prisaoPreventiva->em_recurso)
                <div class="col-span-2">
                    <dt class="text-xs text-gray-500">Pena Fixada (1ª Instância)</dt>
                    <dd class="text-gray-800">{{ $prisaoPreventiva->pena_fixada_meses }} meses</dd>
                </div>
                @endif
            </dl>
            @if ($calculo['notaExtra'])
                <p class="text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100">{{ $calculo['notaExtra'] }}</p>
            @endif
            @if ($prisaoPreventiva->observacoes)
                <p class="text-sm text-gray-500 mt-3">{{ $prisaoPreventiva->observacoes }}</p>
            @endif
            @can('update', $prisaoPreventiva)
            <a href="{{ route('prisao-preventiva.edit', $prisaoPreventiva) }}" class="inline-flex items-center gap-1.5 text-xs text-brand-600 hover:text-brand-700 font-medium mt-3">
                <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Editar Data de Início / Enquadramento
            </a>
            @endcan
        </div>
    </details>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnToggle = document.getElementById('btn-toggle-acontecimento');
    const wrapper = document.getElementById('form-acontecimento-wrapper');
    if (btnToggle && wrapper) {
        btnToggle.addEventListener('click', () => wrapper.classList.toggle('hidden'));
    }

    const select = document.getElementById('tipo_acontecimento_select');
    const grupos = document.querySelectorAll('.grupo-acontecimento');
    function atualizarGrupos() {
        const tipo = select ? select.value : '';
        grupos.forEach(g => {
            const ativo = g.dataset.tipo === tipo;
            g.classList.toggle('hidden', !ativo);
            g.querySelectorAll('input, select').forEach(el => el.disabled = !ativo);
        });
    }
    if (select) {
        select.addEventListener('change', atualizarGrupos);
        atualizarGrupos();
    }

    if (window.flatpickr) {
        flatpickr('.data-pt', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }
});
</script>
@endsection
