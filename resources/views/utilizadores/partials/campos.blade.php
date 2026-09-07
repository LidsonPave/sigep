<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo <span class="text-red-500">*</span></label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    <p id="erro-name">@error('name')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail <span class="text-red-500">*</span></label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" autocomplete="off"
           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    <p id="erro-email">@error('email')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Fotografia de Perfil</label>
    <div class="flex items-center gap-3">
        @if (isset($user) && $user->foto)
            <img src="{{ Storage::url($user->foto) }}" class="h-14 w-14 rounded-full object-cover shrink-0">
        @else
            <div class="h-14 w-14 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-lg font-medium shrink-0">
                {{ strtoupper(substr($user->name ?? '?', 0, 1)) }}
            </div>
        @endif
        <input type="file" name="foto" accept="image/*"
               class="flex-1 text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-gray-100 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">
    </div>
    <p id="erro-foto">@error('foto')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Perfil <span class="text-red-500">*</span></label>
        <select name="role_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <option value="">Selecione</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                    {{ $role->nome }}
                </option>
            @endforeach
        </select>
        <p id="erro-role_id">@error('role_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Estado <span class="text-red-500">*</span></label>
        <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            <option value="ativo" {{ old('status', $user->status ?? 'ativo') === 'ativo' ? 'selected' : '' }}>Ativo</option>
            <option value="inativo" {{ old('status', $user->status ?? '') === 'inativo' ? 'selected' : '' }}>Inativo</option>
        </select>
        <p id="erro-status">@error('status')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Palavra-passe {{ isset($user) ? '(deixe em branco para manter a atual)' : '' }} {{ isset($user) ? '' : '*' }}
    </label>
    <input type="password" name="password" placeholder="{{ isset($user) ? '••••••••' : 'Mínimo 8 caracteres' }}" autocomplete="new-password"
           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
    <p id="erro-password">@error('password')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>
