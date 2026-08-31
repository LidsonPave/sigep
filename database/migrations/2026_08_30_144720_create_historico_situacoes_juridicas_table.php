<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
