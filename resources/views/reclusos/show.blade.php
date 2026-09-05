@extends('layouts.app')

@section('title', $recluso->nome_completo)
@section('page-title', $recluso->nome_completo)
@section('breadcrumb', 'Dashboard / Reclusos / Detalhe')

@section('content')
<div class="space-y-4">
    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('reclusos.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Voltar à listagem
        </a>
        @can('update', $recluso)
        <a href="{{ route('reclusos.edit', $recluso) }}"
           class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-500 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors justify-center shadow-sm">
            <i data-lucide="pencil" class="h-4 w-4"></i>
            Editar
        </a>
        @endcan
    </div>

    {{-- Cabecalho com foto e dados principais --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row gap-5 items-start">
            @if ($recluso->fotografia)
                <img src="{{ Storage::url($recluso->fotografia) }}" class="h-24 w-24 rounded-full object-cover shrink-0">
            @else
                <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-2xl font-medium shrink-0">
                    {{ strtoupper(substr($recluso->nome_completo, 0, 1)) }}
                </div>
            @endif

            <div class="flex-1 min-w-0">
                <h2 class="text-xl font-semibold text-gray-800">{{ $recluso->nome_completo }}</h2>
                <p class="text-sm text-gray-500">BI: {{ $recluso->bi }}</p>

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

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 mt-4 text-sm">
                    <div class="flex justify-between sm:justify-start sm:gap-2">
                        <dt class="text-gray-500">Data de Nascimento</dt>
                        <dd class="text-gray-800">{{ $recluso->data_nascimento->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex justify-between sm:justify-start sm:gap-2">
                        <dt class="text-gray-500">Sexo</dt>
                        <dd class="text-gray-800">{{ $recluso->sexo }}</dd>
                    </div>
                    <div class="flex justify-between sm:justify-start sm:gap-2">
                        <dt class="text-gray-500">Nacionalidade</dt>
                        <dd class="text-gray-800">{{ $recluso->nacionalidade }}</dd>
                    </div>
                    <div class="flex justify-between sm:justify-start sm:gap-2">
                        <dt class="text-gray-500">Data de Entrada</dt>
                        <dd class="text-gray-800">{{ $recluso->data_entrada->format('d/m/Y') }}</dd>
                    </div>
                    @if ($recluso->contacto)
                    <div class="flex justify-between sm:justify-start sm:gap-2">
                        <dt class="text-gray-500">Contacto</dt>
                        <dd class="text-gray-800">{{ $recluso->contacto }}</dd>
                    </div>
                    @endif
                </dl>

                @if ($recluso->observacoes)
                <p class="text-sm text-gray-500 mt-4 pt-4 border-t border-gray-100">{{ $recluso->observacoes }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Processos Judiciais --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="scale" class="h-4 w-4 text-gray-400"></i>
            Processos Judiciais ({{ $recluso->processosJudiciais->count() }})
        </h3>
        @forelse ($recluso->processosJudiciais as $processo)
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0 text-sm gap-2">
                <div class="min-w-0">
                    <a href="{{ route('processos.show', $processo) }}" class="text-gray-800 font-medium hover:text-brand-600">{{ $processo->numero_processo }} — {{ $processo->crime->nome }}</a>
                    <p class="text-gray-500 text-xs">{{ $processo->tribunal }} &middot; {{ $processo->data_abertura->format('d/m/Y') }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if ($processo->prisaoPreventiva)
                        @php
                            $corPPRecluso = match($processo->calculoPP['estado']) {
                                'vencido' => 'bg-red-50 text-red-700',
                                'proximo' => 'bg-orange-50 text-orange-700',
                                'sem_prazo' => 'bg-amber-50 text-amber-700',
                                default => 'bg-green-50 text-green-700',
                            };
                        @endphp
                        <a href="{{ route('prisao-preventiva.show', $processo->prisaoPreventiva) }}"
                           class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $corPPRecluso }} hover:opacity-80" title="Ver acompanhamento de Prisão Preventiva">
                            {{ $processo->calculoPP['estadoLabel'] }}
                        </a>
                    @endif
                    <span class="text-xs text-gray-500">{{ $processo->situacaoJuridica?->nome }}</span>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400">Nenhum processo judicial registado.</p>
        @endforelse
    </div>

    {{-- Historico de situacao juridica --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="clipboard-list" class="h-4 w-4 text-gray-400"></i>
            Histórico de Situação Jurídica
        </h3>
        @forelse ($recluso->historicoSituacoes as $historico)
            <div class="flex items-center gap-2 py-2.5 border-b border-gray-50 last:border-0 text-sm">
                <span class="text-gray-500">{{ $historico->situacaoAnterior?->nome ?? 'Inicial' }}</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-gray-300"></i>
                <span class="text-gray-800 font-medium">{{ $historico->situacaoNova?->nome }}</span>
                <span class="text-xs text-gray-400 ml-auto">{{ $historico->data_alteracao->format('d/m/Y H:i') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Sem alterações registadas.</p>
        @endforelse
    </div>

    {{-- Movimentacoes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="arrow-left-right" class="h-4 w-4 text-gray-400"></i>
            Movimentações
        </h3>
        @forelse ($recluso->movimentacoes as $mov)
            <div class="py-2.5 border-b border-gray-50 last:border-0 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-800 font-medium">{{ $mov->tipo }}</span>
                    <span class="text-xs text-gray-400">{{ $mov->data_movimentacao->format('d/m/Y H:i') }}</span>
                </div>
                <p class="text-gray-500 text-xs mt-0.5">{{ $mov->descricao }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-400">Sem movimentações registadas.</p>
        @endforelse
    </div>

    {{-- Visitas --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
            <i data-lucide="users-round" class="h-4 w-4 text-gray-400"></i>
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
@endsection
