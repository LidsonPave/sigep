@extends('layouts.app')

@section('title', 'Nova Visita')
@section('page-title', 'Nova Visita')
@section('breadcrumb', 'Dashboard / Visitas / Nova')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('visitas.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Recluso *</label>
            <select name="recluso_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Selecione</option>
                @foreach ($reclusos as $recluso)
                    <option value="{{ $recluso->id }}" {{ old('recluso_id') == $recluso->id ? 'selected' : '' }}>
                        {{ $recluso->nome_completo }} ({{ $recluso->bi }})
                    </option>
                @endforeach
            </select>
            @error('recluso_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        @include('visitas.partials.campos-visitante')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data da Visita *</label>
                <input type="date" name="data_visita" value="{{ old('data_visita', now()->format('Y-m-d')) }}"
                       min="{{ now()->subDays(2)->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p class="text-xs text-gray-400 mt-1">Só hoje, ontem ou anteontem — este módulo regista visitas já realizadas.</p>
                @error('data_visita')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Entrada *</label>
                <input type="time" name="hora_entrada" value="{{ old('hora_entrada') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('hora_entrada')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Saída</label>
                <input type="time" name="hora_saida" value="{{ old('hora_saida') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('hora_saida')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
        </div>

        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('visitas.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Registar Visita
            </button>
        </div>
    </form>
</div>
@endsection
