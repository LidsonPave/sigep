@extends('layouts.app')

@section('title', 'Visitas')
@section('page-title', 'Visitas')
@section('breadcrumb', 'Dashboard / Visitas')

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Visitas</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $visitas->total() }} registada(s) no sistema</p>
        </div>
        @can('create', App\Models\Visita::class)
        <button type="button" id="btn-abrir-modal-visita"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shadow-sm w-full sm:w-auto justify-center min-h-[44px]">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Registar Visita
        </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700 flex items-center gap-2">
            <i data-lucide="check-circle" class="h-4 w-4 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" action="{{ route('visitas.index') }}" class="relative">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome do recluso ou visitante..."
                   class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        </form>
    </div>

    <div class="space-y-3 md:space-y-0 md:bg-white md:rounded-xl md:border md:border-gray-200 md:overflow-hidden">
        <div class="hidden md:grid md:grid-cols-[1fr_1fr_100px_150px_100px] gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500 uppercase tracking-wide">
            <span>Recluso</span>
            <span>Visitante</span>
            <span>Data</span>
            <span>Horário</span>
            <span class="text-right">Ações</span>
        </div>

        @forelse ($visitas as $visita)
            {{-- Cartao mobile --}}
            <div class="md:hidden bg-white rounded-xl border border-gray-200 p-4">
                <a href="{{ route('visitas.show', $visita) }}" class="text-sm font-semibold text-gray-900 hover:text-brand-600 block">
                    {{ $visita->recluso->nome_completo }}
                </a>
                <p class="text-xs text-gray-500 mt-0.5">Visitante: {{ $visita->visitante->nome_completo }}</p>
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                    <div class="text-xs text-gray-400">
                        <span>{{ $visita->data_visita->format('d/m/Y') }}</span>
                        <span class="mx-1">&middot;</span>
                        <span>{{ substr($visita->hora_entrada, 0, 5) }}{{ $visita->hora_saida ? ' - ' . substr($visita->hora_saida, 0, 5) : '' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('visitas.show', $visita) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                            <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </a>
                        @can('update', $visita)
                        <button type="button" class="js-btn-editar-visita h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                                data-url="{{ route('visitas.editarModal', $visita) }}" data-nome="{{ $visita->recluso->nome_completo }}">
                            <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                        @endcan
                        @can('delete', $visita)
                        <form method="POST" action="{{ route('visitas.destroy', $visita) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar esta visita?">
                            @csrf @method('DELETE')
                            <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Linha desktop --}}
            <div class="hidden md:grid md:grid-cols-[1fr_1fr_100px_150px_100px] gap-4 items-center px-4 py-3.5 border-b border-gray-100 last:border-0 hover:bg-gray-50/60 transition-colors">
                <a href="{{ route('visitas.show', $visita) }}" class="text-sm font-semibold text-gray-900 hover:text-brand-600 truncate">
                    {{ $visita->recluso->nome_completo }}
                </a>
                <span class="text-sm text-gray-600 truncate">{{ $visita->visitante->nome_completo }}</span>
                <span class="text-sm text-gray-500">{{ $visita->data_visita->format('d/m/Y') }}</span>
                <span class="text-sm text-gray-500">{{ substr($visita->hora_entrada, 0, 5) }}{{ $visita->hora_saida ? ' - ' . substr($visita->hora_saida, 0, 5) : '' }}</span>
                <div class="flex items-center gap-2 justify-end shrink-0">
                    <a href="{{ route('visitas.show', $visita) }}" class="h-8 w-8 flex items-center justify-center rounded-full bg-blue-500 hover:bg-blue-600 text-white transition-colors" title="Ver">
                        <i data-lucide="eye" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </a>
                    @can('update', $visita)
                    <button type="button" class="js-btn-editar-visita h-8 w-8 flex items-center justify-center rounded-full bg-amber-400 hover:bg-amber-500 text-white transition-colors" title="Editar"
                            data-url="{{ route('visitas.editarModal', $visita) }}" data-nome="{{ $visita->recluso->nome_completo }}">
                        <i data-lucide="pencil" class="h-3.5 w-3.5 pointer-events-none"></i>
                    </button>
                    @endcan
                    @can('delete', $visita)
                    <form method="POST" action="{{ route('visitas.destroy', $visita) }}" class="js-form-confirmar" data-confirmar-mensagem="Eliminar esta visita?">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-8 w-8 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white transition-colors" title="Eliminar">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5 pointer-events-none"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="px-4 py-12 text-center text-sm text-gray-500 bg-white rounded-xl border border-gray-200 md:border-0 md:bg-transparent">Nenhuma visita encontrada.</div>
        @endforelse
    </div>

    @if ($visitas->hasPages())
        <div class="bg-white rounded-xl border border-gray-200 px-4 py-3">
            {{ $visitas->links('pagination.sigep', ['itemLabel' => 'visitas']) }}
        </div>
    @endif
