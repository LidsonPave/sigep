@extends('layouts.app')

@section('title', 'Acompanhamento de Prisão Preventiva')
@section('page-title', 'Acompanhamento de Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('prisao-preventiva.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar à listagem
        </a>
        @can('update', $prisaoPreventiva)
        <a href="{{ route('prisao-preventiva.edit', $prisaoPreventiva) }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center shadow-sm">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan
    </div>

    @php
        $corEstado = match($calculo['estado']) {
            'vencido' => 'bg-red-50 text-red-700 border-red-200',
            'proximo' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dentro_prazo' => 'bg-green-50 text-green-700 border-green-200',
            default => 'bg-gray-100 text-gray-600 border-gray-200',
        };
        $iconeEstado = match($calculo['estado']) {
            'vencido' => 'alert-circle',
            'proximo' => 'alert-triangle',
            'dentro_prazo' => 'check-circle',
            default => 'info',
        };
    @endphp

    <div class="rounded-xl border p-5 sm:p-6 {{ $corEstado }}">
        <div class="flex items-start justify-between flex-wrap gap-3">
            <div>
                <p class="text-xs opacity-70">{{ $calculo['fase'] }}</p>
                <p class="text-xl font-bold flex items-center gap-2 mt-1">
                    <i data-lucide="{{ $iconeEstado }}" class="h-5 w-5"></i>
                    {{ $calculo['estadoLabel'] }}
                </p>
            </div>
            @if ($calculo['dataLimite'])
                <div class="text-right">
                    <p class="text-xs opacity-70">Data Limite</p>
                    <p class="text-lg font-semibold">{{ $calculo['dataLimite']->format('d/m/Y') }}</p>
                    <p class="text-xs opacity-70">{{ $calculo['diasRestantes'] >= 0 ? $calculo['diasRestantes'] . ' dia(s) restante(s)' : abs($calculo['diasRestantes']) . ' dia(s) em atraso' }}</p>
                </div>
            @else
                <div class="text-right">
                    <p class="text-xs opacity-70">Tempo decorrido nesta fase</p>
                    <p class="text-lg font-semibold">{{ $calculo['diasDecorridos'] }} dia(s)</p>
                </div>
            @endif
        </div>
        @if ($calculo['notaExtra'])
            <p class="text-xs mt-3 pt-3 border-t border-current/20 opacity-80">{{ $calculo['notaExtra'] }}</p>
        @endif
        @if ($calculo['limiteMeses'])
            <p class="text-xs mt-1 opacity-70">Prazo legal aplicável: {{ $calculo['limiteMeses'] }} meses.</p>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="mb-4 pb-4 border-b border-gray-100">
            <p class="text-xs text-gray-500">Processo</p>
            <a href="{{ route('processos.show', $prisaoPreventiva->processo) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                {{ $prisaoPreventiva->processo->numero_processo }} — {{ $prisaoPreventiva->processo->recluso->nome_completo }}
            </a>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <dt class="text-gray-500">Início da Prisão Preventiva</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_inicio->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Categoria Especial</dt>
                <dd class="text-gray-800">
                    @switch($prisaoPreventiva->categoria_especial)
                        @case('terrorismo_violenta_organizada') Terrorismo / Violenta / Altamente Organizada @break
                        @case('pena_superior_8_anos') Pena máxima superior a 8 anos @break
                        @default Nenhuma
                    @endswitch
                </dd>
            </div>
            @if ($prisaoPreventiva->data_deducao_acusacao)
            <div>
                <dt class="text-gray-500">Dedução da Acusação</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_deducao_acusacao->format('d/m/Y') }}</dd>
            </div>
            @endif
            @if ($prisaoPreventiva->data_notificacao_acusacao)
            <div>
                <dt class="text-gray-500">Notificação da Acusação</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_notificacao_acusacao->format('d/m/Y') }}</dd>
            </div>
            @endif
            @if ($prisaoPreventiva->data_despacho_pronuncia)
            <div>
                <dt class="text-gray-500">Despacho de Pronúncia</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_despacho_pronuncia->format('d/m/Y') }}</dd>
            </div>
            @endif
            @if ($prisaoPreventiva->excepcional_complexidade)
            <div>
                <dt class="text-gray-500">Excepcional Complexidade Declarada</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_declaracao_complexidade?->format('d/m/Y') }}</dd>
            </div>
            @endif
            @if ($prisaoPreventiva->em_recurso)
            <div>
                <dt class="text-gray-500">Sentença 1ª Instância</dt>
                <dd class="text-gray-800">{{ $prisaoPreventiva->data_sentenca_1a_instancia?->format('d/m/Y') }} — pena de {{ $prisaoPreventiva->pena_fixada_meses }} meses</dd>
            </div>
            @endif
        </dl>

        @if ($prisaoPreventiva->observacoes)
        <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $prisaoPreventiva->observacoes }}</p>
        @endif
    </div>
</div>
@endsection
