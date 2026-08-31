import glob

matches = glob.glob("database/migrations/*_add_deleted_at_to_principal_tables.php")
if not matches:
    raise SystemExit("ERRO: migration add_deleted_at_to_principal_tables não encontrada")
path = matches[0]

with open(path) as f:
    existing = f.read()

if "softDeletes" in existing:
    print(f"SKIP (já preenchida): {path}")
else:
    content = '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    protected array $tables = [
        'reclusos',
        'processos_judiciais',
        'celas',
        'blocos',
        'visitantes',
        'users',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropSoftDeletes();
            });
        }
    }
};
'''
    with open(path, "w") as f:
        f.write(content)
    print(f"OK: {path}")
