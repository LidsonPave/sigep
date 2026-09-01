<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preferencias_utilizador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->enum('tema', ['claro', 'escuro', 'automatico'])->default('automatico');
            $table->enum('tamanho_fonte', ['pequeno', 'normal', 'grande'])->default('normal');
            $table->boolean('alertas_visuais')->default(true);
            $table->boolean('som_alertas_criticos')->default(true);
            $table->unsignedTinyInteger('bloqueio_automatico_minutos')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preferencias_utilizador');
    }
};
