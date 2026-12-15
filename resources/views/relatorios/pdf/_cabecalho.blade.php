<div class="cabecalho-fixo">
    <table class="cabecalho-topo">
        <tr>
            <td class="celula-logo">
                @if ($logotipoPdfPath ?? null)
                    <img src="{{ $logotipoPdfPath }}" class="logo-img">
                @else
                    <div class="logo-placeholder">LOGO</div>
                @endif
            </td>
            <td>
                <div class="nome-instituicao">
                    {{ $configuracao->nome_instituicao }}{{ $configuracao->sigla ? ' (' . $configuracao->sigla . ')' : '' }}
                </div>
                <div class="info-instituicao">SIGEP — Sistema de Gestão Penitenciária</div>
                @if ($configuracao->endereco || $configuracao->telefone || $configuracao->email)
                    <div class="info-instituicao">
                        {{ $configuracao->endereco }}
                        @if ($configuracao->telefone) &middot; {{ $configuracao->telefone }} @endif
                        @if ($configuracao->email) &middot; {{ $configuracao->email }} @endif
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <div class="linha-separadora-topo"></div>

    <table class="bloco-titulo-relatorio">
        <tr>
            <td>
                <div class="titulo-relatorio">{{ $tituloRelatorio }}</div>
                <div class="subtitulo-relatorio">SIGEP — Sistema de Gestão Penitenciária</div>
            </td>
        </tr>
    </table>

    <table class="linha-info-geracao">
        <tr>
            <td>Documento gerado pelo sistema em {{ $geradoEm->format('d/m/Y \à\s H:i') }}</td>
        </tr>
    </table>

    @if (count($filtrosAplicados) > 0)
        <div class="filtros-aplicados">
            @foreach ($filtrosAplicados as $rotulo => $valor)
                <span><strong>{{ $rotulo }}:</strong> {{ $valor }}</span>
            @endforeach
        </div>
    @endif
</div>
