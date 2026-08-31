<!DOCTYPE html>
<html lang="pt-PT" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGEP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-800">
    <div class="min-h-screen w-full bg-gradient-to-br from-slate-50 via-white to-blue-50 flex items-center justify-center p-4 sm:p-6 relative overflow-hidden">

        {{-- Formas decorativas desfocadas --}}
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-16 h-80 w-80 rounded-full bg-navy-900/10 blur-3xl"></div>
        <div class="absolute top-1/3 -right-10 h-40 w-40 rounded-full bg-brand-100/50 blur-2xl hidden sm:block"></div>

        <div class="relative z-10 w-full max-w-md">
            {{-- Logotipo / marca --}}
            <div class="flex flex-col items-center mb-8">
                <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-navy-800 to-navy-950 flex items-center justify-center shadow-lg shadow-navy-900/25 mb-4">
                    <i data-lucide="shield" class="h-8 w-8 text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-navy-900 tracking-tight">SIGEP</h1>
                <p class="text-sm text-slate-500 mt-0.5">Sistema de Gestão Penal</p>
            </div>

            {{-- Cartao --}}
            <div class="bg-white rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-100 p-8 sm:p-10">
                @include('auth.partials.login-form')
            </div>

            <p class="text-center text-xs text-slate-400 mt-8">
                &copy; {{ date('Y') }} SIGEP &middot; Todos os direitos reservados.
            </p>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) { lucide.createIcons(); }

        const toggleBtn = document.getElementById('togglePassword');
        const pwdInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (toggleBtn && pwdInput && eyeIcon) {
            toggleBtn.addEventListener('click', () => {
                const isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                eyeIcon.setAttribute('data-lucide', isHidden ? 'eye-off' : 'eye');
                lucide.createIcons();
            });
        }
    </script>
</body>
</html>
