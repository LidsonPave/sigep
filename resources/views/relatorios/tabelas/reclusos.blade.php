<table class="w-full text-sm">
    <thead>
        <tr class="text-left text-xs text-gray-500 uppercase border-b border-gray-200">
            <th class="py-2 pr-3">Nome</th>
            <th class="py-2 pr-3">BI</th>
            <th class="py-2 pr-3">Situação</th>
            <th class="py-2 pr-3">Cela</th>
            <th class="py-2 pr-3">Data de Entrada</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($resultados as $r)
        <tr class="border-b border-gray-50">
            <td class="py-2 pr-3 font-medium text-gray-800">{{ $r->nome_completo }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $r->bi }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $r->situacaoJuridica?->nome }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $r->cela ? $r->cela->bloco->nome . '-' . $r->cela->numero : '—' }}</td>
            <td class="py-2 pr-3 text-gray-600">{{ $r->data_entrada->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" class="py-6 text-center text-gray-400">Nenhum registo encontrado.</td></tr>
        @endforelse
    </tbody>
</table>
