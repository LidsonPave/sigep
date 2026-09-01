path = "resources/views/reclusos/create.blade.php"
with open(path) as f:
    content = f.read()

old = '''@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
    <form method="POST" action="{{ route('reclusos.store') }}" enctype="multipart/form-data">
        @include('reclusos.partials.form')
    </form>
</div>
@endsection'''

new = '''@section('content')
@if ($semCapacidadeCompativel)
    <div class="rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800 flex items-start gap-2 mb-4">
        <i data-lucide="alert-triangle" class="h-4 w-4 mt-0.5 shrink-0"></i>
        <span>Não existe atualmente nenhuma cela disponível em blocos classificados (Preventivo/Condenado). Cadastre blocos e celas antes de registar um novo recluso.</span>
    </div>
@else
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
    <form method="POST" action="{{ route('reclusos.store') }}" enctype="multipart/form-data">
        @include('reclusos.partials.form')
    </form>
</div>
@endif
@endsection'''

if old in content:
    content = content.replace(old, new)
    with open(path, "w") as f:
        f.write(content)
    print("Aviso adicionado.")
else:
    print("ATENCAO: padrao nao encontrado.")
