@page { margin: 3cm 2cm 2cm 3cm; }

body {
    font-family: 'Helvetica', 'Arial', sans-serif;
    font-size: 10.5px;
    color: #1e293b;
}

/* ===== Cabecalho fixo, alinhado a esquerda ===== */
.cabecalho-fixo {
    position: fixed; top: -99px; left: 0; right: 0; height: 90px;
}
.cabecalho-topo { width: 100%; border-collapse: collapse; }
.cabecalho-topo td { vertical-align: middle; padding: 0; }
.cabecalho-topo .celula-logo { width: 50px; }
.cabecalho-topo .logo-img { height: 36px; }
.cabecalho-topo .logo-placeholder {
    display: inline-block; height: 34px; width: 34px;
    border: 1.5px solid #cbd5e1; border-radius: 50%;
    text-align: center; line-height: 40px; font-size: 7px; color: #94a3b8;
}
.cabecalho-topo .nome-instituicao { font-size: 13px; font-weight: bold; color: #0f172a; }
.cabecalho-topo .info-instituicao { font-size: 7.5px; color: #64748b; margin-top: 1px; }

.linha-separadora-topo { border-bottom: 1.5px solid #1e3a8a; margin-top: 6px; }

.bloco-titulo-relatorio { width: 100%; border-collapse: collapse; margin-top: 6px; }
.bloco-titulo-relatorio td { vertical-align: top; padding: 0; line-height: 1.15; }
.titulo-relatorio { font-size: 16px; font-weight: bold; color: #1e3a8a; letter-spacing: 0.2px; }
.subtitulo-relatorio { font-size: 7.5px; color: #64748b; margin-top: 1px; }

.linha-info-geracao { width: 100%; border-collapse: collapse; margin-top: 5px; }
.linha-info-geracao td { font-size: 7.5px; color: #94a3b8; padding: 0; }
.linha-info-geracao .pagina { text-align: right; }

.filtros-aplicados { margin-top: 4px; }
.filtros-aplicados span {
    font-size: 8px; color: #475569; background: #f1f5f9;
    border-radius: 20px; padding: 3px 12px; display: inline-block; margin-right: 4px;
}
.filtros-aplicados strong { color: #1e3a8a; }

/* ===== Rodape fixo (2 colunas), reservado espaco suficiente em todas as paginas ===== */
.rodape-fixo {
    position: fixed; bottom: -65px; left: 0; right: 0; height: 60px;
    border-top: 1px solid #d1d5db; padding-top: 6px;
}
.rodape-tabela { width: 100%; border-collapse: collapse; }
.rodape-tabela td { font-size: 7.5px; color: #94a3b8; vertical-align: top; padding: 0; }
.rodape-tabela .rodape-direita { text-align: right; }
.rodape-tabela strong { color: #64748b; }

/* ===== Marca de agua ===== */
.marca-dagua-texto {
    position: fixed; top: 380px; left: -80px; width: 750px; text-align: center;
    font-size: 130px; font-weight: bold; letter-spacing: 6px;
    color: #000000; opacity: 0.03; transform: rotate(-30deg);
}

.total-registos { font-size: 9px; color: #6b7280; margin: 20px 0 16px 0; }

/* ===== Bloco de Resumo — sempre depois da tabela, nunca no meio ===== */
.resumo-caixa {
    background: #eff6ff; border: 1px solid #dbeafe; border-radius: 6px;
    padding: 16px 6px; margin-top: 22px; width: 100%; border-collapse: collapse;
    page-break-inside: avoid;
}
.resumo-caixa td {
    text-align: center; vertical-align: top; padding: 0 4px;
    border-right: 1px solid #dbeafe;
}
.resumo-caixa td:last-child { border-right: none; }
.resumo-caixa .resumo-numero { font-size: 20px; font-weight: bold; color: #1e3a8a; }
.resumo-caixa .resumo-numero.alerta { color: #b91c1c; }
.resumo-caixa .resumo-rotulo { font-size: 7.5px; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; margin-top: 3px; }

/* ===== Tabela de dados — com paginacao segura para dompdf ===== */
table.tabela-dados {
    width: 100%; border-collapse: collapse;
}
table.tabela-dados thead { display: table-header-group; } /* repete o cabecalho em cada pagina nova */
table.tabela-dados thead tr { background: #1e3a8a; }
table.tabela-dados th {
    color: #ffffff; text-align: left; padding: 9px 11px;
    font-size: 8px; text-transform: uppercase; letter-spacing: 0.4px; font-weight: bold;
}
table.tabela-dados td {
    padding: 8px 11px; font-size: 10px; border-bottom: 1px solid #e2e8f0;
}
table.tabela-dados tbody tr { page-break-inside: avoid; } /* nunca corta uma linha a meio entre paginas */
table.tabela-dados tbody tr:nth-child(even) { background: #f8fafc; }
table.tabela-dados tbody tr:last-child td { border-bottom: none; }

/* ===== Badges (mesma paleta semantica do resto do SIGEP) ===== */
.badge {
    display: inline-block; padding: 3px 11px; border-radius: 10px;
    font-size: 8.5px; font-weight: bold;
}
.badge-amber { background: #fef3c7; color: #92400e; }
.badge-red { background: #fee2e2; color: #991b1b; }
.badge-gray { background: #f1f5f9; color: #475569; }
.badge-blue { background: #dbeafe; color: #1e40af; }
.badge-green { background: #dcfce7; color: #166534; }
.badge-navy { background: #1e3a8a; color: #ffffff; }
