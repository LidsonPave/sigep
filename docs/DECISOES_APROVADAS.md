# SIGEP — Decisões aprovadas fora da documentação original

Este ficheiro regista interpretações, resoluções de conflitos e decisões de negócio aprovadas ao longo do desenvolvimento que não estão explícitas (ou estão em conflito) no pacote de documentação original. Não substitui a documentação-fonte; complementa-a.

## Decisão A — cela_id nullable
`reclusos.cela_id` pode ser nulo para reclusos libertados ou não internados. Obrigatório (a nível de aplicação) para reclusos internados (situação jurídica Prisão Preventiva ou Condenado a cumprir pena na unidade).

## Decisão B — situação jurídica inicial no cadastro
A situação jurídica inicial pode ser definida no ato de cadastro do recluso (exceção pontual). Todas as alterações posteriores só podem ocorrer através do processo judicial, seguindo a transação: atualizar situação → registar histórico → registar movimentação → encerrar prisão preventiva (se aplicável) → atualizar alertas.

## Decisão C — nomenclatura da tabela de auditoria
Tabela mantida como `logs`; Model `Log`; corresponde ao módulo de Auditoria da documentação.

## Decisão RN05 — eliminação lógica (soft deletes)
RN05 exige que nada seja eliminado fisicamente sem autorização do Administrador. Implementado via `deleted_at` (soft deletes do Laravel) nas tabelas: `reclusos`, `processos_judiciais`, `celas`, `blocos`, `visitantes`, `users`, e futuramente `prisoes_preventivas`/`alertas` quando criadas.
Não aplicado a: `historico_situacoes_juridicas`, `movimentacoes`, `visitas`, `logs` — estas nunca são eliminadas, física ou logicamente.
A execução da eliminação lógica será restrita ao perfil Administrador via Policy (implementado na fase de autenticação/autorização).

## Pendências em aberto (não resolvidas, não inventar)
1. Prazo legal da prisão preventiva.
2. Forma exata de contagem do prazo.
3. Limiar de dias para estado "Próximo do Vencimento".

## Refinamento da Decisão B — situações válidas no cadastro inicial
O cadastro de um novo recluso representa sempre um evento de entrada sob custódia. Por isso, a situação jurídica inicial (definida no ato de cadastro, conforme Decisão B) só pode ser `Preventivo` ou `Condenado` — nunca `Libertado`. A situação `Libertado` só é atingível posteriormente, através da alteração do processo judicial (RG06), no fluxo que encerra a prisão preventiva, liberta a cela, e regista histórico/movimentação de saída — a implementar no módulo Processos Judiciais.
Consequência: `cela_id` passa a ser obrigatória no momento do cadastro (ambas as situações válidas implicam internamento), mantendo-se opcional apenas na edição, para acomodar reclusos já libertados através do fluxo acima.

## Decisão D — Isolamento físico entre presos preventivos e condenados
Regra trazida pelo utilizador (não constava explicitamente nos documentos originais analisados; registada aqui como decisão aprovada, à semelhança de RN05).

Cada Bloco é classificado exclusivamente como `Preventivo` ou `Condenado` (sem tipo "Misto"). A atribuição de cela a um recluso deve respeitar a compatibilidade entre a situação jurídica do recluso e o tipo do bloco:
- Recluso `Preventivo` só pode ser atribuído a uma cela de um bloco `Preventivo`.
- Recluso `Condenado` só pode ser atribuído a uma cela de um bloco `Condenado`.
- Recluso `Libertado` não deve ter cela atribuída (reforça a Decisão A).

Esta validação é aplicada tanto no cadastro (situação escolhida pelo utilizador) como na edição (situação atual do recluso, já que só muda via processo judicial — Decisão B). Validação obrigatória no backend, independentemente da filtragem no frontend.

Se não existirem celas compatíveis disponíveis para a situação em causa, o sistema deve informar a ausência de capacidade compatível — nunca atribuir automaticamente uma cela de tipo incompatível.

