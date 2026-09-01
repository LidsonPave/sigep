<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-gray-50" style="font-size: {{ match(optional(auth()->user()->preferencia)->tamanho_fonte ?? 'normal') { 'pequeno' => '87.5%', 'grande' => '112.5%', default => '100%' } }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIGEP') - Sistema de Gestão Penal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-800">
    <div class="min-h-screen flex">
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
