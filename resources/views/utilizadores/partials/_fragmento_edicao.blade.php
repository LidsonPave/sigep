<form method="POST" action="{{ route('utilizadores.update', $user) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf @method('PUT')
    @include('utilizadores.partials.campos')
    <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
        <button type="button" class="js-user-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
            Cancelar
        </button>
        <button type="submit" class="js-user-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
            <i data-lucide="save" class="h-4 w-4"></i> <span class="js-user-guardar-texto">Guardar</span>
        </button>
    </div>
</form>
