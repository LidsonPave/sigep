<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-gray-50" style="font-size: {{ match(optional(auth()->user()->preferencia)->tamanho_fonte ?? 'normal') { 'pequeno' => '87.5%', 'grande' => '112.5%', default => '100%' } }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIGEP') - Sistema de Gestão Penitenciária</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script>
        // Definida aqui no <head>, corre imediatamente ao carregar - fica disponivel
        // para qualquer script do resto da pagina, sem depender de ordem de carregamento
        // (licao aprendida com o bug do toast). So manipula o DOM quando e chamada, altura
        // em que o modal (definido logo no inicio do <body>) ja existe garantidamente.
        window.confirmarAcao = function (mensagem) {
            return new Promise(function (resolve) {
                const modal = document.getElementById('modal-confirmacao-global');
                const msgEl = document.getElementById('modal-confirmacao-mensagem');
                const btnCancelar = document.getElementById('modal-confirmacao-cancelar');
                const btnConfirmar = document.getElementById('modal-confirmacao-confirmar');

                if (!modal || !msgEl || !btnCancelar || !btnConfirmar) {
                    resolve(window.confirm(mensagem)); // rede de seguranca, nunca deve ser preciso
                    return;
                }

                msgEl.textContent = mensagem;
                modal.classList.remove('hidden');
                if (window.lucide) lucide.createIcons();

                function limpar() {
                    modal.classList.add('hidden');
                    btnCancelar.removeEventListener('click', aoCancelar);
                    btnConfirmar.removeEventListener('click', aoConfirmar);
                }
                function aoCancelar() { limpar(); resolve(false); }
                function aoConfirmar() { limpar(); resolve(true); }
                btnCancelar.addEventListener('click', aoCancelar);
                btnConfirmar.addEventListener('click', aoConfirmar);
            });
        };
    </script>
</head>
<body class="h-full font-sans antialiased text-gray-800">
    {{-- Modal de confirmacao partilhado por toda a app (window.confirmarAcao) --}}
    <div id="modal-confirmacao-global" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl p-5">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-full bg-amber-50 flex items-center justify-center shrink-0">
                    <i data-lucide="alert-triangle" class="h-5 w-5 text-amber-600"></i>
                </div>
                <div class="flex-1 min-w-0 pt-1.5">
                    <p id="modal-confirmacao-mensagem" class="text-sm text-gray-700"></p>
                </div>
            </div>
            <div class="flex gap-3 justify-end mt-5">
                <button type="button" id="modal-confirmacao-cancelar" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                    Cancelar
                </button>
                <button type="button" id="modal-confirmacao-confirmar" class="inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                    Confirmar
                </button>
            </div>
        </div>
    </div>

    <div class="flex lg:min-h-screen">
        @include('components.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            @include('components.header')

            <main class="flex-1 p-4 md:p-6 overflow-x-hidden">
                @yield('content')
            </main>
        </div>
    </div>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <form id="auto-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
        @csrf
    </form>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>

    <div id="toast-container" class="fixed top-4 right-4 z-50 flex flex-col gap-2 w-[calc(100%-2rem)] sm:w-auto sm:max-w-sm"></div>
    <script>
        function mostrarToast(mensagem, tipo, link) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const cores = { critico: 'bg-red-600', aviso: 'bg-amber-500', info: 'bg-navy-900' };
            const cor = cores[tipo] || cores.info;

            const toast = document.createElement('div');
            toast.className = cor + ' text-white rounded-lg shadow-lg px-4 py-3 flex items-start gap-2.5 opacity-0 -translate-y-2 transition-all duration-300';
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
        window.mostrarToast = mostrarToast;

        document.addEventListener('DOMContentLoaded', function () {
            @if (session('toast_alertas'))
                mostrarToast(@json(session('toast_alertas')), 'critico', '{{ route('alertas.index') }}');
            @endif
        });
    </script>
    <script>
        (function () {
            const minutos = {{ optional(auth()->user()->preferencia)->bloqueio_automatico_minutos ?? 15 }};
            const limiteMs = minutos * 60 * 1000;
            let temporizador;

            function reiniciarTemporizador() {
                clearTimeout(temporizador);
                temporizador = setTimeout(() => {
                    const form = document.getElementById('auto-logout-form');
                    if (form) form.submit();
                }, limiteMs);
            }

            ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evento => {
                document.addEventListener(evento, reiniciarTemporizador, { passive: true });
            });

            reiniciarTemporizador();
        })();
    </script>

    <script>
        // Ouvinte global partilhado por toda a app: qualquer formulario com a
        // classe 'js-form-confirmar' passa a usar o modal bonito (window.confirmarAcao)
        // em vez do confirm() nativo do browser, sem precisar de JS proprio em cada
        // ficheiro. A mensagem vem do atributo data-confirmar-mensagem do proprio form.
        // Funciona tambem em formularios injetados depois (ex.: modais de edicao via
        // AJAX), porque o ouvinte esta no document, nao no formulario em si.
        document.addEventListener('submit', async function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.classList.contains('js-form-confirmar')) {
                return;
            }

            e.preventDefault();
            const mensagem = form.dataset.confirmarMensagem || 'Tem a certeza?';
            const confirmado = await window.confirmarAcao(mensagem);
            if (confirmado) {
                // form.submit() nao volta a disparar o evento 'submit' (comportamento
                // nativo do browser), por isso nao ha risco de ciclo infinito aqui.
                form.submit();
            }
        }, true);
    </script>
</body>
</html>
