<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | SIGEP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sigep-login-logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f7fd] font-sans text-slate-800 antialiased">

    <main class="min-h-screen lg:flex">

        {{-- PAINEL INSTITUCIONAL (topo no telemóvel, lateral no computador) --}}
        <section class="relative flex items-center justify-center overflow-hidden bg-gradient-to-br from-[#123a6d] via-[#0a2750] to-[#061a38]
                        px-6 pb-12 pt-8 lg:w-[44%] lg:py-10">

            {{-- Formas diagonais --}}
            <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="0,42 100,88 100,100 12,100" fill="#3b82f6" opacity="0.07"/>
                <polygon points="0,66 62,100 0,100" fill="#60a5fa" opacity="0.07"/>
                <polygon points="100,18 100,72 30,100 14,100" fill="#2563eb" opacity="0.08"/>
            </svg>

            <div class="relative flex flex-col items-center text-center">
                <img src="{{ asset('images/sigep-login-logo.png') }}" alt="Logótipo SIGEP"
                     class="h-32 w-32 object-contain lg:h-52 lg:w-52">
                <h1 class="mt-4 text-3xl font-bold tracking-widest text-white lg:mt-7 lg:text-4xl">SIGEP</h1>
                <p class="mt-2 text-sm text-blue-100 lg:text-base">Sistema de Gestão Penitenciária</p>

                {{-- Fica por baixo sem deslocar o logótipo nem o nome --}}
                <div class="absolute left-1/2 top-full hidden w-80 -translate-x-1/2 flex-col items-center pt-5 lg:flex">
                    <p class="text-sm leading-relaxed text-blue-100/80">
                        Gestão de reclusos, processos judiciais e controlo dos prazos da prisão preventiva.
                    </p>
                    <span class="my-4 h-px w-12 bg-blue-300/40"></span>
                    <p class="text-xs font-medium leading-relaxed text-blue-200/90">
                        Estabelecimento Penitenciário Provincial de Inhambane
                    </p>
                </div>
            </div>
        </section>

        {{-- PAINEL DE AUTENTICAÇÃO --}}
        <section class="relative z-10 flex flex-1 items-start justify-center px-4 pb-8 lg:items-center lg:overflow-hidden lg:px-10 lg:py-10">

            {{-- Marca de água em forma de escudo --}}
            <svg class="pointer-events-none absolute -right-24 -top-10 hidden h-[24rem] w-[24rem] text-[#e8f0fc] lg:block"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.7" aria-hidden="true">
                <path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.400 8 10 8 10Z"/>
            </svg>

            <div class="relative -mt-6 w-full max-w-[460px] rounded-[28px] border border-blue-100/60 bg-white px-5 py-7
                        shadow-xl shadow-blue-900/10 sm:px-10 sm:py-10 lg:mt-0">

                @include('auth.partials.login-form')

                <div class="mt-7 flex items-center justify-center gap-2.5 border-t border-slate-200 pt-6 text-xs text-[#475b80]">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-3.6 8-10V5l-8-3-8 3v7c0 6.400 8 10 8 10Z"/>
                    </svg>
                    Acesso restrito a utilizadores autorizados
                </div>
            </div>
        </section>
    </main>

    <script>
        const botao = document.getElementById('togglePassword');
        const senha = document.getElementById('password');

        botao?.addEventListener('click', () => {
            const mostrar = senha.type === 'password';

            senha.type = mostrar ? 'text' : 'password';
            document.getElementById('eyeOpen').classList.toggle('hidden', mostrar);
            document.getElementById('eyeClosed').classList.toggle('hidden', !mostrar);
            botao.setAttribute('aria-pressed', mostrar);
        });
    </script>
</body>
</html>
