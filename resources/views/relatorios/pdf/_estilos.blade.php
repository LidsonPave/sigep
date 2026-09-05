@page { margin: 175px 35px 90px 35px; }

body {
    font-family: 'Helvetica', 'Arial', sans-serif;
    font-size: 10.5px;
    color: #1e293b;
}

/* Cabecalho centrado */
.cabecalho-fixo {
    position: fixed; top: -155px; left: 0; right: 0; height: 150px;
    text-align: center;
}
.cabecalho-fixo .logo-img { height: 58px; margin-bottom: 6px; }
.cabecalho-fixo .logo-placeholder {
    display: inline-block; height: 56px; width: 56px;
    border: 1.5px solid #cbd5e1; border-radius: 50%;
    line-height: 56px; font-size: 8px; color: #94a3b8; margin-bottom: 6px;
}
.cabecalho-fixo .nome-instituicao {
    font-size: 15px; font-weight: bold; color: #0f172a; letter-spacing: 0.3px;
}
.cabecalho-fixo .info-instituicao { font-size: 8.5px; color: #64748b; margin-top: 2px; }
.cabecalho-fixo .linha-separadora {
    border-bottom: 2.5px solid #1e3a8a; width: 100px; margin: 10px auto 0 auto;
}

.titulo-relatorio {
    font-size: 16px; font-weight: bold; color: #1e3a8a;
    margin: 16px 0 6px 0; text-align: center; text-transform: uppercase; letter-spacing: 1px;
}

.filtros-aplicados {
    text-align: center; margin-bottom: 4px;
}
.filtros-aplicados span {
    font-size: 8.5px; color: #475569; background: #f1f5f9;
    border-radius: 20px; padding: 4px 14px; display: inline-block;
}
.filtros-aplicados strong { color: #1e3a8a; }

.rodape-fixo {
    position: fixed; bottom: -70px; left: 0; right: 0; height: 60px;
    border-top: 1px solid #d1d5db; padding-top: 6px;
    font-size: 8px; color: #9ca3af; text-align: center; line-height: 1.5;
}

.marca-dagua-texto {
    position: fixed;
    top: 380px;
    left: -80px;
    width: 750px;
    text-align: center;
    font-size: 130px;
    font-weight: bold;
    letter-spacing: 6px;
    color: #000000;
    opacity: 0.045;
    transform: rotate(-30deg);
}

.total-registos { font-size: 9px; color: #6b7280; margin-bottom: 8px; text-align: center; }

/* Tabela moderna: cabecalho escuro, linhas alternadas, sem bordas verticais */
table.tabela-dados { width: 100%; border-collapse: collapse; margin-top: 8px; }
table.tabela-dados thead tr { background: #0f172a; }
table.tabela-dados th {
    color: #ffffff; text-align: left; padding: 9px 10px;
    font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.4px; font-weight: bold;
}
table.tabela-dados td {
    padding: 8px 10px; font-size: 9.5px; border-bottom: 1px solid #e2e8f0;
}
table.tabela-dados tbody tr:nth-child(even) { background: #f8fafc; }
table.tabela-dados tbody tr:last-child td { border-bottom: none; }

/* Badges de situacao/tipo/ocupacao, mesma paleta semantica usada no resto do SIGEP */
.badge {
    display: inline-block; padding: 2.5px 10px; border-radius: 10px;
    font-size: 8px; font-weight: bold;
}
.badge-amber { background: #fef3c7; color: #92400e; }
.badge-red { background: #fee2e2; color: #991b1b; }
.badge-gray { background: #f1f5f9; color: #475569; }
.badge-blue { background: #dbeafe; color: #1e40af; }
.badge-green { background: #dcfce7; color: #166534; }
