<!DOCTYPE html>
<html lang="pt-PT" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGEP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-800">
    <div class="min-h-screen w-full bg-gradient-to-br from-slate-50 via-white to-blue-50 lg:flex relative overflow-hidden">

        {{-- Formas decorativas desfocadas (globais) --}}
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-16 h-80 w-80 rounded-full bg-navy-900/10 blur-3xl"></div>

        {{-- Painel esquerdo: SÓ decorativo, SÓ aparece em lg+ --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-navy-800 to-navy-950 text-white flex-col justify-center px-16 relative overflow-hidden">
            <div class="relative z-10">
                <div class="h-16 w-16 rounded-full {{ $configuracaoInstituicao->logotipo ? '' : 'bg-white/10 backdrop-blur' }} flex items-center justify-center shadow-lg mb-6 overflow-hidden">
                    @if ($configuracaoInstituicao->logotipo)
                        <img src="{{ Storage::url($configuracaoInstituicao->logotipo) }}" class="h-full w-full object-contain">
                    @else
                        <i data-lucide="shield" class="h-8 w-8 text-white"></i>
                    @endif
                </div>
                <h1 class="text-4xl font-bold tracking-tight mb-3">SIGEP</h1>
                <p class="text-slate-300 text-base max-w-xs">Sistema de Gestão Penal — gestão completa de reclusos, processos judiciais e controlo prisional.</p>
                <p class="text-slate-500 text-xs mt-16">&copy; {{ date('Y') }} SIGEP &middot; Todos os direitos reservados.</p>
            </div>
            <div class="absolute -right-16 -bottom-24 h-72 w-72 rounded-full bg-white/5"></div>
            <div class="absolute -right-4 -bottom-40 h-56 w-56 rounded-full bg-white/5"></div>
        </div>

        {{-- Coluna direita: SEMPRE aqui, formulario unico --}}
        <div class="flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-12 relative z-10">
            <div class="w-full max-w-md">

                {{-- Logo compacto: SÓ visivel abaixo de lg (no lg+ ja esta no painel esquerdo) --}}
                <div class="flex flex-col items-center mb-8 lg:hidden">
                    <div class="h-16 w-16 rounded-full {{ $configuracaoInstituicao->logotipo ? '' : 'bg-gradient-to-br from-navy-800 to-navy-950' }} flex items-center justify-center shadow-lg shadow-navy-900/25 mb-4 overflow-hidden">
                        @if ($configuracaoInstituicao->logotipo)
                            <img src="{{ Storage::url($configuracaoInstituicao->logotipo) }}" class="h-full w-full object-contain">
                        @else
                            <i data-lucide="shield" class="h-8 w-8 text-white"></i>
                        @endif
                    </div>
                    <h1 class="text-2xl font-bold text-navy-900 tracking-tight">SIGEP</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Sistema de Gestão Penal</p>
                </div>

                <div class="bg-white rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-100 p-8 sm:p-10">
                    @include('auth.partials.login-form')
                </div>

                <p class="text-center text-xs text-slate-400 mt-8 lg:hidden">
                    &copy; {{ date('Y') }} SIGEP &middot; Todos os direitos reservados.
                </p>
            </div>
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
