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
            <th>Nome</th>
            <th>BI</th>
            <th>Situação</th>
            <th>Cela</th>
            <th>Data Entrada</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $r)
        @php
            $classeBadge = match ($r->situacaoJuridica?->nome) {
                'Preventivo' => 'badge-amber',
                'Condenado' => 'badge-red',
                'Libertado' => 'badge-gray',
                default => 'badge-gray',
            };
        @endphp
        <tr>
            <td>{{ $r->nome_completo }}</td>
            <td>{{ $r->bi }}</td>
            <td><span class="badge {{ $classeBadge }}">{{ $r->situacaoJuridica?->nome }}</span></td>
            <td>{{ $r->cela ? $r->cela->bloco->nome . '-' . $r->cela->numero : '—' }}</td>
            <td>{{ $r->data_entrada->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center; color:#9ca3af;">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>

@include('relatorios.pdf._rodape')
</body>
</html>
