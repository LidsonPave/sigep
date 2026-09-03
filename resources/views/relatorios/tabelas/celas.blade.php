<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Bloco</th>
            <th class="py-2 pr-3">Cela</th>
            <th class="py-2 pr-3">Capacidade</th>
            <th class="py-2 pr-3">Ocupação</th>
            <th class="py-2 pr-3">Vagas</th>
            <th class="py-2 pr-3">%</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $c)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 text-gray-600">{{ $c->bloco->nome }} ({{ $c->bloco->tipo_ocupacao }})</td>
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $c->numero }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $c->capacidade_maxima }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $c->reclusos_count }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ max($c->capacidade_maxima - $c->reclusos_count, 0) }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $c->capacidade_maxima > 0 ? round(($c->reclusos_count / $c->capacidade_maxima) * 100) : 0 }}%</td>
        </tr>
        @empty
        <tr><td colspan="6" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
