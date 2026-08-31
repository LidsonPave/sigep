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
