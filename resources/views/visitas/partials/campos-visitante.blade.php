<div>
    <div class="flex items-center justify-between mb-1">
        <label class="block text-sm font-medium text-gray-700">Visitante *</label>
        <label class="flex items-center gap-1.5 text-xs text-gray-500 select-none cursor-pointer">
            <input type="checkbox" id="toggle-novo-visitante" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500/40"
                   {{ old('visitante_nome') ? 'checked' : '' }}>
            Novo visitante (não está na lista)
        </label>
    </div>

    <div id="visitante-search-wrapper" class="relative {{ old('visitante_nome') ? 'hidden' : '' }}">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400"></i>
        <input type="text" id="visitante_search_input" autocomplete="off" placeholder="Pesquisar visitante por nome ou BI..."
               value="{{ old('visitante_display', optional($visitanteAtual ?? null)->nome_completo) }}"
               {{ old('visitante_nome') ? 'disabled' : '' }}
               class="w-full rounded-lg border border-gray-300 pl-10 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
        <input type="hidden" name="visitante_id" id="visitante_id_hidden"
               value="{{ old('visitante_id', optional($visitanteAtual ?? null)->id) }}">
        <div id="visitante_search_results" class="hidden absolute z-20 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-56 overflow-y-auto"></div>
    </div>

    <div id="novo-visitante-campos" class="space-y-3 mt-3 {{ old('visitante_nome') ? '' : 'hidden' }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <input type="text" name="visitante_nome" value="{{ old('visitante_nome') }}" placeholder="Nome completo"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('visitante_nome')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <input type="text" name="visitante_documento" value="{{ old('visitante_documento') }}" placeholder="Documento (BI)"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
                @error('visitante_documento')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <input type="text" name="visitante_contacto" value="{{ old('visitante_contacto') }}" placeholder="Contacto"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
            <div>
                <input type="text" name="visitante_parentesco" value="{{ old('visitante_parentesco') }}" placeholder="Parentesco"
                       {{ old('visitante_nome') ? '' : 'disabled' }}
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/40 focus:border-brand-500">
            </div>
        </div>
    </div>
    @error('visitante_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
</div>

<script>
(function () {
    const checkbox = document.getElementById('toggle-novo-visitante');
    const wrapper = document.getElementById('visitante-search-wrapper');
    const searchInput = document.getElementById('visitante_search_input');
    const hiddenId = document.getElementById('visitante_id_hidden');
    const resultsBox = document.getElementById('visitante_search_results');
    const camposNovo = document.getElementById('novo-visitante-campos');
    if (!checkbox || !wrapper || !searchInput || !hiddenId || !resultsBox || !camposNovo) return;

    let debounceTimer;

    async function pesquisar(termo) {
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
            renderizar(dados);
        } catch (e) {
            clearTimeout(timeoutId);
            const msg = e.name === 'AbortError' ? 'O servidor demorou demasiado a responder (mais de 6 segundos).' : e.message;
            resultsBox.innerHTML = `<div class="px-3 py-2 text-sm text-red-500">Falha na pesquisa: ${msg}</div>`;
        }
    }

    function renderizar(lista) {
        if (!lista.length) {
            resultsBox.innerHTML = '<div class="px-3 py-2 text-sm text-gray-400">Nenhum visitante encontrado.</div>';
            resultsBox.classList.remove('hidden');
            return;
        }
        resultsBox.innerHTML = lista.map(v => `
            <button type="button" data-id="${v.id}" data-nome="${v.nome_completo.replace(/"/g, '&quot;')}"
                    class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 border-b border-gray-50 last:border-0 visitante-opcao">
                <span class="font-medium text-gray-800">${v.nome_completo}</span>
                <span class="text-gray-400"> — ${v.documento}</span>
            </button>
        `).join('');
        resultsBox.classList.remove('hidden');

        resultsBox.querySelectorAll('.visitante-opcao').forEach(btn => {
            btn.addEventListener('click', () => {
                hiddenId.value = btn.dataset.id;
                searchInput.value = btn.dataset.nome;
                resultsBox.classList.add('hidden');
                resultsBox.innerHTML = '';
            });
        });
    }

    searchInput.addEventListener('input', () => {
        hiddenId.value = '';
        clearTimeout(debounceTimer);
        const termo = searchInput.value.trim();
        debounceTimer = setTimeout(() => pesquisar(termo), 250);
    });

    document.addEventListener('click', (e) => {
        if (!resultsBox.contains(e.target) && e.target !== searchInput) {
            resultsBox.classList.add('hidden');
        }
    });

    checkbox.addEventListener('change', () => {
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
    });
})();
</script>
