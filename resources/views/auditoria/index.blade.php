@extends('layouts.app')

@section('title', 'Auditoria')
@section('page-title', 'Auditoria')
@section('breadcrumb', 'Dashboard / Auditoria')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Auditoria</h1>
        <p class="text-sm text-gray-500 mt-0.5">{{ $logs->total() }} evento(s) registado(s) &middot; histórico completo e imutável</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('auditoria.index') }}" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <select name="user_id" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Todos os utilizadores</option>
                    @foreach ($utilizadores as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
                <select name="acao" class="rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <option value="">Todas as ações</option>
                    @foreach ($acoesDisponiveis as $a)
                        <option value="{{ $a }}" {{ request('acao') === $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">De</label>
                    <input type="date" name="data_inicio" value="{{ request('data_inicio') }}"
                           class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Até</label>
                    <input type="date" name="data_fim" value="{{ request('data_fim') }}"
                           class="data-pt w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                </div>
            </div>
            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors min-h-[44px]">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtrar
            </button>
        </form>
    </div>

    <div class="space-y-2.5 lg:space-y-0 lg:bg-white lg:rounded-xl lg:border lg:border-gray-200 lg:overflow-hidden">
        <div class="hidden lg:grid lg:grid-cols-[140px_160px_170px_1fr_110px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Data/Hora</span>
            <span>Utilizador</span>
            <span>Ação</span>
            <span>Descrição</span>
            <span>IP</span>
        </div>

        @forelse ($logs as $log)
            {{-- Cartao mobile --}}
            <div class="lg:hidden bg-white rounded-xl border border-gray-200 p-3.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-medium text-gray-800">{{ $log->user->name ?? '—' }}</span>
                    <span class="text-xs text-gray-400 shrink-0">{{ $log->data_hora->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex items-center gap-2 mt-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700">
                        {{ $log->acao }}
                    </span>
                    @if ($log->endereco_ip)
                        <span class="text-[11px] text-gray-400">{{ $log->endereco_ip }}</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500 mt-1.5">{{ $log->descricao }}</p>
            </div>

            {{-- Linha desktop --}}
            <div class="hidden lg:grid lg:grid-cols-[140px_160px_170px_1fr_110px] gap-4 items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <span class="text-xs text-gray-500">{{ $log->data_hora->format('d/m/Y H:i') }}</span>
                <span class="text-sm text-gray-700 font-medium truncate">{{ $log->user->name ?? '—' }}</span>
                <span class="inline-flex w-fit items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700">
                    {{ $log->acao }}
                </span>
                <span class="text-sm text-gray-600 truncate">{{ $log->descricao }}</span>
                <span class="text-xs text-gray-400">{{ $log->endereco_ip ?? '—' }}</span>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-gray-200 lg:border-0 lg:rounded-none px-4 py-12 text-center text-sm text-gray-500">Nenhum evento encontrado.</div>
        @endforelse
    </div>

    @if ($logs->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $logs->links('pagination.sigep', ['itemLabel' => 'eventos']) }}
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-pt', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
    }
});
</script>
@endsection
