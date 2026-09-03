@extends('layouts.app')

@section('title', 'Prisão Preventiva')
@section('page-title', 'Prisão Preventiva')
@section('breadcrumb', 'Dashboard / Prisão Preventiva')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">Prisão Preventiva</h1>
        <p class="text-sm text-gray-500">{{ $registos->count() }} processo(s) em acompanhamento</p>
    </div>

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800 flex items-start gap-2.5">
        <i data-lucide="info" class="h-4 w-4 mt-0.5 shrink-0"></i>
        <p>Para iniciar o acompanhamento de um novo processo, abre o Processo Judicial correspondente e usa o botão "Iniciar Acompanhamento de Prisão Preventiva".</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_1fr_160px_140px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso</span>
            <span>Fase</span>
            <span>Estado</span>
            <span>Data Limite</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($registos as $pp)
            @php
                $corBadge = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-amber-50 text-amber-700',
                    'dentro_prazo' => 'bg-green-50 text-green-700',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <div class="flex flex-col md:grid md:grid-cols-[1fr_1fr_160px_140px_90px] gap-2 md:gap-4 md:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <a href="{{ route('prisao-preventiva.show', $pp) }}" class="text-sm font-medium text-gray-800 hover:text-brand-600">
                    {{ $pp->processo->recluso->nome_completo }}
                </a>
                <span class="text-sm text-gray-600">{{ $pp->calculo['fase'] }}</span>
                <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corBadge }}">
                    {{ $pp->calculo['estadoLabel'] }}
                </span>
                <span class="text-sm text-gray-500">{{ $pp->calculo['dataLimite'] ? $pp->calculo['dataLimite']->format('d/m/Y') : '—' }}</span>
                <div class="flex items-center gap-1.5 md:justify-end">
                    <a href="{{ route('prisao-preventiva.show', $pp) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                    </a>
                    @can('update', $pp)
                    <a href="{{ route('prisao-preventiva.edit', $pp) }}" class="h-7 w-7 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar">
                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                    </a>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhum processo em acompanhamento ainda.</div>
        @endforelse
    </div>
</div>
@endsection
