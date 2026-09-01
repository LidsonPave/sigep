<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-6 sticky top-0 z-20">
    <div class="flex items-center gap-3">
        <button id="sidebar-toggle" type="button" class="lg:hidden inline-flex items-center justify-center h-9 w-9 rounded-md text-gray-500 hover:bg-gray-100">
            <span class="sr-only">Abrir menu</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div>
            <p class="text-sm font-medium text-gray-800">@yield('page-title', 'Dashboard')</p>
            <p class="text-xs text-gray-400">@yield('breadcrumb', 'SIGEP')</p>
        </div>
    </div>

    <div class="relative">
        <button id="user-menu-toggle" type="button" class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-gray-50 transition-colors">
            <div class="hidden sm:block text-right">
                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Utilizador' }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()->role?->nome ?? 'Perfil' }}</p>
            </div>
            <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-medium shrink-0">
                {{ auth()->user() ? strtoupper(substr(auth()->user()->name,0,1)) : 'U' }}
            </div>
            <i data-lucide="chevron-down" class="hidden sm:block h-4 w-4 text-gray-400"></i>
        </button>

        <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-lg border border-gray-200 shadow-lg py-1.5 z-30">
            <div class="px-3.5 py-2 border-b border-gray-100 sm:hidden">
                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Utilizador' }}</p>
                <p class="text-xs text-gray-400">{{ auth()->user()->role?->nome ?? 'Perfil' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                    Sair
                </button>
            </form>
        </div>
    </div>
</header>

<script>
(function () {
    const toggle = document.getElementById('user-menu-toggle');
    const dropdown = document.getElementById('user-menu-dropdown');
    if (!toggle || !dropdown) return;

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && !toggle.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
})();
</script>
