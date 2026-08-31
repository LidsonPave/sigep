<!DOCTYPE html>
<html lang="pt-PT" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGEP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-gray-800">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-navy-900 text-white flex-col justify-center px-16">
            <div class="h-14 w-14 rounded-md bg-brand-600 flex items-center justify-center text-xl font-semibold mb-6">SG</div>
            <h1 class="text-3xl font-semibold mb-2">SIGEP</h1>
            <p class="text-gray-300 text-sm">Sistema de Gestão Penal</p>
            <p class="text-gray-500 text-xs mt-10">&copy; {{ date('Y') }} SIGEP &middot; Todos os direitos reservados.</p>
        </div>

        <div class="flex-1 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-20">
            <div class="w-full max-w-sm mx-auto">
                <div class="flex lg:hidden items-center gap-3 mb-8">
                    <div class="h-10 w-10 rounded-md bg-navy-900 flex items-center justify-center text-white font-semibold text-sm">SG</div>
                    <div>
                        <p class="text-navy-900 font-semibold leading-tight">SIGEP</p>
                        <p class="text-xs text-gray-500 leading-tight">Sistema de Gestão Penal</p>
                    </div>
                </div>

                <h2 class="text-xl font-semibold text-gray-800 mb-1">Entrar</h2>
                <p class="text-sm text-gray-500 mb-6">Faça login para acessar o sistema</p>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Palavra-passe</label>
                        <input type="password" name="password" id="password" required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-gray-600">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                            Lembrar-me
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium py-2.5 rounded-md transition-colors">
                        Entrar
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
