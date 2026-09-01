<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('processos_judiciais', function (Blueprint $table) {
            $table->string('crime_outro', 255)->nullable()->after('crime_id');
        });

        // crime_id passa a opcional: um processo tem crime_id (catalogo) OU crime_outro (texto livre).
        DB::statement('ALTER TABLE processos_judiciais MODIFY crime_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE processos_judiciais MODIFY crime_id BIGINT UNSIGNED NOT NULL');

        Schema::table('processos_judiciais', function (Blueprint $table) {
            $table->dropColumn('crime_outro');
        });
    }
};
