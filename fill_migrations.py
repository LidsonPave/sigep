import glob

def find(suffix):
    matches = glob.glob(f"database/migrations/*{suffix}")
    if not matches:
        raise SystemExit(f"ERRO: nenhuma migration encontrada para sufixo: {suffix}")
    if len(matches) > 1:
        raise SystemExit(f"ERRO: mais que uma migration encontrada para sufixo: {suffix} -> {matches}")
    return matches[0]

files = {
    "_create_roles_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50);
            $table->string('descricao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
''',

    "_add_role_and_status_to_users_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->after('id')->constrained('roles')->restrictOnDelete();
            $table->string('status', 20)->default('ativo')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'status']);
        });
    }
};
''',

    "_create_situacoes_juridicas_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('situacoes_juridicas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50);
            $table->string('descricao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacoes_juridicas');
    }
};
''',

    "_create_crimes_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crimes', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('descricao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crimes');
    }
};
''',

    "_create_blocos_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blocos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 80);
            $table->string('descricao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocos');
    }
};
''',

    "_create_celas_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('celas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bloco_id')->constrained('blocos')->restrictOnDelete();
            $table->string('numero', 30);
            $table->integer('capacidade_maxima');
            $table->string('status', 30);
            $table->string('descricao', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('celas');
    }
};
''',

    "_create_reclusos_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclusos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 150);
            $table->string('nome_pai', 150)->nullable();
            $table->string('nome_mae', 150)->nullable();
            $table->string('bi', 50)->unique();
            $table->date('data_nascimento');
            $table->string('sexo', 20);
            $table->string('nacionalidade', 80);
            $table->string('contacto', 30)->nullable();
            $table->string('fotografia', 255)->nullable();
            $table->foreignId('situacao_juridica_id')->constrained('situacoes_juridicas')->restrictOnDelete();
            $table->foreignId('cela_id')->nullable()->constrained('celas')->restrictOnDelete();
            $table->date('data_entrada');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclusos');
    }
};
''',

    "_create_processos_judiciais_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos_judiciais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recluso_id')->constrained('reclusos')->restrictOnDelete();
            $table->foreignId('crime_id')->constrained('crimes')->restrictOnDelete();
            $table->string('numero_processo', 100)->unique();
            $table->string('tribunal', 150);
            $table->date('data_abertura');
            $table->foreignId('situacao_juridica_id')->constrained('situacoes_juridicas')->restrictOnDelete();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_judiciais');
    }
};
''',

    "_create_historico_situacoes_juridicas_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historico_situacoes_juridicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recluso_id')->constrained('reclusos')->restrictOnDelete();
            $table->foreignId('processo_id')->constrained('processos_judiciais')->restrictOnDelete();
            $table->foreignId('situacao_anterior_id')->nullable()->constrained('situacoes_juridicas')->restrictOnDelete();
            $table->foreignId('situacao_nova_id')->constrained('situacoes_juridicas')->restrictOnDelete();
            $table->dateTime('data_alteracao');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historico_situacoes_juridicas');
    }
};
''',

    "_create_visitantes_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitantes', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 150);
            $table->string('documento', 50);
            $table->string('contacto', 30)->nullable();
            $table->string('parentesco', 80)->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitantes');
    }
};
''',

    "_create_visitas_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recluso_id')->constrained('reclusos')->restrictOnDelete();
            $table->foreignId('visitante_id')->constrained('visitantes')->restrictOnDelete();
            $table->date('data_visita');
            $table->time('hora_entrada');
            $table->time('hora_saida')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
''',

    "_create_movimentacoes_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recluso_id')->constrained('reclusos')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('tipo', 50);
            $table->string('descricao', 255);
            $table->string('origem', 150)->nullable();
            $table->string('destino', 150)->nullable();
            $table->dateTime('data_movimentacao');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimentacoes');
    }
};
''',

    "_create_logs_table.php": '''<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('acao', 100);
            $table->string('tabela_afetada', 100)->nullable();
            $table->unsignedBigInteger('registro_id')->nullable();
            $table->text('descricao')->nullable();
            $table->dateTime('data_hora');
            $table->string('endereco_ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
''',
}

for suffix, content in files.items():
    path = find(suffix)
    with open(path, "w") as f:
        f.write(content)
    print(f"OK: {path}")

print("Todas as migrations foram preenchidas.")
