<div class="cabecalho-fixo">
    <table class="topo linha-topo">
        <tr>
            <td class="logo-celula">
                @if ($configuracao->logotipo)
                    <img src="{{ storage_path('app/public/' . $configuracao->logotipo) }}" style="height: 50px;">
                @else
                    <div class="logo-placeholder">LOGO</div>
                @endif
            </td>
            <td>
                <div class="nome-instituicao">
                    {{ $configuracao->nome_instituicao }}{{ $configuracao->sigla ? ' (' . $configuracao->sigla . ')' : '' }}
                </div>
                <div class="info-instituicao">SIGEP — Sistema de Gestão Penal</div>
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

    <div class="titulo-relatorio">{{ $tituloRelatorio }}</div>

    @if (count($filtrosAplicados) > 0)
        <div class="filtros-aplicados">
            @foreach ($filtrosAplicados as $rotulo => $valor)
                <strong>{{ $rotulo }}:</strong> {{ $valor }}@if (! $loop->last) &nbsp;&nbsp;|&nbsp;&nbsp; @endif
            @endforeach
        </div>
    @endif
</div>
