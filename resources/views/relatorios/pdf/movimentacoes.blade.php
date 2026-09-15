<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>@include('relatorios.pdf._estilos')</style>
</head>
<body>
@include('relatorios.pdf._marca_dagua')
@include('relatorios.pdf._cabecalho')

<p class="total-registos">{{ $resultados->count() }} registo(s) encontrado(s)</p>

<table class="tabela-dados">
    <thead>
        <tr>
            <th>Recluso</th>
            <th>Tipo</th>
            <th>Descrição</th>
            <th>Origem</th>
            <th>Destino</th>
            <th>Data/Hora</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $m)
        <tr>
            <td>{{ $m->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td><span class="badge badge-blue">{{ $m->tipo }}</span></td>
            <td>{{ $m->descricao }}</td>
            <td>{{ $m->origem ?? '—' }}</td>
            <td>{{ $m->destino ?? '—' }}</td>
            <td>{{ \Carbon\Carbon::parse($m->data_movimentacao)->format('d/m/Y H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
