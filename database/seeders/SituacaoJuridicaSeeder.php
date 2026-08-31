<?php

namespace Database\Seeders;

use App\Models\SituacaoJuridica;
use Illuminate\Database\Seeder;

class SituacaoJuridicaSeeder extends Seeder
{
    public function run(): void
    {
        $situacoes = [
            ['nome' => 'Preventivo', 'descricao' => 'Recluso em prisao preventiva, aguardando julgamento'],
            ['nome' => 'Condenado', 'descricao' => 'Recluso com sentenca condenatoria a cumprir pena'],
            ['nome' => 'Libertado', 'descricao' => 'Recluso libertado, ja nao internado na unidade'],
        ];

        foreach ($situacoes as $situacao) {
            SituacaoJuridica::firstOrCreate(['nome' => $situacao['nome']], $situacao);
        }
    }
}
