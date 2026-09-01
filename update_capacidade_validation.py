path = "app/Http/Requests/ReclusoRequest.php"
with open(path) as f:
    content = f.read()

old = '''            // Decisao D: isolamento fisico entre preventivos e condenados.
            $celaId = $this->input('cela_id');
            if ($celaId) {
                $cela = Cela::with('bloco')->find($celaId);

                $situacaoNome = $isCreate
                    ? SituacaoJuridica::find($this->input('situacao_juridica_id'))?->nome
                    : $this->route('recluso')?->situacaoJuridica?->nome;

                if ($cela && $cela->bloco && $situacaoNome && $cela->bloco->tipo_ocupacao !== $situacaoNome) {
                    $validator->errors()->add(
                        'cela_id',
                        "Esta cela pertence a um bloco destinado a {$cela->bloco->tipo_ocupacao}s, incompatível com a situação ({$situacaoNome}) do recluso. Escolha uma cela de um bloco {$situacaoNome}."
                    );
                }
            }'''

new = '''            // Decisao D: isolamento fisico entre preventivos e condenados.
            $celaId = $this->input('cela_id');
            if ($celaId) {
                $cela = Cela::with('bloco')->find($celaId);

                $situacaoNome = $isCreate
                    ? SituacaoJuridica::find($this->input('situacao_juridica_id'))?->nome
                    : $this->route('recluso')?->situacaoJuridica?->nome;

                if ($cela && $cela->bloco && $situacaoNome && $cela->bloco->tipo_ocupacao !== $situacaoNome) {
                    $validator->errors()->add(
                        'cela_id',
                        "Esta cela pertence a um bloco destinado a {$cela->bloco->tipo_ocupacao}s, incompatível com a situação ({$situacaoNome}) do recluso. Escolha uma cela de um bloco {$situacaoNome}."
                    );
                }

                // Capacidade operacional definida pelo Administrador para esta cela.
                if ($cela) {
                    $reclusoAtualId = $this->route('recluso')?->id;
                    $ocupacaoAtual = $cela->reclusos()
                        ->when($reclusoAtualId, fn ($q) => $q->where('id', '!=', $reclusoAtualId))
                        ->count();

                    if ($ocupacaoAtual >= $cela->capacidade_maxima) {
                        $validator->errors()->add(
                            'cela_id',
                            "Esta cela já atingiu a capacidade máxima definida ({$cela->capacidade_maxima} reclusos). Escolha outra cela."
                        );
                    }
                }
            }'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Validacao de capacidade adicionada.")
else:
    print("ATENCAO: padrao nao encontrado.")
