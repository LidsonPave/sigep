<h2 class="text-xl font-semibold text-slate-800 mb-1">Entrar</h2>
<p class="text-sm text-slate-500 mb-7">Faça login para acessar o sistema</p>

@if ($errors->any())
    <div class="mb-5 rounded-xl bg-red-50 border border-red-100 px-4 py-3 text-sm text-red-700 flex items-start gap-2.5">
        <i data-lucide="alert-circle" class="h-4 w-4 mt-0.5 shrink-0"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">E-mail</label>
        <div class="relative">
            <i data-lucide="mail" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400"></i>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                   placeholder="exemplo@email.com"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-10 pr-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500 focus:bg-white transition-all">
        </div>
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Palavra-passe</label>
        <div class="relative">
            <i data-lucide="lock" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400"></i>
            <input type="password" name="password" id="password" required
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50/60 pl-10 pr-10 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500 focus:bg-white transition-all">
            <button type="button" id="togglePassword" tabindex="-1"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="eye" id="eyeIcon" class="h-[18px] w-[18px]"></i>
            </button>
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-600 select-none">
        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500/40">
        Lembrar-me
    </label>

    <button type="submit"
            class="w-full bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white text-sm font-semibold py-3 rounded-xl transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/35 hover:-translate-y-0.5 flex items-center justify-center gap-2">
        Entrar
        <i data-lucide="arrow-right" class="h-4 w-4"></i>
    </button>
</form>
