import glob

targets = {
    "_create_reclusos_table.php": "reclusos",
    "_create_processos_judiciais_table.php": "processos_judiciais",
    "_create_celas_table.php": "celas",
    "_create_blocos_table.php": "blocos",
    "_create_visitantes_table.php": "visitantes",
}

for suffix, table in targets.items():
    matches = glob.glob(f"database/migrations/*{suffix}")
    if not matches:
        raise SystemExit(f"ERRO: migration não encontrada para {table}")
    path = matches[0]
    with open(path) as f:
        content = f.read()

    if "softDeletes" in content:
        print(f"SKIP (já tinha softDeletes): {path}")
        continue

    old = "$table->timestamps();"
    new = "$table->timestamps();\n            $table->softDeletes();"
    if old not in content:
        raise SystemExit(f"ERRO: padrão 'timestamps()' não encontrado em {path}")

    content = content.replace(old, new, 1)
    with open(path, "w") as f:
        f.write(content)
    print(f"OK: {path}")
