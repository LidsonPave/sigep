<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blocos', function (Blueprint $table) {
            // Nullable de proposito: os blocos existentes (criados antes desta
            // alteracao) ficam sem sexo definido ate serem classificados
            // manualmente - nenhum dado e apagado ou inventado.
            $table->enum('sexo', ['Masculino', 'Feminino'])->nullable()->after('nome');
        });
    }

    public function down(): void
    {
        Schema::table('blocos', function (Blueprint $table) {
            $table->dropColumn('sexo');
        });
    }
};
