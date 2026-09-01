<?php

namespace Database\Seeders;

use App\Models\Bloco;
use Illuminate\Database\Seeder;

class BlocoCelaSeeder extends Seeder
{
    public function run(): void
    {
        $blocoA = Bloco::firstOrCreate(
            ['nome' => 'A'],
            ['tipo_ocupacao' => 'Preventivo', 'descricao' => 'Bloco destinado a presos preventivos']
        );

        $blocoB = Bloco::firstOrCreate(
            ['nome' => 'B'],
            ['tipo_ocupacao' => 'Condenado', 'descricao' => 'Bloco destinado a presos condenados']
        );

        foreach ([$blocoA, $blocoB] as $bloco) {
            for ($i = 1; $i <= 3; $i++) {
                $numero = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                $bloco->celas()->firstOrCreate(
                    ['numero' => $numero],
                    ['capacidade_maxima' => 20, 'status' => 'Disponível']
                );
            }
        }
    }
}
