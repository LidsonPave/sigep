<div class="rodape-fixo">
    SIGEP — Sistema de Gestão Penal<br>
    Documento gerado pelo sistema em {{ $geradoEm->format('d/m/Y \à\s H:i') }}
</div>

<script type="text/php">
if (isset($pdf)) {
    $texto = "Página {PAGE_NUM} de {PAGE_COUNT}";
    $fonte = $fontMetrics->getFont("Helvetica");
    $tamanho = 8;
    $largura = $fontMetrics->getTextWidth($texto, $fonte, $tamanho);
    $x = ($pdf->get_width() - $largura) / 2;
    $y = $pdf->get_height() - 22;
    $pdf->page_text($x, $y, $texto, $fonte, $tamanho, array(0.58, 0.64, 0.72));
}
</script>
