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
            <th>Bloco</th>
            <th>Cela</th>
            <th>Capacidade</th>
            <th>Ocupação</th>
            <th>Vagas</th>
            <th>%</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $c)
        @php
            $percentual = $c->capacidade_maxima > 0 ? round(($c->reclusos_count / $c->capacidade_maxima) * 100) : 0;
            $classeBadge = $percentual >= 100 ? 'badge-red' : ($percentual >= 75 ? 'badge-amber' : 'badge-green');
        @endphp
        <tr>
            <td>{{ $c->bloco->nome }} ({{ $c->bloco->tipo_ocupacao }})</td>
            <td>{{ $c->numero }}</td>
            <td>{{ $c->capacidade_maxima }}</td>
            <td>{{ $c->reclusos_count }}</td>
            <td>{{ max($c->capacidade_maxima - $c->reclusos_count, 0) }}</td>
            <td><span class="badge {{ $classeBadge }}">{{ $percentual }}%</span></td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
