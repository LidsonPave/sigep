@extends('layouts.app')

@section('title', 'Acompanhamento de Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva / Detalhe')

@section('content')
<div class="space-y-4 max-w-3xl mx-auto">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <a href="{{ route('prisao-preventiva.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Voltar
        </a>
        @can('update', $prisaoPreventiva)
        <a href="{{ route('prisao-preventiva.edit', $prisaoPreventiva) }}"
           class="inline-flex items-center gap-1.5 bg-amber-400 hover:bg-amber-500 text-white text-xs font-medium px-3 py-1.5 rounded-lg shadow-sm">
            <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Editar
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="h-11 w-11 rounded-full bg-navy-900 flex items-center justify-center text-white font-semibold shrink-0">
            {{ strtoupper(substr($prisaoPreventiva->processo->recluso->nome_completo, 0, 1)) }}
        </div>
        <div class="min-w-0">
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
                @if ($calculo['limiteMeses']) &middot; Prazo legal: {{ $calculo['limiteMeses'] }} meses @endif
            @else
                {{ $calculo['diasDecorridos'] }} dia(s) decorridos nesta fase
            @endif
        </div>
        @if ($calculo['notaExtra'])
            <p class="text-[11px] mt-1 opacity-70">{{ $calculo['notaExtra'] }}</p>
        @endif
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
                        {{ $etapa['data'] ? $etapa['data']->format('d/m/Y') : 'Ainda não registado' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3 flex items-center gap-2">
            <i data-lucide="scale" class="h-3.5 w-3.5"></i>
            Informações Jurídicas
        </h3>
        <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
            <div>
                <dt class="text-xs text-gray-500">Categoria Especial</dt>
                <dd class="text-gray-800">
                    @switch($prisaoPreventiva->categoria_especial)
                        @case('terrorismo_violenta_organizada') Terrorismo / Violenta / Organizada @break
                        @case('pena_superior_8_anos') Pena máx. superior a 8 anos @break
                        @default Nenhuma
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

        @if ($prisaoPreventiva->observacoes)
        <p class="text-sm text-gray-500 mt-3 pt-3 border-t border-gray-100">{{ $prisaoPreventiva->observacoes }}</p>
        @endif
    </div>
</div>
@endsection
