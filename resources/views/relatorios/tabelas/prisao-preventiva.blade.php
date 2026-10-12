<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Recluso</th>
            <th class="py-2 pr-3">Nº Processo</th>
            <th class="py-2 pr-3">Fase</th>
            <th class="py-2 pr-3">Início</th>
            <th class="py-2 pr-3">Estado</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $pp)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $pp->processo->recluso?->nome_completo ?? 'Recluso removido' }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $pp->processo->numero_processo }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $pp->calculo['fase'] }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $pp->data_inicio->format('d/m/Y') }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $pp->calculo['estadoLabel'] }}
                @if ($pp->encerrada)<p class="text-xs text-gray-400 mt-1">Término: {{ $pp->data_fim->format('d/m/Y') }}</p>@endif
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