### Pendência identificada (fora do âmbito desta decisão, a tratar a seguir)
O sistema ainda não valida a capacidade máxima da cela (`celas.capacidade_maxima`) no momento da atribuição — é possível hoje ultrapassar a lotação sem aviso. Fica registado como próximo ajuste.

## Decisão E — Crime/acusação com opção "Outro" e rótulo contextual
O crime associado a um processo judicial pertence ao Processo Judicial (não ao Recluso), já que um recluso pode ter vários processos com crimes distintos — coerente com o MER original.

Além do catálogo fixo (`crimes`), o utilizador pode escolher "Outro" e escrever uma descrição livre, guardada em `processos_judiciais.crime_outro`. Nesse caso `crime_id` fica nulo. Quando um crime do catálogo é escolhido, `crime_outro` fica nulo — os dois campos são mutuamente exclusivos.

Rótulo do campo no formulário (apenas apresentação, não estrutura de dados):
- Recluso em situação `Preventivo` → "Acusação / Crime Imputado" (ainda não há condenação definitiva).
- Recluso em situação `Condenado` → "Crime pelo qual foi Condenado".

A situação de referência para decidir o rótulo é a do recluso associado ao processo, no momento em que o processo é criado ou visualizado.

## Decisão F — Ação "Alterar Situação Jurídica" (Regra 3)
Matriz de transições permitidas, confirmada pelo utilizador:
- Preventivo → Condenado
- Preventivo → Libertado
- Condenado → Libertado
- Libertado é estado terminal (não permite transição). Uma nova detenção da mesma pessoa é um novo cadastro, não uma reversão.
- Condenado → Preventivo não é permitido nesta versão (não é fluxo padrão; pode ser reavaliado se surgir necessidade real, ex.: anulação de sentença).

Transação executada de forma atómica ao confirmar a alteração:
1. Atualiza `processos_judiciais.situacao_juridica_id`.
2. Atualiza `reclusos.situacao_juridica_id`.
3. Regista em `historico_situacoes_juridicas` (situação anterior → nova, ligado ao processo e ao recluso).
4. Regista movimentação(ões) em `movimentacoes`.
5. Se nova situação = `Libertado`: liberta a cela do recluso (`cela_id = null`).
6. Se nova situação = `Condenado` (vindo de `Preventivo`): a cela atual está num bloco `Preventivo` (Decisão D), logo passa a ser **incompatível**. A ação exige a escolha de uma nova cela num bloco `Condenado` (mesma validação de compatibilidade/capacidade do cadastro), registando uma movimentação de transferência.

### Limitação assumida (não resolvida pela documentação original)
Um recluso pode ter vários processos judiciais em simultâneo. Esta ação atualiza a situação jurídica "oficial" do recluso (usada para cela/isolamento) a partir de **um único processo de cada vez** — não existe ainda lógica para reconciliar situações de múltiplos processos concorrentes (ex.: condenado num processo mas ainda preventivo noutro em paralelo). Fica assumido, por agora, que a situação do recluso reflete sempre a alteração mais recente confirmada, seja qual for o processo. Sinalizado para revisão futura se necessário.

## Decisão G — Matriz definitiva de permissões por perfil e novo módulo Configurações
Especificação completa dada pelo utilizador, substituindo a distinção genérica "consultar/operar" por uma matriz explícita por módulo:

**Administrador**: acesso administrativo completo a todos os módulos, incluindo Utilizadores, Auditoria e Configurações.

**Diretor**: apenas consulta em todos os módulos operacionais (Reclusos, Processos, Prisão Preventiva, Alertas, Celas, Visitas, Movimentações) + consulta e geração de Relatórios. Nunca cria, edita ou elimina dados operacionais. Sem acesso a Utilizadores, Auditoria, Configurações.

**Agente Prisional**: opera o dia-a-dia (Reclusos, Processos, Celas, Visitas, Movimentações), mas apenas consulta Prisão Preventiva e Alertas (não gere esses dois). Sem acesso a Relatórios, Utilizadores, Auditoria, Configurações.

