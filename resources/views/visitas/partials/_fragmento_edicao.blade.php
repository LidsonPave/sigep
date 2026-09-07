<form method="POST" action="{{ route('visitas.update', $visita) }}" class="space-y-4">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Recluso</label>
        <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-500">
            {{ $visita->recluso->nome_completo }} ({{ $visita->recluso->bi }})
        </div>
    </div>

    @include('visitas.partials.campos-visitante', ['visitanteAtual' => $visita->visitante])

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data da Visita <span class="text-red-500">*</span></label>
            <input type="date" name="data_visita" value="{{ old('data_visita', $visita->data_visita->format('Y-m-d')) }}"
                   min="{{ now()->subDays(2)->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}"
                   class="data-pt-visita w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <p id="erro-data_visita">@error('data_visita')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Entrada <span class="text-red-500">*</span></label>
            <input type="time" name="hora_entrada" value="{{ old('hora_entrada', substr($visita->hora_entrada, 0, 5)) }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <p id="erro-hora_entrada">@error('hora_entrada')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Saída</label>
            <input type="time" name="hora_saida" value="{{ old('hora_saida', $visita->hora_saida ? substr($visita->hora_saida, 0, 5) : '') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <p id="erro-hora_saida">@error('hora_saida')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Observações</label>
        <textarea name="observacoes" rows="3" placeholder="Opcional" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $visita->observacoes) }}</textarea>
    </div>

    <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
        <button type="button" class="js-visita-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
            Cancelar
        </button>
        <button type="submit" class="js-visita-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
            <i data-lucide="save" class="h-4 w-4"></i> <span class="js-visita-guardar-texto">Guardar</span>
        </button>
    </div>
</form>
