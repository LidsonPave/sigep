<div>
    <div class="flex items-center justify-between mb-1">
        <label class="block text-sm font-medium text-gray-700">Visitante <span class="text-red-500">*</span></label>
        <label class="flex items-center gap-1.5 text-xs text-gray-500 select-none cursor-pointer">
            <input type="checkbox" class="js-toggle-novo-visitante rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
                   {{ old('visitante_nome') ? 'checked' : '' }} onchange="alternarNovoVisitante(this)">
            Novo visitante (não está na lista)
        </label>
    </div>

    <div class="js-visitante-search-wrapper relative {{ old('visitante_nome') ? 'hidden' : '' }}">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
        <input type="text" class="js-visitante-search-input w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500"
               autocomplete="off" placeholder="Pesquisar visitante por nome ou BI..."
               value="{{ old('visitante_display', optional($visitanteAtual ?? null)->nome_completo) }}"
               {{ old('visitante_nome') ? 'disabled' : '' }}
               oninput="pesquisarVisitanteInput(this)">
        <input type="hidden" name="visitante_id" class="js-visitante-id-hidden"
               value="{{ old('visitante_id', optional($visitanteAtual ?? null)->id) }}">
        <div class="js-visitante-search-results hidden absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-56 overflow-y-auto"></div>
    </div>

    <div class="js-novo-visitante-campos space-y-3 mt-3 {{ old('visitante_nome') ? '' : 'hidden' }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <input type="text" name="visitante_nome" value="{{ old('visitante_nome') }}" placeholder="Nome completo"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p id="erro-visitante_nome">@error('visitante_nome')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
            </div>
            <div>
                <input type="text" name="visitante_documento" value="{{ old('visitante_documento') }}" placeholder="Documento (BI)"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                <p id="erro-visitante_documento">@error('visitante_documento')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
            </div>
            <div>
                <input type="text" name="visitante_contacto" value="{{ old('visitante_contacto') }}" placeholder="Contacto"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <div>
                <input type="text" name="visitante_parentesco" value="{{ old('visitante_parentesco') }}" placeholder="Parentesco"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
        </div>
    </div>
    <p id="erro-visitante_id">@error('visitante_id')<span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>@enderror</p>
</div>

<script>
function alternarNovoVisitante(checkbox) {
    const form = checkbox.closest('form');
    if (!form) return;
    const wrapper = form.querySelector('.js-visitante-search-wrapper');
    const searchInput = form.querySelector('.js-visitante-search-input');
    const hiddenId = form.querySelector('.js-visitante-id-hidden');
    const resultsBox = form.querySelector('.js-visitante-search-results');
    const camposNovo = form.querySelector('.js-novo-visitante-campos');
    const inputsNovo = camposNovo.querySelectorAll('input');

    if (checkbox.checked) {
        wrapper.classList.add('hidden');
        searchInput.disabled = true;
        searchInput.value = '';
        hiddenId.value = '';
        resultsBox.classList.add('hidden');
        camposNovo.classList.remove('hidden');
        inputsNovo.forEach(i => i.disabled = false);
    } else {
        wrapper.classList.remove('hidden');
        searchInput.disabled = false;
        camposNovo.classList.add('hidden');
        inputsNovo.forEach(i => { i.disabled = true; i.value = ''; });
    }
}

let debounceTimerVisitante;

function pesquisarVisitanteInput(input) {
    const form = input.closest('form');
    if (!form) return;
    form.querySelector('.js-visitante-id-hidden').value = '';
    clearTimeout(debounceTimerVisitante);
    const termo = input.value.trim();
    debounceTimerVisitante = setTimeout(() => pesquisarVisitante(form, termo), 250);
}

async function pesquisarVisitante(form, termo) {
    const resultsBox = form.querySelector('.js-visitante-search-results');
    if (termo.length < 1) {
        resultsBox.classList.add('hidden');
        resultsBox.innerHTML = '';
        return;
    }

    resultsBox.innerHTML = '<div class="px-3 py-2 text-sm text-gray-400">A pesquisar...</div>';
    resultsBox.classList.remove('hidden');

    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 6000);

    try {
        const url = `{{ route('visitas.visitantes.pesquisar') }}?q=${encodeURIComponent(termo)}`;
        const resp = await fetch(url, { headers: { 'Accept': 'application/json' }, signal: controller.signal });
        clearTimeout(timeoutId);

        if (!resp.ok) {
            resultsBox.innerHTML = `<div class="px-3 py-2 text-sm text-red-500">Erro na pesquisa (HTTP ${resp.status}). Tenta novamente.</div>`;
            return;
        }

        const dados = await resp.json();
        renderizarResultadosVisitante(form, dados);
    } catch (e) {
        clearTimeout(timeoutId);
        const msg = e.name === 'AbortError' ? 'O servidor demorou demasiado a responder (mais de 6 segundos).' : e.message;
        resultsBox.innerHTML = `<div class="px-3 py-2 text-sm text-red-500">Falha na pesquisa: ${msg}</div>`;
    }
}

function renderizarResultadosVisitante(form, lista) {
    const resultsBox = form.querySelector('.js-visitante-search-results');
    const searchInput = form.querySelector('.js-visitante-search-input');
    const hiddenId = form.querySelector('.js-visitante-id-hidden');

    if (!lista.length) {
        resultsBox.innerHTML = '<div class="px-3 py-2 text-sm text-gray-400">Nenhum visitante encontrado.</div>';
        resultsBox.classList.remove('hidden');
        return;
    }
    resultsBox.innerHTML = lista.map(v => `
        <button type="button" data-id="${v.id}" data-nome="${v.nome_completo.replace(/"/g, '&quot;')}"
                class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 border-b border-gray-50 last:border-0 js-visitante-opcao">
            <span class="font-medium text-gray-800">${v.nome_completo}</span>
            <span class="text-gray-400"> — ${v.documento}</span>
        </button>
    `).join('');
    resultsBox.classList.remove('hidden');

    resultsBox.querySelectorAll('.js-visitante-opcao').forEach(btn => {
        btn.addEventListener('click', () => {
            hiddenId.value = btn.dataset.id;
            searchInput.value = btn.dataset.nome;
            resultsBox.classList.add('hidden');
            resultsBox.innerHTML = '';
        });
    });
}

function inicializarCamposVisitante(form) {
    if (!form) return;
    const searchInput = form.querySelector('.js-visitante-search-input');
    const resultsBox = form.querySelector('.js-visitante-search-results');
    if (!searchInput || !resultsBox) return;

    document.addEventListener('click', function (e) {
        if (form.contains(e.target)) return;
        resultsBox.classList.add('hidden');
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        if (form.querySelector('.js-visitante-search-input')) {
            inicializarCamposVisitante(form);
        }
    });
});
</script>
