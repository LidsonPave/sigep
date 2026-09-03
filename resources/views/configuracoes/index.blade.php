@extends('layouts.app')

@section('title', 'Configurações')
@section('page-title', 'Configurações')
@section('breadcrumb', 'Dashboard / Configurações')

@section('content')
<div class="space-y-4 max-w-2xl">

    @if ($podeGerirInstituicao)
        @if (session('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
                <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-1">Dados da Instituição</h2>
            <p class="text-xs text-gray-500 mb-5">Informações gerais e de contacto, usadas em documentos e relatórios gerados pelo sistema.</p>

            <form method="POST" action="{{ route('configuracoes.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Instituição *</label>
                    <input type="text" name="nome_instituicao" value="{{ old('nome_instituicao', $configuracao->nome_instituicao) }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    @error('nome_instituicao')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sigla</label>
                    <input type="text" name="sigla" value="{{ old('sigla', $configuracao->sigla) }}" placeholder="Ex: SIGEP"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    @error('sigla')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logótipo da Instituição</label>
                    @if ($configuracao->logotipo)
                        <div class="flex items-center gap-3 mb-2">
                            <img src="{{ Storage::url($configuracao->logotipo) }}" class="h-14 w-14 rounded-lg object-contain border border-gray-200 bg-white p-1">
                            <span class="text-xs text-gray-500">Logótipo atual — escolhe um novo ficheiro para substituir.</span>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 mb-2">Ainda não foi configurado. Enquanto não existir, os relatórios PDF mostram só o nome da instituição em texto.</p>
                    @endif
                    <input type="file" name="logotipo" accept="image/*"
                           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:text-sm file:font-medium hover:file:bg-brand-100">
                    @error('logotipo')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Endereço</label>
                    <input type="text" name="endereco" value="{{ old('endereco', $configuracao->endereco) }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    @error('endereco')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                        <input type="text" name="telefone" value="{{ old('telefone', $configuracao->telefone) }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        @error('telefone')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <input type="email" name="email" value="{{ old('email', $configuracao->email) }}"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dias de Alerta — Próximo do Vencimento (Prisão Preventiva) *</label>
                    <input type="number" name="dias_alerta_prisao_preventiva" min="1" max="90"
                           value="{{ old('dias_alerta_prisao_preventiva', $configuracao->dias_alerta_prisao_preventiva) }}"
                           class="w-32 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    <p class="text-xs text-gray-400 mt-1">Quantos dias antes do prazo legal terminar o sistema mostra "Próximo do Vencimento". É um alerta operacional — nunca altera o prazo legal em si.</p>
                    @error('dias_alerta_prisao_preventiva')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações / Parâmetros Adicionais</label>
                    <textarea name="observacoes" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes', $configuracao->observacoes) }}</textarea>
                    @error('observacoes')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-100">
                    <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Guardar Dados da Instituição
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800 flex items-start gap-2.5">
            <i data-lucide="info" class="h-4 w-4 mt-0.5 shrink-0"></i>
            <p>Prazos legais e regras de negócio jurídicas (ex.: prazo da prisão preventiva) não são configuráveis aqui — seguem sempre as regras de negócio definidas no sistema.</p>
        </div>
    @endif

    @if (session('success_preferencias'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success_preferencias') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-1">Preferências do Utilizador</h2>
        <p class="text-xs text-gray-500 mb-5">Pessoais — afetam apenas a tua conta ({{ auth()->user()->name }}).</p>

        <form method="POST" action="{{ route('preferencias.update') }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tema</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['claro' => 'Claro', 'escuro' => 'Escuro', 'automatico' => 'Automático'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                            <input type="radio" name="tema" value="{{ $valor }}" class="sr-only" {{ old('tema', $preferencia->tema) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-1.5">O tema Escuro/Automático ainda não tem efeito visual — em desenvolvimento.</p>
                @error('tema')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tamanho da Fonte</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['pequeno' => 'Pequeno', 'normal' => 'Normal', 'grande' => 'Grande'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                            <input type="radio" name="tamanho_fonte" value="{{ $valor }}" class="sr-only" {{ old('tamanho_fonte', $preferencia->tamanho_fonte) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach
                </div>
                @error('tamanho_fonte')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3">
                <p class="text-sm font-medium text-gray-700">Alertas Visuais</p>
                <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                    <input type="checkbox" name="alertas_visuais" value="1" class="sr-only peer"
                           {{ old('alertas_visuais', $preferencia->alertas_visuais) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-brand-600 transition-colors"></div>
                    <div class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                </label>
            </div>

            <div class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3">
                <p class="text-sm font-medium text-gray-700">Som para Alertas Críticos</p>
                <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                    <input type="checkbox" name="som_alertas_criticos" value="1" class="sr-only peer"
                           {{ old('som_alertas_criticos', $preferencia->som_alertas_criticos) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-brand-600 transition-colors"></div>
                    <div class="absolute left-1 top-1 h-4 w-4 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bloqueio Automático da Sessão *</label>
                <select name="bloqueio_automatico_minutos" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                    @foreach ([5, 10, 15] as $min)
                        <option value="{{ $min }}" {{ old('bloqueio_automatico_minutos', $preferencia->bloqueio_automatico_minutos) == $min ? 'selected' : '' }}>{{ $min }} minutos</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Medida de segurança obrigatória — a sessão termina automaticamente após inatividade.</p>
                @error('bloqueio_automatico_minutos')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Guardar Preferências
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
