@extends('layouts.app')

@section('title', 'Nova Movimentação')
@section('page-title', 'Nova Movimentação')
@section('breadcrumb', 'Dashboard / Movimentações / Nova')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('movimentacoes.store') }}" class="space-y-4">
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

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
            <select name="tipo" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <option value="">Selecione</option>
                @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Outro'] as $tipoOpcao)
                    <option value="{{ $tipoOpcao }}" {{ old('tipo') === $tipoOpcao ? 'selected' : '' }}>{{ $tipoOpcao }}</option>
                @endforeach
            </select>
            @error('tipo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descrição *</label>
            <input type="text" name="descricao" value="{{ old('descricao') }}" placeholder="Ex: Saída para audiência no Tribunal de Beira"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('descricao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Origem</label>
                <input type="text" name="origem" value="{{ old('origem') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Destino</label>
                <input type="text" name="destino" value="{{ old('destino') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data/Hora *</label>
            <input type="datetime-local" name="data_movimentacao" value="{{ old('data_movimentacao', now()->format('Y-m-d\TH:i')) }}"
                   max="{{ now()->format('Y-m-d\TH:i') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('data_movimentacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
        </div>

        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('movimentacoes.index') }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Registar Movimentação
            </button>
        </div>
    </form>
</div>
@endsection
