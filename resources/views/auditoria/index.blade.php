@extends('layouts.app')

@section('title', 'Auditoria')
@section('page-title', 'Auditoria')
@section('breadcrumb', 'Dashboard / Auditoria')

@section('content')
<div class="space-y-4">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">Auditoria</h1>
        <p class="text-sm text-gray-500">{{ $logs->total() }} evento(s) registado(s)</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('auditoria.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <select name="user_id" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todos os utilizadores</option>
                @foreach ($utilizadores as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
            <select name="acao" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Todas as ações</option>
                @foreach ($acoesDisponiveis as $a)
                    <option value="{{ $a }}" {{ request('acao') === $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
            <input type="date" name="data_inicio" value="{{ request('data_inicio') }}" placeholder="De"
                   class="data-pt rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <input type="date" name="data_fim" value="{{ request('data_fim') }}" placeholder="Até"
                   class="data-pt rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i data-lucide="filter" class="h-4 w-4"></i> Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="hidden lg:grid lg:grid-cols-[140px_160px_180px_1fr_110px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Data/Hora</span>
            <span>Utilizador</span>
            <span>Ação</span>
            <span>Descrição</span>
            <span>IP</span>
        </div>

        @forelse ($logs as $log)
            <div class="flex flex-col lg:grid lg:grid-cols-[140px_160px_180px_1fr_110px] gap-1 lg:gap-4 lg:items-center px-4 py-3 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <span class="text-xs text-gray-500">{{ $log->data_hora->format('d/m/Y H:i') }}</span>
                <span class="text-sm text-gray-700 font-medium">{{ $log->user->name ?? '—' }}</span>
                <span class="inline-flex w-fit items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700">
                    {{ $log->acao }}
                </span>
                <span class="text-sm text-gray-600">{{ $log->descricao }}</span>
                <span class="text-xs text-gray-400">{{ $log->endereco_ip ?? '—' }}</span>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500">Nenhum evento encontrado.</div>
        @endforelse
    </div>

    @if ($logs->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        flatpickr('.data-pt', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y', maxDate: 'today' });
    }
});
</script>
@endsection
