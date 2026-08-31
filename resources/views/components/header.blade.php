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

    <div class="flex items-center gap-3">
        <div class="hidden sm:block text-right">
            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Utilizador' }}</p>
            <p class="text-xs text-gray-400">Perfil</p>
        </div>
        <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-medium">
            {{ auth()->user() ? strtoupper(substr(auth()->user()->name,0,1)) : 'U' }}
        </div>
    </div>
</header>
