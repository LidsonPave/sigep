<h2 class="text-xl font-semibold text-gray-800 mb-1">Entrar</h2>
<p class="text-sm text-gray-500 mb-6">Faça login para acessar o sistema</p>

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 flex items-start gap-2">
        <i data-lucide="alert-circle" class="h-4 w-4 mt-0.5 shrink-0"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">E-mail</label>
        <div class="relative">
            <i data-lucide="mail" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                   placeholder="exemplo@email.com"
                   class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-3 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white transition-colors">
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Palavra-passe</label>
        <div class="relative">
            <i data-lucide="lock" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
            <input type="password" name="password" id="password" required
                   placeholder="••••••••"
                   class="w-full rounded-lg border border-gray-300 bg-gray-50 pl-10 pr-3 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white transition-colors">
        </div>
    </div>

    <div class="flex items-center justify-between text-sm">
        <label class="flex items-center gap-2 text-gray-600 select-none">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
            Lembrar-me
        </label>
    </div>

    <button type="submit"
            class="w-full bg-brand-600 hover:bg-brand-700 active:bg-brand-700 text-white text-sm font-medium py-2.5 rounded-lg transition-colors shadow-sm shadow-brand-900/10">
        Entrar
    </button>
</form>
