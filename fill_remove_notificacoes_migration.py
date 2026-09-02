import glob
path = glob.glob("database/migrations/*_remove_notificacoes_ativas_from_configuracoes_table.php")[0]
content = '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->dropColumn('notificacoes_ativas');
        });
    }

    public function down(): void
    {
        Schema::table('configuracoes', function (Blueprint $table) {
            $table->boolean('notificacoes_ativas')->default(true);
        });
    }
};
'''
with open(path, "w") as f:
    f.write(content)
print(f"OK: {path}")
