<?php

namespace Database\Seeders;

use App\Models\Crime;
use Illuminate\Database\Seeder;

class CrimeSeeder extends Seeder
{
    public function run(): void
    {
        $crimes = [
            'Furto', 'Roubo', 'Homicídio', 'Ofensas Corporais', 'Violência Doméstica',
            'Tráfico de Drogas', 'Posse Ilegal de Arma', 'Burla', 'Corrupção',
            'Falsificação de Documentos', 'Violação', 'Rapto', 'Extorsão', 'Difamação',
        ];

        foreach ($crimes as $nome) {
            Crime::firstOrCreate(['nome' => $nome]);
        }
    }
}
