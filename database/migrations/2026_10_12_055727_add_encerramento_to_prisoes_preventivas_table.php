<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prisoes_preventivas', function (Blueprint $table) {
            $table->date('data_fim')->nullable()->index();
            $table->string('motivo_encerramento', 60)->nullable();
            $table->string('referencia_encerramento')->nullable();
            $table->text('observacoes_encerramento')->nullable();
            $table->foreignId('encerrado_por')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('prisoes_preventivas', function (Blueprint $table) {
            $table->dropForeign(['encerrado_por']);
            $table->dropIndex(['data_fim']);
            $table->dropColumn(['data_fim', 'motivo_encerramento', 'referencia_encerramento', 'observacoes_encerramento', 'encerrado_por']);
        });
    }
};
