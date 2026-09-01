<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do Bloco *</label>
    <input type="text" name="nome" value="{{ old('nome', $bloco->nome ?? '') }}" placeholder="Ex: A, B, C..."
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    @error('nome')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Ocupação *</label>
    <select name="tipo_ocupacao" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        <option value="">Selecione</option>
        @foreach (['Preventivo', 'Condenado'] as $tipo)
            <option value="{{ $tipo }}" {{ old('tipo_ocupacao', $bloco->tipo_ocupacao ?? '') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
        @endforeach
    </select>
    <p class="text-xs text-gray-400 mt-1">Determina o isolamento físico: só reclusos com esta situação jurídica podem ser alocados neste bloco.</p>
    @error('tipo_ocupacao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
    <textarea name="descricao" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('descricao', $bloco->descricao ?? '') }}</textarea>
</div>
