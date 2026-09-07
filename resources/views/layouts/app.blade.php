<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-gray-50" style="font-size: {{ match(optional(auth()->user()->preferencia)->tamanho_fonte ?? 'normal') { 'pequeno' => '87.5%', 'grande' => '112.5%', default => '100%' } }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIGEP') - Sistema de Gestão Penal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="h-full font-sans antialiased text-gray-800">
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
</body>
</html>
