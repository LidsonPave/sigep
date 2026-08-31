<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