Novo módulo **Configurações** (Administrador apenas): dados gerais da instituição (nome, contacto), configurações de notificações/alertas, parâmetros administrativos gerais. Explicitamente **não inclui** prazos legais ou regras de negócio jurídicas — esses continuam geridos pelas regras de negócio do sistema, não editáveis livremente aqui.

Regra de segurança reforçada: a ocultação de itens no menu é só uma camada de conforto visual — a autorização real acontece sempre no backend (Gates/Policies + middleware nas rotas), independentemente do que o menu mostra.

## Decisão H — Separação: Configurações institucionais vs. Preferências do utilizador
Página "Configurações" passa a ter duas secções tecnicamente separadas:

**Dados da Instituição** (tabela `configuracoes`, global, linha única): nome, sigla, endereço, telefone, e-mail. Usados futuramente em documentos/relatórios/PDFs (cabeçalhos, rodapés). Só o Administrador pode ver/editar esta secção.

**Preferências do Utilizador** (nova tabela `preferencias_utilizador`, 1:1 com `users`): tema (claro/escuro/automático), tamanho da fonte (pequeno/normal/grande), alertas visuais (ativo/inativo), som para alertas críticos (ativo/inativo), bloqueio automático de sessão (5/10/15 minutos, sem opção "nunca" — é medida de segurança obrigatória). Qualquer utilizador autenticado (Administrador, Diretor, Agente Prisional) pode ver/editar apenas as suas próprias preferências.

A página /configuracoes fica acessível a todos os utilizadores autenticados; a secção institucional só é renderizada e só pode ser submetida por quem tem a permissão `gerir-configuracoes` (Administrador).

### Limitações assumidas nesta fase (sinalizadas ao utilizador)
- Tema "Escuro"/"Automático": preferência guardada e mecanismo de alternância preparado, mas o sistema ainda não tem variantes de estilo escuro desenhadas nos componentes existentes — sem efeito visual até isso ser construído.
- Alertas visuais / som de alertas críticos: preferência guardada, sem efeito prático até o módulo de Alertas ser implementado (bloqueado pelas pendências jurídicas 1-3).
- Tamanho da fonte e bloqueio automático de sessão: implementados com efeito real.

## Decisão I — Prisão Preventiva: fases, prazos e limitação legal assumida
Baseado no artigo 256.º do Código de Processo Penal (Lei n.º 25/2019, alterada pela Lei n.º 18/2020), confirmado em fonte primária (Boletim da República) e cruzado com jurisprudência do Tribunal Supremo.

**Fase 1** (início da prisão preventiva → dedução da acusação): 4 meses (normal) / 6 meses (categoria especial: terrorismo, criminalidade violenta/altamente organizada, ou crime com pena máxima > 8 anos) / 12 meses (excepcional complexidade, declarável só durante a 1ª instância).

**Fase 2** (notificação da acusação → despacho de pronúncia, só se houver audiência preliminar): 4 / 10 / 16 meses, nas mesmas condições.

**Fase 3** (despacho de pronúncia → sentença de 1ª instância): **sem prazo legal máximo definido na lei actual** — limitação confirmada, não inventada. O sistema mostra apenas tempo decorrido e o estado "Acompanhamento sem prazo legal definido", nunca "Vencido".

**Fase Recurso** (após condenação em 1ª instância, processo em recurso): a prisão preventiva extingue-se quando a sua duração total atingir a duração da pena fixada em 1ª instância.

Prazos sempre calculados em meses de calendário (`addMonths`), nunca convertidos para dias fixos.

**Não implementado** (pendente de validação jurídica adicional, sinalizado ao utilizador): regra sobre processos múltiplos não poderem ultrapassar os limites legais — não encontrada em fonte consultada.

Estado "Próximo do Vencimento": limiar em dias parametrizável em Configurações (`dias_alerta_prisao_preventiva`), por omissão 15 dias. É um alerta operacional do SIGEP, nunca altera o prazo legal.

Tabela `prisoes_preventivas`: 1:1 com `processos_judiciais`. Sem rota de eliminação (dado tratar-se de dados de acompanhamento legal, mesma cautela usada em `movimentacoes`).