</div>

{{-- Modal: Registar Visita --}}
<div id="modal-nova-visita" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Registar Visita</h2>
                <p class="text-xs text-gray-500 mt-0.5">Escolhe o recluso, encontra ou regista o visitante, e preenche os dados da visita.</p>
            </div>
            <button type="button" id="btn-fechar-modal-visita" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div class="px-5 sm:px-6 py-5 overflow-y-auto">
            <form method="POST" action="{{ route('visitas.store') }}" id="form-nova-visita" class="space-y-5">
                @csrf

                {{-- RECLUSO --}}
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Recluso</h3>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Recluso <span class="text-red-500">*</span></label>
                    <select name="recluso_id" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                        <option value="">Selecione</option>
                        @foreach ($reclusos as $recluso)
                            <option value="{{ $recluso->id }}" {{ old('recluso_id') == $recluso->id ? 'selected' : '' }}>
                                {{ $recluso->nome_completo }} ({{ $recluso->bi }})
                            </option>
                        @endforeach
                    </select>
                    <p id="erro-recluso_id">@error('recluso_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                </div>

                {{-- VISITANTE --}}
                <div class="pt-5 border-t border-gray-100">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Visitante</h3>
                    @include('visitas.partials.campos-visitante', ['visitanteAtual' => null])
                </div>

                {{-- DADOS DA VISITA --}}
                <div class="pt-5 border-t border-gray-100">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Dados da Visita</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Data da Visita <span class="text-red-500">*</span></label>
                            <input type="date" name="data_visita" value="{{ old('data_visita', now()->format('Y-m-d')) }}"
                                   min="{{ now()->subDays(2)->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            <p class="text-xs text-gray-400 mt-1">Só hoje, ontem ou anteontem.</p>
                            <p id="erro-data_visita">@error('data_visita')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Entrada <span class="text-red-500">*</span></label>
                            <input type="time" name="hora_entrada" value="{{ old('hora_entrada') }}"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            <p id="erro-hora_entrada">@error('hora_entrada')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora de Saída</label>
                            <input type="time" name="hora_saida" value="{{ old('hora_saida') }}"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                            <p id="erro-hora_saida">@error('hora_saida')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
                        </div>
                    </div>
                </div>

                {{-- OBSERVACOES --}}
                <div class="pt-5 border-t border-gray-100">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Observações</h3>
                    <textarea name="observacoes" rows="3" placeholder="Opcional" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">{{ old('observacoes') }}</textarea>
                </div>

                <div class="flex gap-3 justify-end pt-4 mt-2 border-t border-gray-100">
                    <button type="button" class="js-visita-cancelar inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg min-h-[44px]">
                        Cancelar
                    </button>
                    <button type="submit" class="js-visita-guardar inline-flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-700 disabled:opacity-60 text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm min-h-[44px]">
                        <i data-lucide="save" class="h-4 w-4"></i> <span class="js-visita-guardar-texto">Registar Visita</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Editar Visita --}}
