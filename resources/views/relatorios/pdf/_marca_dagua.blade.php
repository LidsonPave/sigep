@if ($configuracao->logotipo)
    <img src="{{ storage_path('app/public/' . $configuracao->logotipo) }}" class="marca-dagua-imagem" width="260">
@else
    <div class="marca-dagua-texto">SIGEP</div>
@endif
