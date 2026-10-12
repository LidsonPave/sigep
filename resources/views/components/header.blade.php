<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-6 sticky top-0 z-20">
    <div class="flex items-center gap-3 flex-1 min-w-0">
        <button id="sidebar-toggle" type="button" class="lg:hidden inline-flex items-center justify-center h-9 w-9 rounded-md text-gray-500 hover:bg-gray-100">
            <span class="sr-only">Abrir menu</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div class="min-w-0">
            <p class="text-base font-semibold text-gray-800 leading-tight truncate">@yield('page-title', 'Dashboard')</p>
            <p class="text-xs text-gray-400 mt-0.5 truncate">@yield('breadcrumb', 'SIGEP')</p>
        </div>
    </div>

    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        @can('consultar')
        <div class="relative">
            <button id="bell-toggle" type="button" class="relative inline-flex items-center justify-center h-10 w-10 rounded-full hover:bg-gray-50 transition-colors">
                <span class="sr-only">Alertas</span>
                <i data-lucide="bell" class="h-5 w-5 text-gray-500"></i>
                <span id="bell-badge" class="absolute top-1 right-1 h-4 min-w-[16px] px-1 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white {{ $alertasCount > 0 ? '' : 'hidden' }}">
                    {{ $alertasCount > 99 ? '99+' : $alertasCount }}
                </span>
            </button>

            <div id="bell-dropdown" class="hidden fixed sm:absolute left-1/2 sm:left-auto -translate-x-1/2 sm:translate-x-0 right-auto sm:right-0 top-16 sm:top-auto sm:mt-2 w-[calc(100vw-1.5rem)] sm:w-80 max-w-sm bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden z-30">
                <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between bg-gray-50/60">
                    <p class="text-sm font-semibold text-gray-800">Alertas</p>
                    <span class="text-xs text-gray-500">{{ $alertasCount }} pendente(s)</span>
                </div>

                <div class="max-h-80 overflow-y-auto">
                    @forelse ($alertasRecentes as $pp)
                        @php
                            $corAlertaSino = match($pp->calculo['estado']) {
                                'vencido' => 'bg-red-50 text-red-700',
                                'proximo' => 'bg-orange-50 text-orange-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <a href="{{ route('prisao-preventiva.show', $pp) }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ $pp->processo->recluso->nome_completo }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $pp->processo->numero_processo }}</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[11px] font-medium {{ $corAlertaSino }}">
                                {{ $pp->calculo['estadoLabel'] }}
                            </span>
                        </a>
                    @empty
                        <div class="px-4 py-6 text-center text-sm text-gray-400">Sem alertas pendentes.</div>
                    @endforelse
                </div>

                <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50/60">
                    <a href="{{ route('alertas.index') }}" class="flex items-center justify-center gap-1.5 text-sm text-brand-600 hover:text-brand-700 font-medium py-1">
                        Ver todos os alertas
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>
        </div>
        @endcan

        <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>

        <div class="relative">
            <button id="user-menu-toggle" type="button" class="flex items-center gap-2.5 rounded-lg pl-1 pr-2 py-1 hover:bg-gray-50 transition-colors">
                @if (auth()->user()?->foto)
                    <img src="{{ Storage::url(auth()->user()->foto) }}" class="h-9 w-9 rounded-full object-cover shrink-0">
                @else
                    <div class="h-9 w-9 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-medium shrink-0">
                        {{ auth()->user() ? strtoupper(substr(auth()->user()->name,0,1)) : 'U' }}
                    </div>
                @endif
                <div class="hidden sm:block text-left">
                    <p class="text-sm font-medium text-gray-700 leading-tight">{{ auth()->user()->name ?? 'Utilizador' }}</p>
                    <p class="text-xs text-gray-400 leading-tight">{{ auth()->user()->role?->nome ?? 'Perfil' }}</p>
                </div>
                <i data-lucide="chevron-down" class="hidden sm:block h-4 w-4 text-gray-400"></i>
            </button>

            <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden z-30">
                <div class="px-4 py-3.5 border-b border-gray-100 bg-gray-50/60 flex items-center gap-3">
                    @if (auth()->user()?->foto)
                        <img src="{{ Storage::url(auth()->user()->foto) }}" class="h-10 w-10 rounded-full object-cover shrink-0">
                    @else
                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-medium shrink-0">
                            {{ auth()->user() ? strtoupper(substr(auth()->user()->name,0,1)) : 'U' }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ auth()->user()->name ?? 'Utilizador' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->role?->nome ?? 'Perfil' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="py-1.5">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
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

    // Toast critico auto-contido: nao depende de nenhuma funcao definida noutro ficheiro
    // (a causa do bug anterior era exactamente essa dependencia - este script corre antes
    // de mostrarToast() estar definida mais abaixo na pagina, por isso falhava sempre).
    function exibirToastCriticoVencidos(mensagem, link) {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed top-4 right-4 z-50 flex flex-col gap-2 w-[calc(100%-2rem)] sm:w-auto sm:max-w-sm';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = 'bg-red-600 text-white rounded-lg shadow-lg px-4 py-3 flex items-start gap-2.5 opacity-0 -translate-y-2 transition-all duration-300';
        toast.innerHTML =
            '<i data-lucide="alert-triangle" class="h-4 w-4 mt-0.5 shrink-0"></i>' +
            '<div class="flex-1 min-w-0">' +
                '<p class="text-sm">' + mensagem + '</p>' +
                (link ? '<a href="' + link + '" class="text-xs underline opacity-90 hover:opacity-100">Ver detalhes</a>' : '') +
            '</div>' +
            '<button type="button" class="toast-fechar shrink-0 opacity-70 hover:opacity-100">' +
                '<i data-lucide="x" class="h-3.5 w-3.5"></i>' +
            '</button>';

        container.appendChild(toast);
        if (window.lucide) lucide.createIcons();
        toast.querySelector('.toast-fechar').addEventListener('click', () => toast.remove());
        requestAnimationFrame(() => toast.classList.remove('opacity-0', '-translate-y-2'));
        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 6000);
    }

    // Aviso critico: uma vez por sessao de navegador (nao por sempre), sempre que houver
    // pelo menos 1 processo vencido. sessionStorage limpa-se sozinho ao fechar o separador/
    // browser, por isso o aviso volta a aparecer na proxima vez que o utilizador entrar de novo.
    (function verificarNoCarregamento() {
        const vencidosAgora = {{ $alertasVencidosCount }};
        const jaAvisadoNestaSessao = sessionStorage.getItem(CHAVE_TOAST_VENCIDOS);

        if (vencidosAgora > 0 && !jaAvisadoNestaSessao) {
            exibirToastCriticoVencidos(
                'Existem ' + vencidosAgora + ' processo(s) com prazo de prisão preventiva vencido.',
                '{{ route('alertas.index') }}'
            );
            sessionStorage.setItem(CHAVE_TOAST_VENCIDOS, '1');
        }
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

            if (dados.vencidos > ultimoVencidos) {
                exibirToastCriticoVencidos(
                    'Existem ' + dados.vencidos + ' processo(s) com prazo de prisão preventiva vencido.',
                    '{{ route('alertas.index') }}'
                );
                sessionStorage.setItem(CHAVE_TOAST_VENCIDOS, '1');
            }
            ultimoVencidos = dados.vencidos;
        } catch (e) {
            // Falha de rede silenciosa: nao interromper a experiencia do utilizador.
        }
    }

    setInterval(verificarAlertas, 3 * 60 * 1000);
})();
</script>
