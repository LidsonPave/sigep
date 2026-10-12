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
            <th>Nº Processo</th>
            <th>Fase</th>
            <th>Início</th>
            <th>Limite</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $pp)
        @php
            $classeBadge = match ($pp->calculo['estado']) {
                'vencido' => 'badge-red',
                'proximo' => 'badge-amber',
                'sem_prazo' => 'badge-amber',
                default => 'badge-gray',
            };
        @endphp
        <tr>
            <td>{{ $pp->processo->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td>{{ $pp->processo->numero_processo }}</td>
            <td>{{ $pp->calculo['fase'] }}</td>
            <td>{{ $pp->data_inicio->format('d/m/Y') }}</td>
            <td>{{ $pp->calculo['dataLimite'] ? $pp->calculo['dataLimite']->format('d/m/Y') : '—' }}</td>
            <td><span class="badge {{ $classeBadge }}">{{ $pp->calculo['estadoLabel'] }}</span>
                @if ($pp->encerrada)<div style="font-size:8px; margin-top:3px;">Término: {{ $pp->data_fim->format('d/m/Y') }}</div>@endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@php
    $encerradosResumo = $resultados->filter(fn ($pp) => $pp->encerrada)->count();
    $totalResumo = $resultados->count();
    $vencidosResumo = $resultados->filter(fn ($pp) => $pp->calculo['estado'] === 'vencido')->count();
    $proximosResumo = $resultados->filter(fn ($pp) => $pp->calculo['estado'] === 'proximo')->count();
    $dentroPrazoResumo = $resultados->filter(fn ($pp) => $pp->calculo['estado'] === 'dentro_prazo')->count();
    $semPrazoResumo = $resultados->filter(fn ($pp) => $pp->calculo['estado'] === 'sem_prazo')->count();
@endphp

<table class="resumo-caixa">
    <tr>
        <td>
            <div class="resumo-numero">{{ $totalResumo }}</div>
            <div class="resumo-rotulo">Total</div>
        </td>
        <td>
            <div class="resumo-numero">{{ $dentroPrazoResumo }}</div>
            <div class="resumo-rotulo">Dentro do Prazo</div>
        </td>
        <td>
            <div class="resumo-numero {{ $proximosResumo > 0 ? 'alerta' : '' }}">{{ $proximosResumo }}</div>
            <div class="resumo-rotulo">Próximo do Vencimento</div>
        </td>
        <td>
            <div class="resumo-numero {{ $vencidosResumo > 0 ? 'alerta' : '' }}">{{ $vencidosResumo }}</div>
            <div class="resumo-rotulo">Vencidos</div>
        </td>
        <td>
            <div class="resumo-numero">{{ $semPrazoResumo }}</div>
            <div class="resumo-rotulo">Sem Prazo Definido</div>
        </td>
        <td><div class="resumo-numero">{{ $encerradosResumo }}</div><div class="resumo-rotulo">Encerrados</div></td>
    </tr>
</table>

@if ($encerradosResumo > 0)
<h3 style="font-size:11px; margin-top:18px;">Encerramentos registados</h3>
<table class="tabela-dados">
    <thead><tr><th>Processo</th><th>Término</th><th>Motivo</th><th>Referência da decisão</th></tr></thead>
    <tbody>
    @foreach ($resultados->filter(fn ($pp) => $pp->encerrada) as $pp)
    <tr><td>{{ $pp->processo->numero_processo }}</td><td>{{ $pp->data_fim->format('d/m/Y') }}</td><td>{{ $pp->motivo_encerramento_label }}</td><td>{{ $pp->referencia_encerramento }}</td></tr>
    @endforeach
    </tbody>
</table>
@endif

@include('relatorios.pdf._rodape')
</body>
</html>
