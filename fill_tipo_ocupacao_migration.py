import glob
matches = glob.glob("database/migrations/*_add_tipo_ocupacao_to_blocos_table.php")
path = matches[0]

content = '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blocos', function (Blueprint $table) {
            $table->enum('tipo_ocupacao', ['Preventivo', 'Condenado'])->nullable()->after('nome');
        });
    }

    public function down(): void
    {
        Schema::table('blocos', function (Blueprint $table) {
            $table->dropColumn('tipo_ocupacao');
        });
    }
};
'''
with open(path, "w") as f:
    f.write(content)
print(f"OK: {path}")
