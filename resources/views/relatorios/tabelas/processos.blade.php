<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Nº Processo</th>
            <th class="py-2 pr-3">Recluso</th>
            <th class="py-2 pr-3">Crime/Acusação</th>
            <th class="py-2 pr-3">Tribunal</th>
            <th class="py-2 pr-3">Situação</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $p)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $p->numero_processo }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $p->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $p->crime_descricao }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $p->tribunal }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $p->situacaoJuridica?->nome }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
