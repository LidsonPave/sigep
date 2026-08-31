<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGEP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-800">
    <div class="min-h-screen bg-gray-50 lg:flex">

        {{-- MOBILE / TABLET (abaixo de lg): banner navy + cartao centrado no espaco restante --}}
        <div class="flex flex-col min-h-screen lg:hidden">
            <div class="bg-gradient-to-br from-navy-900 to-navy-950 text-white px-6 pt-10 pb-16 relative overflow-hidden shrink-0">
                <div class="relative z-10 flex items-center gap-3">
                    <div class="h-11 w-11 rounded-xl bg-brand-600 flex items-center justify-center shadow-lg shadow-brand-900/30">
                        <i data-lucide="shield" class="h-6 w-6 text-white"></i>
                    </div>
                    <div>
                        <p class="text-lg font-semibold leading-tight">SIGEP</p>
                        <p class="text-xs text-gray-400 leading-tight">Sistema de Gestão Penal</p>
                    </div>
                </div>
                <div class="absolute -right-6 -bottom-10 h-32 w-32 rounded-full bg-white/5"></div>
                <div class="absolute right-10 -bottom-16 h-24 w-24 rounded-full bg-white/5"></div>
            </div>

            <div class="flex-1 flex items-center justify-center px-5 -mt-10 pb-10">
                <div class="bg-white rounded-2xl shadow-xl shadow-gray-900/5 border border-gray-100 p-6 sm:p-8 w-full max-w-sm">
                    @include('auth.partials.login-form')
                </div>
            </div>
        </div>

        {{-- DESKTOP (lg+): duas colunas --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-navy-900 to-navy-950 text-white flex-col justify-center px-16 relative overflow-hidden">
            <div class="relative z-10">
                <div class="h-14 w-14 rounded-xl bg-brand-600 flex items-center justify-center mb-6 shadow-lg shadow-brand-900/30">
                    <i data-lucide="shield" class="h-7 w-7 text-white"></i>
                </div>
                <h1 class="text-3xl font-semibold mb-2">SIGEP</h1>
                <p class="text-gray-300 text-sm">Sistema de Gestão Penal</p>
                <p class="text-gray-500 text-xs mt-10">&copy; {{ date('Y') }} SIGEP &middot; Todos os direitos reservados.</p>
            </div>
            <div class="absolute -right-16 -bottom-24 h-72 w-72 rounded-full bg-white/5"></div>
            <div class="absolute -right-4 -bottom-40 h-56 w-56 rounded-full bg-white/5"></div>
        </div>

        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center px-20">
            <div class="w-full max-w-sm mx-auto">
                @include('auth.partials.login-form')
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) { lucide.createIcons(); }
    </script>
</body>
</html>
