<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-navy-900 text-gray-200 flex flex-col transform -translate-x-full transition-transform duration-200 ease-in-out lg:sticky lg:h-dvh lg:translate-x-0 lg:shrink-0 lg:self-start">
    <div class="h-16 shrink-0 flex items-center gap-3 px-5 border-b border-white/10">
        @if ($configuracaoInstituicao->logotipo)
            <div class="h-9 w-9 rounded-full flex items-center justify-center overflow-hidden shrink-0">
                <img src="{{ Storage::url($configuracaoInstituicao->logotipo) }}" class="h-full w-full object-contain">
            </div>
        @else
            <div class="h-9 w-9 rounded-md bg-brand-600 flex items-center justify-center text-white font-semibold text-sm">SG</div>
        @endif
        <div>
            <p class="text-white font-medium leading-tight text-sm">SIGEP</p>
            <p class="text-[11px] text-gray-400 leading-tight">Sistema de Gestão Penal</p>
        </div>
    </div>

    <div class="min-h-0 flex flex-1 flex-col overflow-y-auto">
    <nav class="flex grow shrink-0 flex-col justify-between gap-1.5 pt-5 pb-3 px-2.5 text-sm *:shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('dashboard') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="layout-dashboard" class="h-5 w-5 shrink-0"></i>
            <span>Dashboard</span>
        </a>

        @can('consultar')
        <p class="px-3.5 pt-3 pb-1 text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Operacional</p>

        <div>
            <button type="button" id="reclusos-toggle"
                    class="w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('reclusos.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <i data-lucide="users" class="h-5 w-5 shrink-0"></i>
                    <span>Reclusos</span>
                </span>
                <i data-lucide="chevron-down" id="reclusos-chevron"
                   class="h-4 w-4 shrink-0 transition-transform {{ request()->routeIs('reclusos.*') ? '' : '-rotate-90' }}"></i>
            </button>
            <div id="reclusos-submenu" class="{{ request()->routeIs('reclusos.*') ? '' : 'hidden' }} mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">
                <a href="{{ route('reclusos.index') }}"
                   class="flex items-center gap-2 px-3 py-1.5 rounded-md text-sm {{ request()->routeIs('reclusos.*') && ! request()->filled('situacao_juridica_id') ? 'bg-navy-700 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="list" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Todos</span>
                </a>
                <a href="{{ route('reclusos.index', ['situacao_juridica_id' => 1]) }}"
                   class="flex items-center gap-2 px-3 py-1.5 rounded-md text-sm {{ request()->routeIs('reclusos.*') && request('situacao_juridica_id') == 1 ? 'bg-navy-700 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="timer" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Preventivos</span>
                </a>
                <a href="{{ route('reclusos.index', ['situacao_juridica_id' => 2]) }}"
                   class="flex items-center gap-2 px-3 py-1.5 rounded-md text-sm {{ request()->routeIs('reclusos.*') && request('situacao_juridica_id') == 2 ? 'bg-navy-700 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="scale" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Condenados</span>
                </a>
                <a href="{{ route('reclusos.index', ['situacao_juridica_id' => 3]) }}"
                   class="flex items-center gap-2 px-3 py-1.5 rounded-md text-sm {{ request()->routeIs('reclusos.*') && request('situacao_juridica_id') == 3 ? 'bg-navy-700 text-white' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="door-open" class="h-3.5 w-3.5 shrink-0"></i>
                    <span>Libertados</span>
                </a>
            </div>
        </div>
        <a href="{{ route('processos.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('processos.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="scale" class="h-5 w-5 shrink-0"></i>
            <span>Processos Judiciais</span>
        </a>
        <a href="{{ route('prisao-preventiva.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('prisao-preventiva.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="timer" class="h-5 w-5 shrink-0"></i>
            <span>Prisão Preventiva</span>
        </a>
        <a href="{{ route('alertas.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('alertas.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="bell-ring" class="h-5 w-5 shrink-0"></i>
            <span>Alertas</span>
        </a>
        <a href="{{ route('celas.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('celas.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="bed" class="h-5 w-5 shrink-0"></i>
            <span>Celas</span>
        </a>
        <a href="{{ route('visitas.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('visitas.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="users-round" class="h-5 w-5 shrink-0"></i>
            <span>Visitas</span>
        </a>
        <a href="{{ route('movimentacoes.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('movimentacoes.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="arrow-left-right" class="h-5 w-5 shrink-0"></i>
            <span>Movimentações</span>
        </a>
        @endcan

        @canany(['ver-relatorios', 'gerir-utilizadores', 'ver-auditoria'])
        <p class="px-3.5 pt-3 pb-1 text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Gestão</p>
        @endcanany

        @can('ver-relatorios')
        <a href="{{ route('relatorios.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('relatorios.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="chart-no-axes-column" class="h-5 w-5 shrink-0"></i>
            <span>Relatórios</span>
        </a>
        @endcan

        @can('gerir-utilizadores')
        <a href="{{ route('utilizadores.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('utilizadores.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="user-cog" class="h-5 w-5 shrink-0"></i>
            <span>Utilizadores</span>
        </a>
        @endcan

        @can('ver-auditoria')
        <a href="{{ route('auditoria.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('auditoria.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="clipboard-list" class="h-5 w-5 shrink-0"></i>
            <span>Auditoria</span>
        </a>
        @endcan

        <a href="{{ route('configuracoes.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md {{ request()->routeIs('configuracoes.*') ? 'bg-navy-700 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <i data-lucide="settings" class="h-5 w-5 shrink-0"></i>
            <span>Configurações</span>
        </a>
    </nav>

    <div class="shrink-0 px-4 py-3.5 border-t border-white/10 text-[11px] text-gray-500">
        SIGEP v1.0 &middot; Ambiente de desenvolvimento
    </div>
    </div>
</aside>

<script>
(function () {
    const toggle = document.getElementById('reclusos-toggle');
    const submenu = document.getElementById('reclusos-submenu');
    const chevron = document.getElementById('reclusos-chevron');
    if (!toggle || !submenu) return;

    toggle.addEventListener('click', () => {
        submenu.classList.toggle('hidden');
        if (chevron) chevron.classList.toggle('-rotate-90');
    });
})();
</script>
