<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Bloco <span class="text-red-500">*</span></label>
    <select name="bloco_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        <option value="">Selecione</option>
        @foreach ($blocos as $b)
            <option value="{{ $b->id }}" {{ old('bloco_id', $cela->bloco_id ?? '') == $b->id ? 'selected' : '' }}>
                Bloco {{ $b->nome }} — {{ $b->sexo }} · {{ $b->tipo_ocupacao }}
            </option>
        @endforeach
    </select>
    <p id="erro-bloco_id">@error('bloco_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Número da Cela <span class="text-red-500">*</span></label>
    <input type="text" name="numero" value="{{ old('numero', $cela->numero ?? '') }}" placeholder="Ex: 01, 02..."
           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    <p id="erro-numero">@error('numero')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Capacidade Máxima <span class="text-red-500">*</span></label>
    <input type="number" name="capacidade_maxima" min="1" max="200" value="{{ old('capacidade_maxima', $cela->capacidade_maxima ?? '') }}"
           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    <p class="text-xs text-gray-400 mt-1">Limite operacional definido pela administração para esta cela.</p>
    <p id="erro-capacidade_maxima">@error('capacidade_maxima')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
    <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        @foreach (['Disponível', 'Ocupada', 'Lotada', 'Manutenção', 'Desativada'] as $s)
            <option value="{{ $s }}" {{ old('status', $cela->status ?? 'Disponível') === $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
    </select>
    <p id="erro-status">@error('status')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
    <textarea name="descricao" rows="2" placeholder="Opcional" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('descricao', $cela->descricao ?? '') }}</textarea>
</div>
