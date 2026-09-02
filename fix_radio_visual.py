path = "resources/views/configuracoes/index.blade.php"
with open(path) as f:
    content = f.read()

old_tema = '''                    @foreach (['claro' => 'Claro', 'escuro' => 'Escuro', 'automatico' => 'Automático'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors {{ old('tema', $preferencia->tema) === $valor ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            <input type="radio" name="tema" value="{{ $valor }}" class="sr-only" {{ old('tema', $preferencia->tema) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach'''

new_tema = '''                    @foreach (['claro' => 'Claro', 'escuro' => 'Escuro', 'automatico' => 'Automático'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                            <input type="radio" name="tema" value="{{ $valor }}" class="sr-only" {{ old('tema', $preferencia->tema) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach'''

if old_tema in content:
    content = content.replace(old_tema, new_tema)
    print("OK: tema")
else:
    print("ATENCAO: bloco tema nao encontrado")

old_fonte = '''                    @foreach (['pequeno' => 'Pequeno', 'normal' => 'Normal', 'grande' => 'Grande'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors {{ old('tamanho_fonte', $preferencia->tamanho_fonte) === $valor ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                            <input type="radio" name="tamanho_fonte" value="{{ $valor }}" class="sr-only" {{ old('tamanho_fonte', $preferencia->tamanho_fonte) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach'''

new_fonte = '''                    @foreach (['pequeno' => 'Pequeno', 'normal' => 'Normal', 'grande' => 'Grande'] as $valor => $rotulo)
                        <label class="flex items-center justify-center gap-1.5 border border-gray-200 text-gray-600 rounded-lg px-3 py-2 text-sm cursor-pointer transition-colors hover:bg-gray-50 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                            <input type="radio" name="tamanho_fonte" value="{{ $valor }}" class="sr-only" {{ old('tamanho_fonte', $preferencia->tamanho_fonte) === $valor ? 'checked' : '' }}>
                            {{ $rotulo }}
                        </label>
                    @endforeach'''

if old_fonte in content:
    content = content.replace(old_fonte, new_fonte)
    print("OK: tamanho_fonte")
else:
    print("ATENCAO: bloco tamanho_fonte nao encontrado")

with open(path, "w") as f:
    f.write(content)
