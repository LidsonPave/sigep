path = "app/Http/Controllers/Reclusos/ReclusoController.php"
with open(path) as f:
    content = f.read()

old = '''    public function create(): View
    {
        $this->authorize('create', Recluso::class);

        $situacoes = SituacaoJuridica::orderBy('nome')->get();
        $blocos = Bloco::with(['celas' => fn ($q) => $q->orderBy('numero')])->orderBy('nome')->get();

        return view('reclusos.create', compact('situacoes', 'blocos'));
    }'''

new = '''    public function create(): View
    {
        $this->authorize('create', Recluso::class);

        // Um novo recluso nunca entra como "Libertado" (Decisao B, refinada):
        // so Preventivo/Condenado sao situacoes validas no cadastro inicial.
        $situacoes = SituacaoJuridica::where('nome', '!=', 'Libertado')->orderBy('nome')->get();
        $blocos = Bloco::with(['celas' => fn ($q) => $q->orderBy('numero')])->orderBy('nome')->get();

        return view('reclusos.create', compact('situacoes', 'blocos'));
    }'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Controller atualizado com sucesso.")
else:
    print("ATENCAO: padrao nao encontrado no Controller.")
