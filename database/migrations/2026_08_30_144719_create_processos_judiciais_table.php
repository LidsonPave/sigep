<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_judiciais');
    }
};
