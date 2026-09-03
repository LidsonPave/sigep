@page { margin: 140px 40px 90px 40px; }

body {
    font-family: 'Helvetica', 'Arial', sans-serif;
    font-size: 11px;
    color: #1f2937;
}

.cabecalho-fixo {
    position: fixed;
    top: -120px;
    left: 0;
    right: 0;
    height: 115px;
}

.cabecalho-fixo table.topo { width: 100%; border-collapse: collapse; }
.cabecalho-fixo .logo-celula { width: 60px; vertical-align: middle; }
.cabecalho-fixo .logo-placeholder {
    height: 50px; width: 50px; border: 1px solid #cbd5e1; border-radius: 6px;
    text-align: center; line-height: 50px; font-size: 8px; color: #94a3b8;
}
.cabecalho-fixo .nome-instituicao { font-size: 14px; font-weight: bold; color: #0f172a; }
.cabecalho-fixo .info-instituicao { font-size: 9px; color: #6b7280; margin-top: 1px; }
.cabecalho-fixo .linha-topo { border-bottom: 2px solid #1e293b; padding-bottom: 8px; }

.titulo-relatorio {
    font-size: 15px; font-weight: bold; color: #1e293b;
    margin: 14px 0 4px 0; text-align: center; text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filtros-aplicados {
    font-size: 9px; color: #6b7280; text-align: center; margin-bottom: 4px;
}
.filtros-aplicados strong { color: #374151; }

.rodape-fixo {
    position: fixed; bottom: -70px; left: 0; right: 0; height: 60px;
    border-top: 1px solid #d1d5db; padding-top: 6px;
    font-size: 8px; color: #9ca3af; text-align: center; line-height: 1.5;
}
.numero-pagina:after { content: "Página " counter(page) " de " counter(pages); }

.marca-dagua-texto {
    position: fixed; top: 320px; left: 90px;
    font-size: 90px; font-weight: bold; color: #000000; opacity: 0.045;
    transform: rotate(-30deg);
}
.marca-dagua-imagem {
    position: fixed; top: 260px; left: 170px; opacity: 0.06;
}

table.tabela-dados { width: 100%; border-collapse: collapse; margin-top: 6px; }
table.tabela-dados th {
    background: #f1f5f9; text-align: left; padding: 6px 8px;
    font-size: 8px; text-transform: uppercase; color: #475569;
    border-bottom: 1px solid #cbd5e1;
}
table.tabela-dados td {
    padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 9.5px;
}
table.tabela-dados tr:nth-child(even) { background: #fafafa; }
.total-registos { font-size: 9px; color: #6b7280; margin-bottom: 8px; }
