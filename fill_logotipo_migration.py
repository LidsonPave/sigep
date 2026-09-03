import glob
path = glob.glob("database/migrations/*_add_logotipo_to_configuracoes_table.php")[0]
content = '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->string('logotipo', 255)->nullable()->after('sigla');
        });
    }

    public function down(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->dropColumn('logotipo');
        });
    }
};
'''
with open(path, "w") as f:
    f.write(content)
print(f"OK: {path}")
