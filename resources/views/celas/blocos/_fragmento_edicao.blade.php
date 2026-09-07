<form method="POST" action="{{ route('celas.blocos.update', $bloco) }}">
    @csrf @method('PUT')
    <div class="space-y-4">
        @include('celas.blocos._campos')
    </div>
    <div class="flex gap-3 justify-end mt-6 pt-6 border-t border-gray-100">
        <button type="button" class="js-bloco-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
            Cancelar
        </button>
        <button type="submit" class="js-bloco-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
            <i data-lucide="save" class="h-4 w-4"></i> <span class="js-bloco-guardar-texto">Guardar</span>
        </button>
    </div>
</form>
