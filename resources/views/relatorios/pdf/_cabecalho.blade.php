<div class="cabecalho-fixo">
    @if ($configuracao->logotipo)
        <img src="{{ storage_path('app/public/' . $configuracao->logotipo) }}" class="logo-img"><br>
    @else
        <div class="logo-placeholder">LOGO</div><br>
    @endif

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

    <div class="linha-separadora"></div>

    <div class="titulo-relatorio">{{ $tituloRelatorio }}</div>

    @if (count($filtrosAplicados) > 0)
        <div class="filtros-aplicados">
            <span>
                @foreach ($filtrosAplicados as $rotulo => $valor)
                    <strong>{{ $rotulo }}:</strong> {{ $valor }}@if (! $loop->last) &nbsp;&nbsp;|&nbsp;&nbsp; @endif
                @endforeach
            </span>
        </div>
    @endif
</div>
