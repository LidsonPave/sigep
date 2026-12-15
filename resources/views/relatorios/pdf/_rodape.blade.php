<div class="rodape-fixo">
    <table class="rodape-tabela">
        <tr>
            <td>
                <strong>SIGEP — Sistema de Gestão Penitenciária</strong><br>
                {{ $configuracao->nome_instituicao }}
                @if ($configuracao->endereco) &middot; {{ $configuracao->endereco }} @endif
            </td>
            <td class="rodape-direita">
                Documento gerado em {{ $geradoEm->format('d/m/Y \à\s H:i') }}
            </td>
        </tr>
    </table>
</div>

<script type="text/php">
if (isset($pdf)) {
    $texto = "Página {PAGE_NUM} de {PAGE_COUNT}";
    $fonte = $fontMetrics->getFont("Helvetica", "bold");
    $tamanho = 7.5;
    $largura = $fontMetrics->getTextWidth($texto, $fonte, $tamanho);
    $x = $pdf->get_width() - 32 - $largura;
    $y = $pdf->get_height() - 44;
    $pdf->page_text($x, $y, $texto, $fonte, $tamanho, array(0.12, 0.23, 0.54));
}
</script>
