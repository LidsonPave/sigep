<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>@include('relatorios.pdf._estilos')</style>
</head>
<body>
@include('relatorios.pdf._marca_dagua')
@include('relatorios.pdf._cabecalho')

<p class="total-registos">{{ $resultados->count() }} registo(s) encontrado(s).</p>

<table class="tabela-dados">
    <thead>
        <tr>
            <th>Data</th>
            <th>Recluso</th>
            <th>Visitante</th>
            <th>Documento</th>
            <th>Entrada</th>
            <th>Saída</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $v)
        <tr>
            <td>{{ $v->data_visita->format('d/m/Y') }}</td>
            <td>{{ $v->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td>{{ $v->visitante->nome_completo }}</td>
            <td>{{ $v->visitante->documento }}</td>
            <td>{{ substr($v->hora_entrada, 0, 5) }}</td>
            <td>{{ $v->hora_saida ? substr($v->hora_saida, 0, 5) : '—' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
