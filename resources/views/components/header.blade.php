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

    <div class="flex items-center gap-1">
        @can('consultar')
        <div class="relative">
            <button id="bell-toggle" type="button" class="relative inline-flex items-center justify-center h-9 w-9 rounded-full hover:bg-gray-50 transition-colors">
                <span class="sr-only">Alertas</span>
                <i data-lucide="bell" class="h-5 w-5 text-gray-500"></i>
                <span id="bell-badge" class="absolute -top-0.5 -right-0.5 h-4 min-w-[16px] px-1 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center {{ $alertasCount > 0 ? '' : 'hidden' }}">
                    {{ $alertasCount > 99 ? '99+' : $alertasCount }}
                </span>
            </button>

            <div id="bell-dropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-lg border border-gray-200 shadow-lg py-1.5 z-30">
                <div class="px-3.5 py-2 border-b border-gray-100 flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-700">Alertas</p>
                    <span class="text-xs text-gray-400">{{ $alertasCount }} pendente(s)</span>
                </div>

                @forelse ($alertasRecentes as $pp)
                    @php
                        $corAlertaSino = match($pp->calculo['estado']) {
                            'vencido' => 'bg-red-500',
                            'proximo' => 'bg-orange-500',
                            default => 'bg-amber-400',
                        };
                    @endphp
                    <a href="{{ route('prisao-preventiva.show', $pp) }}" class="flex items-start gap-2.5 px-3.5 py-2 hover:bg-gray-50 transition-colors">
                        <span class="h-2 w-2 rounded-full {{ $corAlertaSino }} mt-1.5 shrink-0"></span>
                        <div class="min-w-0">
                            <p class="text-sm text-gray-700 truncate">{{ $pp->processo->recluso->nome_completo }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $pp->calculo['estadoLabel'] }}</p>
                        </div>
                    </a>
                @empty
                    <div class="px-3.5 py-4 text-center text-sm text-gray-400">Sem alertas pendentes.</div>
                @endforelse

                <div class="px-3.5 pt-1.5 mt-1 border-t border-gray-100">
                    <a href="{{ route('alertas.index') }}" class="block text-center text-sm text-brand-600 hover:text-brand-700 font-medium py-1.5">
                        Ver todos os alertas
                    </a>
                </div>
            </div>
        </div>
        @endcan

        <div class="relative">
            <button id="user-menu-toggle" type="button" class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-gray-50 transition-colors">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Utilizador' }}</p>
                    <p class="text-xs text-gray-400">{{ auth()->user()->role?->nome ?? 'Perfil' }}</p>
                </div>
                @if (auth()->user()?->foto)
                    <img src="{{ Storage::url(auth()->user()->foto) }}" class="h-9 w-9 rounded-full object-cover shrink-0">
                @else
                    <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-medium shrink-0">
                        {{ auth()->user() ? strtoupper(substr(auth()->user()->name,0,1)) : 'U' }}
                    </div>
                @endif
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

(function () {
    // Chaves de localStorage associadas ao ID do utilizador com sessao iniciada,
    // para nao "herdar" o estado de visto de outro utilizador no mesmo telemovel/browser.
    const USER_ID = '{{ auth()->id() }}';
    const CHAVE_VISTO = 'sigep_alertas_vistos_' + USER_ID;
    const CHAVE_TOAST_VENCIDOS = 'sigep_toast_vencidos_' + USER_ID;

    const bellToggle = document.getElementById('bell-toggle');
    const bellDropdown = document.getElementById('bell-dropdown');
    const badge = document.getElementById('bell-badge');

    function marcarComoVisto() {
        if (!badge) return;
        localStorage.setItem(CHAVE_VISTO, badge.textContent.trim());
        badge.classList.add('hidden');
    }

    // Ao carregar a pagina: se a contagem actual (do servidor) for igual a ultima vista POR ESTE utilizador, mantem escondido.
    if (badge && !badge.classList.contains('hidden')) {
        const visto = localStorage.getItem(CHAVE_VISTO);
        if (visto !== null && visto === badge.textContent.trim()) {
            badge.classList.add('hidden');
        }
    }

    if (bellToggle && bellDropdown) {
        bellToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const aAbrir = bellDropdown.classList.contains('hidden');
            bellDropdown.classList.toggle('hidden');
            if (aAbrir) {
                marcarComoVisto();
            }
        });
        document.addEventListener('click', (e) => {
            if (!bellDropdown.contains(e.target) && !bellToggle.contains(e.target)) {
                bellDropdown.classList.add('hidden');
            }
        });
    }

    // Verificar em CADA carregamento de pagina (nao so no login) se ha alertas criticos novos
    // desde a ultima vez que este utilizador foi avisado, e mostrar toast se sim.
    (function verificarNoCarregamento() {
        const vencidosAgora = {{ $alertasVencidosCount }};
        const ultimoAvisado = localStorage.getItem(CHAVE_TOAST_VENCIDOS);

        if (ultimoAvisado !== null && vencidosAgora > parseInt(ultimoAvisado, 10) && window.mostrarToast) {
            window.mostrarToast(
                'Existem ' + vencidosAgora + ' processo(s) com prazo de prisão preventiva vencido.',
                'critico',
                '{{ route('alertas.index') }}'
            );
        }
        localStorage.setItem(CHAVE_TOAST_VENCIDOS, String(vencidosAgora));
    })();

    let ultimoVencidos = {{ $alertasVencidosCount }};

    async function verificarAlertas() {
        try {
            const resp = await fetch('{{ route('alertas.verificar') }}', { headers: { 'Accept': 'application/json' } });
            if (!resp.ok) return;
            const dados = await resp.json();

            if (badge) {
                const visto = localStorage.getItem(CHAVE_VISTO);
                const atual = String(dados.total);
                if (dados.total > 0 && visto !== atual) {
                    badge.textContent = dados.total > 99 ? '99+' : dados.total;
                    badge.classList.remove('hidden');
                } else if (dados.total === 0) {
                    badge.classList.add('hidden');
                }
            }

            if (dados.vencidos > ultimoVencidos && window.mostrarToast) {
                window.mostrarToast(
                    'Existem ' + dados.vencidos + ' processo(s) com prazo de prisão preventiva vencido.',
                    'critico',
                    '{{ route('alertas.index') }}'
                );
                localStorage.setItem(CHAVE_TOAST_VENCIDOS, String(dados.vencidos));
            }
            ultimoVencidos = dados.vencidos;
        } catch (e) {
            // Falha de rede silenciosa: nao interromper a experiencia do utilizador.
        }
    }

    setInterval(verificarAlertas, 3 * 60 * 1000);
})();
</script>
