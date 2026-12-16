# SIGEP — Sistema de Gestão Penitenciária

Aplicação web para apoiar a gestão de um estabelecimento penitenciário, com destaque para o **controlo dos prazos da prisão preventiva**. Foi desenvolvida no âmbito da monografia de Licenciatura em Engenharia Informática, tendo como caso de estudo um estabelecimento penitenciário provincial em Moçambique.

> Todos os dados de demonstração incluídos neste repositório são fictícios.

## Funcionalidades

- **Reclusos:** registo, consulta e edição, com fotografia, situação jurídica e cela.
- **Processos judiciais:** acompanhamento de cada processo, crime e histórico de alterações da situação jurídica (Preventivo, Condenado, Libertado).
- **Prisão preventiva:** início do acompanhamento, registo de acontecimentos processuais (acusação, pronúncia, excepcional complexidade, sentença, recurso) e cálculo automático da fase e do prazo, com base no artigo 256.º do Código de Processo Penal (Lei n.º 18/2020).
- **Alertas de prazos:** processos vencidos, próximos do vencimento e sem prazo legal definido, com verificação periódica enquanto a sessão está aberta.
- **Blocos e celas:** gestão de alojamento, com validação por sexo, situação jurídica e capacidade.
- **Visitas e movimentações:** registo de visitantes, visitas e transferências.
- **Relatórios** em PDF.
- **Utilizadores, auditoria e configurações** da instituição.

### Perfis de acesso

| Perfil | Acesso |
| --- | --- |
| Administrador | Acesso total, incluindo utilizadores, auditoria, configurações e eliminações lógicas |
| Director | Consulta de todos os módulos e relatórios |
| Agente Prisional | Operação diária: reclusos, processos, prisão preventiva, celas, visitas e movimentações |

Nada é eliminado fisicamente: as eliminações são lógicas (*soft deletes*) e restritas ao Administrador.

## Tecnologias

- PHP 8.3 ou superior e Laravel 13
- MySQL / MariaDB
- Blade, Tailwind CSS 4 e Vite
- DomPDF para os relatórios

## Instalação

```bash
git clone https://github.com/LidsonPave/sigep.git
cd sigep
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edite o ficheiro `.env`:

- configure a ligação à base de dados (`DB_*`);
- defina `SIGEP_ADMIN_PASSWORD` com a senha do administrador inicial (mínimo 12 caracteres). Esta senha **não** está no código.

Depois:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Abra `http://127.0.0.1:8000/login` e entre com `admin@sigep.local` e a senha definida em `SIGEP_ADMIN_PASSWORD`. Altere a senha depois do primeiro acesso, em Utilizadores.

> Algumas bibliotecas de interface (ícones, gráficos e selecção de datas) são carregadas por CDN, pelo que é necessária ligação à internet.

### Dados de demonstração (opcional)

```bash
php artisan db:seed --class=DemonstracaoSeeder
```

Cria reclusos, processos, visitas e alojamentos fictícios, sem fotografias.

### Testes

```bash
php artisan test
```

## Documentação

As decisões de negócio tomadas durante o desenvolvimento estão em [`docs/DECISOES_APROVADAS.md`](docs/DECISOES_APROVADAS.md).

## Autor

Lidson Pave — [@LidsonPave](https://github.com/LidsonPave)
