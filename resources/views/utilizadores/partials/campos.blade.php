<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail *</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Perfil *</label>
        <select name="role_id" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <option value="">Selecione</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                    {{ $role->nome }}
                </option>
            @endforeach
        </select>
        @error('role_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
        <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <option value="ativo" {{ old('status', $user->status ?? 'ativo') === 'ativo' ? 'selected' : '' }}>Ativo</option>
            <option value="inativo" {{ old('status', $user->status ?? '') === 'inativo' ? 'selected' : '' }}>Inativo</option>
        </select>
        @error('status')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Palavra-passe {{ isset($user) ? '(deixe em branco para manter a atual)' : '*' }}
    </label>
    <input type="password" name="password" placeholder="{{ isset($user) ? '••••••••' : 'Mínimo 8 caracteres' }}"
           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    @error('password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>
