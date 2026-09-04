@extends('layouts.app')

@section('title', 'Alertas')
@section('page-title', 'Alertas')
@section('breadcrumb', 'Dashboard / Alertas')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">Alertas</h1>
        <p class="text-sm text-gray-500">{{ $alertas->count() }} caso(s) a acompanhar</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden lg:grid lg:grid-cols-[1.3fr_1fr_150px_120px_90px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso / Processo</span>
            <span>Fase Atual</span>
            <span>Estado</span>
            <span>Data</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($alertas as $pp)
            @php
                $corAlerta = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-500',
                    'proximo' => 'bg-orange-500',
                    default => 'bg-amber-400',
                };
                $corBadge = match($pp->calculo['estado']) {
                    'vencido' => 'bg-red-50 text-red-700',
                    'proximo' => 'bg-orange-50 text-orange-700',
                    default => 'bg-amber-50 text-amber-700',
                };
            @endphp
            <a href="{{ route('prisao-preventiva.show', $pp) }}" class="flex border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <div class="w-1 shrink-0 {{ $corAlerta }}"></div>
                <div class="flex-1 flex flex-col lg:grid lg:grid-cols-[1.3fr_1fr_150px_120px_90px] gap-1 lg:gap-4 lg:items-center px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $pp->processo->recluso->nome_completo }}</p>
                        <p class="text-xs text-gray-400">{{ $pp->processo->numero_processo }}</p>
                    </div>
                    <p class="text-sm text-gray-600">{{ $pp->calculo['fase'] }}</p>
                    <span class="inline-flex w-fit items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $corBadge }}">
                        {{ $pp->calculo['estadoLabel'] }}
                    </span>
                    <p class="text-sm text-gray-500">{{ $pp->calculo['dataLimite'] ? $pp->calculo['dataLimite']->format('d/m/Y') : '—' }}</p>
                    <div class="hidden lg:flex justify-end">
                        <i data-lucide="chevron-right" class="h-4 w-4 text-gray-300"></i>
                    </div>
                </div>
            </a>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Sem alertas pendentes — tudo dentro do prazo.</div>
        @endforelse
    </div>
</div>
@endsection
