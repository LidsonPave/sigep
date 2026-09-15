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

@php
    $totalCelasResumo = $resultados->count();
    $capacidadeTotalResumo = $resultados->sum('capacidade_maxima');
    $ocupacaoTotalResumo = $resultados->sum('reclusos_count');
    $vagasTotalResumo = max($capacidadeTotalResumo - $ocupacaoTotalResumo, 0);
    $taxaOcupacaoResumo = $capacidadeTotalResumo > 0 ? round(($ocupacaoTotalResumo / $capacidadeTotalResumo) * 100, 1) : 0;
@endphp

<table class="resumo-caixa">
    <tr>
        <td>
            <div class="resumo-numero">{{ $totalCelasResumo }}</div>
            <div class="resumo-rotulo">Total de Celas</div>
        </td>
        <td>
            <div class="resumo-numero">{{ $capacidadeTotalResumo }}</div>
            <div class="resumo-rotulo">Capacidade Total</div>
        </td>
        <td>
            <div class="resumo-numero">{{ $ocupacaoTotalResumo }}</div>
            <div class="resumo-rotulo">Ocupação</div>
        </td>
        <td>
            <div class="resumo-numero">{{ $vagasTotalResumo }}</div>
            <div class="resumo-rotulo">Vagas Disponíveis</div>
        </td>
        <td>
            <div class="resumo-numero {{ $taxaOcupacaoResumo >= 90 ? 'alerta' : '' }}">{{ $taxaOcupacaoResumo }}%</div>
            <div class="resumo-rotulo">Taxa de Ocupação</div>
        </td>
    </tr>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
