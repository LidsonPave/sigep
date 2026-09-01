path = "app/Http/Controllers/Reclusos/ReclusoController.php"
with open(path) as f:
    content = f.read()

old_create = '''    public function create(): View
    {
        $this->authorize('create', Recluso::class);

        // Um novo recluso nunca entra como "Libertado" (Decisao B, refinada):
        // so Preventivo/Condenado sao situacoes validas no cadastro inicial.
        $situacoes = SituacaoJuridica::where('nome', '!=', 'Libertado')->orderBy('nome')->get();
        $blocos = Bloco::with(['celas' => fn ($q) => $q->orderBy('numero')])->orderBy('nome')->get();

        return view('reclusos.create', compact('situacoes', 'blocos'));
    }'''

new_create = '''    public function create(): View
    {
        $this->authorize('create', Recluso::class);

        // Um novo recluso nunca entra como "Libertado" (Decisao B, refinada):
        // so Preventivo/Condenado sao situacoes validas no cadastro inicial.
        $situacoes = SituacaoJuridica::where('nome', '!=', 'Libertado')->orderBy('nome')->get();

        // Decisao D: so blocos ja classificados (Preventivo/Condenado) entram nas opcoes.
        // O JS do formulario filtra dinamicamente conforme a situacao escolhida.
        $blocos = Bloco::whereNotNull('tipo_ocupacao')
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();

        $semCapacidadeCompativel = $blocos->isEmpty()
            || $blocos->every(fn ($b) => $b->celas->isEmpty());

        return view('reclusos.create', compact('situacoes', 'blocos', 'semCapacidadeCompativel'));
    }'''

old_edit = '''    public function edit(Recluso $recluso): View
    {
        $this->authorize('update', $recluso);

        $blocos = Bloco::with(['celas' => fn ($q) => $q->orderBy('numero')])->orderBy('nome')->get();

        return view('reclusos.edit', compact('recluso', 'blocos'));
    }'''

new_edit = '''    public function edit(Recluso $recluso): View
    {
        $this->authorize('update', $recluso);

        // Decisao D: em edicao, a situacao juridica nao muda aqui (Decisao B), por isso
        // so mostramos blocos compativeis com a situacao atual do recluso.
        $situacaoAtual = $recluso->situacaoJuridica?->nome;

        $blocos = Bloco::when($situacaoAtual && $situacaoAtual !== 'Libertado', function ($q) use ($situacaoAtual) {
                $q->where('tipo_ocupacao', $situacaoAtual);
            })
            ->when(!$situacaoAtual || $situacaoAtual === 'Libertado', function ($q) {
                $q->whereRaw('1 = 0'); // Libertado nao deve ter opcoes de cela.
            })
            ->with(['celas' => fn ($q) => $q->orderBy('numero')])
            ->orderBy('nome')
            ->get();

        return view('reclusos.edit', compact('recluso', 'blocos'));
    }'''

replacements = [(old_create, new_create, "create()"), (old_edit, new_edit, "edit()")]
for old, new, label in replacements:
    if old in content:
        content = content.replace(old, new)
        print(f"OK: {label}")
    else:
        print(f"ATENCAO: padrao nao encontrado para {label}")

with open(path, "w") as f:
    f.write(content)
