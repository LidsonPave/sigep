<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Recluso</th>
            <th class="py-2 pr-3">Tipo</th>
            <th class="py-2 pr-3">Descrição</th>
            <th class="py-2 pr-3">Data/Hora</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $m)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $m->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $m->tipo }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $m->descricao }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ \Carbon\Carbon::parse($m->data_movimentacao)->format('d/m/Y H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