<div id="modal-editar-visita" class="hidden fixed inset-0 z-40 flex items-start sm:items-center justify-center bg-gray-900/40 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white w-full sm:max-w-2xl rounded-2xl shadow-xl flex flex-col max-h-[95vh]">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex items-start justify-between shrink-0">
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-gray-800">Editar Visita</h2>
                <p id="editar-visita-subtitulo" class="text-xs text-gray-500 mt-0.5">&nbsp;</p>
            </div>
            <button type="button" id="btn-fechar-modal-editar-visita" class="h-8 w-8 shrink-0 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition-colors">
                <i data-lucide="x" class="h-5 w-5 pointer-events-none"></i>
            </button>
        </div>
        <div id="editar-visita-corpo" class="px-5 sm:px-6 py-5 overflow-y-auto">
            <div class="py-10 text-center text-sm text-gray-400">A carregar...</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== Modal: Registar Visita =====
    (function () {
        const btnAbrir = document.getElementById('btn-abrir-modal-visita');
        const modal = document.getElementById('modal-nova-visita');
        const btnFechar = document.getElementById('btn-fechar-modal-visita');
        const form = document.getElementById('form-nova-visita');
        if (!btnAbrir || !modal || !form) return;

        let formTocado = false;
        form.addEventListener('input', () => { formTocado = true; });
        form.addEventListener('change', () => { formTocado = true; });

        function abrirModal() { modal.classList.remove('hidden'); formTocado = false; if (window.lucide) lucide.createIcons(); }
        async function fecharModal() {
            if (formTocado && !(await window.confirmarAcao('Tens a certeza que queres fechar? Os dados preenchidos serão perdidos.'))) return;
            modal.classList.add('hidden');
        }

        btnAbrir.addEventListener('click', abrirModal);
        btnFechar?.addEventListener('click', fecharModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) fecharModal();
            if (e.target.closest('.js-visita-cancelar')) fecharModal();
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = form.querySelector('.js-visita-guardar');
            const texto = form.querySelector('.js-visita-guardar-texto');
            if (btn) btn.disabled = true;
            if (texto) texto.textContent = 'A guardar...';
            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.href = '{{ route('visitas.index') }}';
                    return;
                }
                form.submit();
            } catch (err) {
                form.submit();
            }
        });
    })();

    // ===== Modal: Editar Visita (delegacao de eventos) =====
    (function () {
        const modal = document.getElementById('modal-editar-visita');
        const btnFechar = document.getElementById('btn-fechar-modal-editar-visita');
        const corpo = document.getElementById('editar-visita-corpo');
        const subtitulo = document.getElementById('editar-visita-subtitulo');
        if (!modal || !corpo) return;

        function fechar() {
            modal.classList.add('hidden');
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
        }

        async function abrir(url, nome) {
            modal.classList.remove('hidden');
            if (subtitulo) subtitulo.textContent = nome || '';
            corpo.innerHTML = '<div class="py-10 text-center text-sm text-gray-400">A carregar...</div>';
            try {
                const resp = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                corpo.innerHTML = await resp.text();
                if (window.lucide) lucide.createIcons();
                if (window.flatpickr) {
                    flatpickr(corpo.querySelectorAll('.data-pt-visita'), { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd/m/Y' });
                }
            } catch (err) {
                corpo.innerHTML = '<div class="py-10 text-center text-sm text-red-500">Não foi possível carregar o formulário. Tenta novamente.</div>';
            }
        }

        btnFechar?.addEventListener('click', fechar);
        modal.addEventListener('click', function (e) { if (e.target === modal) fechar(); });

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-btn-editar-visita');
            if (btn) { e.preventDefault(); abrir(btn.dataset.url, btn.dataset.nome); return; }
            if (e.target.closest('#modal-editar-visita .js-visita-cancelar')) fechar();
        });

        corpo.addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const btnGuardar = form.querySelector('.js-visita-guardar');
            const btnTexto = form.querySelector('.js-visita-guardar-texto');

            form.querySelectorAll('[id^="erro-"]').forEach(el => el.textContent = '');
            if (btnGuardar) btnGuardar.disabled = true;
            if (btnTexto) btnTexto.textContent = 'A guardar...';

            try {
                const resp = await fetch(form.action, {
                    method: 'POST', body: new FormData(form),
                    headers: { 'Accept': 'application/json' }, redirect: 'manual',
                });
                if (resp.type === 'opaqueredirect' || (resp.status >= 300 && resp.status < 400)) {
                    window.location.reload();
                    return;
                }
                if (resp.status === 422) {
                    const dados = await resp.json();
                    Object.keys(dados.errors || {}).forEach(function (campo) {
                        const el = form.querySelector('#erro-' + campo);
                        if (el) el.textContent = dados.errors[campo][0];
                    });
                    if (btnGuardar) btnGuardar.disabled = false;
                    if (btnTexto) btnTexto.textContent = 'Guardar';
                    return;
                }
                window.location.reload();
            } catch (err) {
                if (btnGuardar) btnGuardar.disabled = false;
                if (btnTexto) btnTexto.textContent = 'Guardar';
            }
        });
    })();
});
</script>
@endsection
