<div class="mb-8">
    <h2 class="mb-2 text-2xl font-bold text-[#0a2250] sm:text-3xl">Bem-vindo de volta</h2>
    <p class="text-sm text-[#475b80]">Introduza os seus dados para aceder ao sistema.</p>
</div>

@if ($errors->any())
    <div role="alert" class="mb-6 flex items-start gap-2.5 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm text-red-700">
        <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>
        </svg>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
    @csrf

    <div>
        <label for="email" class="mb-2 block text-sm font-semibold text-[#0a2250]">E-mail institucional</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#475b80]"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>
            </svg>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username" placeholder="exemplo@email.com"
                   class="w-full rounded-2xl border border-[#d5e2f5] bg-white py-3.5 pl-11 pr-4 text-sm text-slate-800 transition
                          placeholder:text-[#64789c] focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/15">
        </div>
    </div>

    <div>
        <label for="password" class="mb-2 block text-sm font-semibold text-[#0a2250]">Palavra-passe</label>
        <div class="relative">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-[#475b80]"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            <input type="password" name="password" id="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-2xl border border-[#d5e2f5] bg-white py-3.5 pl-11 pr-12 text-sm text-slate-800 transition
                          placeholder:text-[#64789c] focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/15">

            <button type="button" id="togglePassword" aria-label="Mostrar palavra-passe" aria-pressed="false"
                    class="absolute right-2 top-1/2 -translate-y-1/2 cursor-pointer rounded-lg p-1.5 text-[#475b80] transition hover:text-[#0a2250]">
                <svg id="eyeOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                </svg>
                <svg id="eyeClosed" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/>
                </svg>
            </button>
        </div>
    </div>

    <label class="flex cursor-pointer select-none items-center gap-2.5 text-sm text-slate-600">
        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 accent-blue-700">
        Lembrar-me
    </label>

    <button type="submit"
            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#0a6ae8] to-[#0a55cf] py-4 text-sm font-semibold text-white
                   shadow-lg shadow-blue-700/20 transition hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-blue-500/30">
        Entrar
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 5l7 7-7 7"/>
        </svg>
    </button>
</form>
