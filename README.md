<div align="center">

# 🏛️ SIGEP

### Sistema de Gestão Penitenciária

Aplicação web para apoiar a gestão de um estabelecimento penitenciário, com destaque para o **controlo dos prazos da prisão preventiva**.

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)

</div>

---

## 📖 Sobre o projecto

O SIGEP foi desenvolvido no âmbito da monografia de Licenciatura em Engenharia Informática, tendo como caso de estudo um estabelecimento penitenciário provincial em Moçambique. O sistema centraliza as informações dos reclusos e dos processos judiciais e calcula automaticamente os prazos da prisão preventiva, avisando quando estão próximos do fim ou vencidos.

> 🧪 Todos os dados de demonstração incluídos neste repositório são fictícios.

## ✨ Funcionalidades

| | Módulo | Descrição |
| --- | --- | --- |
| 👤 | **Reclusos** | Registo, consulta e edição, com fotografia, situação jurídica e cela |
| ⚖️ | **Processos judiciais** | Acompanhamento de cada processo, crime e histórico de alterações da situação jurídica (Preventivo, Condenado, Libertado) |
| ⏳ | **Prisão preventiva** | Registo de acontecimentos processuais (acusação, pronúncia, excepcional complexidade, sentença, recurso) e cálculo automático da fase e do prazo, com base no artigo 256.º do Código de Processo Penal (Lei n.º 18/2020) |
| 🔔 | **Alertas de prazos** | Processos vencidos, próximos do vencimento e sem prazo legal definido, com verificação periódica enquanto a sessão está aberta |
| 🏢 | **Blocos e celas** | Gestão de alojamento, com validação por sexo, situação jurídica e capacidade |
| 🤝 | **Visitas** | Registo de visitantes e visitas |
| 🔄 | **Movimentações** | Histórico de transferências e alterações de situação |
| 📄 | **Relatórios** | Exportação em PDF |
| 🛠️ | **Administração** | Utilizadores, auditoria e configurações da instituição |

## 👥 Perfis de acesso

| Perfil | Acesso |
| --- | --- |
| 🔑 **Administrador** | Acesso total, incluindo utilizadores, auditoria, configurações e eliminações lógicas |
| 🧭 **Director** | Consulta de todos os módulos e relatórios |
| 🛡️ **Agente Prisional** | Operação diária: reclusos, processos, prisão preventiva, celas, visitas e movimentações |

🗂️ Nada é eliminado fisicamente: as eliminações são lógicas (*soft deletes*) e restritas ao Administrador.

## 🧰 Tecnologias

- **Back-end:** PHP 8.3+ e Laravel 13
- **Base de dados:** MySQL / MariaDB
- **Front-end:** Blade, Tailwind CSS 4 e Vite
- **Relatórios:** DomPDF

## 🚀 Instalação

```bash
git clone https://github.com/LidsonPave/sigep.git
cd sigep
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edite o ficheiro `.env`:

- 🗄️ configure a ligação à base de dados (`DB_*`);
- 🔐 defina `SIGEP_ADMIN_PASSWORD` com a senha do administrador inicial (mínimo 12 caracteres). Esta senha **não** está no código.

Depois:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Abra `http://127.0.0.1:8000/login` e entre com `admin@sigep.local` e a senha definida em `SIGEP_ADMIN_PASSWORD`.

> ⚠️ Altere a senha depois do primeiro acesso, em Utilizadores.
>
> 🌐 Algumas bibliotecas de interface (ícones, gráficos e selecção de datas) são carregadas por CDN, pelo que é necessária ligação à internet.

### 🧪 Dados de demonstração (opcional)

```bash
php artisan db:seed --class=DemonstracaoSeeder
```

Cria reclusos, processos, visitas e alojamentos fictícios, sem fotografias.

### ✅ Testes

```bash
php artisan test
```

## 📚 Documentação

As decisões de negócio tomadas durante o desenvolvimento estão em [`docs/DECISOES_APROVADAS.md`](docs/DECISOES_APROVADAS.md).

## 👨‍💻 Autor

**Lidson Pave** — [![GitHub](https://img.shields.io/badge/GitHub-LidsonPave-181717?style=flat&logo=github)](https://github.com/LidsonPave)
