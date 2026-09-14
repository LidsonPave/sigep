@extends('layouts.app')

@section('title', 'Editar Movimentação')
@section('page-title', 'Editar Movimentação')
@section('breadcrumb', 'Dashboard / Movimentações / Editar')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6 max-w-2xl mx-auto">
    <form method="POST" action="{{ route('movimentacoes.update', $movimentacao) }}" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Recluso</label>
            <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500">
                {{ $movimentacao->recluso?->nome_completo ?? 'Recluso removido' }}{{ $movimentacao->recluso ? ' (' . $movimentacao->recluso->bi . ')' : '' }}
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo *</label>
            <select name="tipo" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @foreach (['Entrada', 'Saída Temporária', 'Regresso de Saída', 'Transferência Interna', 'Transferência', 'Alteração Jurídica', 'Libertação', 'Outro'] as $tipoOpcao)
                    <option value="{{ $tipoOpcao }}" {{ old('tipo', $movimentacao->tipo) === $tipoOpcao ? 'selected' : '' }}>{{ $tipoOpcao }}</option>
                @endforeach
            </select>
            @error('tipo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descrição *</label>
            <input type="text" name="descricao" value="{{ old('descricao', $movimentacao->descricao) }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('descricao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Origem</label>
                <input type="text" name="origem" value="{{ old('origem', $movimentacao->origem) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Destino</label>
                <input type="text" name="destino" value="{{ old('destino', $movimentacao->destino) }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data/Hora *</label>
            <input type="datetime-local" name="data_movimentacao"
                   value="{{ old('data_movimentacao', \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('Y-m-d\TH:i')) }}"
                   max="{{ now()->format('Y-m-d\TH:i') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            @error('data_movimentacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
            <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $movimentacao->observacoes) }}</textarea>
        </div>

        <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
            <a href="{{ route('movimentacoes.show', $movimentacao) }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg">Cancelar</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="save" class="h-4 w-4"></i> Guardar
            </button>
        </div>
    </form>
</div>
@endsection
