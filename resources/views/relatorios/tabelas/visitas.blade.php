<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Data</th>
            <th class="py-2 pr-3">Recluso</th>
            <th class="py-2 pr-3">Visitante</th>
            <th class="py-2 pr-3">Entrada</th>
            <th class="py-2 pr-3">Saída</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $v)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 text-gray-600">{{ $v->data_visita->format('d/m/Y') }}</td>
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $v->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $v->visitante->nome_completo }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ substr($v->hora_entrada, 0, 5) }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $v->hora_saida ? substr($v->hora_saida, 0, 5) : '—' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
