<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclusos');
    }
};
