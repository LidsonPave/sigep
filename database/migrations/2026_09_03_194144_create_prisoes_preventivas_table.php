<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prisoes_preventivas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->unique()->constrained('processos_judiciais')->cascadeOnDelete();

            // Fase 1
            $table->date('data_inicio');
            $table->date('data_deducao_acusacao')->nullable();

            // Fase 2
            $table->date('data_notificacao_acusacao')->nullable();
            $table->boolean('ha_audiencia_preliminar')->default(true);
            $table->date('data_despacho_pronuncia')->nullable();

            // Categoria especial (nº 2) e excepcional complexidade (nº 3)
            $table->enum('categoria_especial', ['nenhuma', 'terrorismo_violenta_organizada', 'pena_superior_8_anos'])->default('nenhuma');
            $table->boolean('excepcional_complexidade')->default(false);
            $table->date('data_declaracao_complexidade')->nullable();

            // Condenacao / Recurso
            $table->date('data_sentenca_1a_instancia')->nullable();
            $table->unsignedSmallInteger('pena_fixada_meses')->nullable();
            $table->boolean('em_recurso')->default(false);

            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prisoes_preventivas');
    }
};
