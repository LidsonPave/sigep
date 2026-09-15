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
            <th>Nº Processo</th>
            <th>Recluso</th>
            <th>Crime/Acusação</th>
            <th>Tribunal</th>
            <th>Data Abertura</th>
            <th>Situação</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $p)
        @php
            $classeBadge = match ($p->situacaoJuridica?->nome) {
                'Preventivo' => 'badge-amber',
                'Condenado' => 'badge-red',
                'Libertado' => 'badge-gray',
                default => 'badge-gray',
            };
        @endphp
        <tr>
            <td>{{ $p->numero_processo }}</td>
            <td>{{ $p->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td>{{ $p->crime_descricao }}</td>
            <td>{{ $p->tribunal }}</td>
            <td>{{ $p->data_abertura->format('d/m/Y') }}</td>
            <td><span class="badge {{ $classeBadge }}">{{ $p->situacaoJuridica?->nome }}</span></td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
