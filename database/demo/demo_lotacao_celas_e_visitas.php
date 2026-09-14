<?php

/**
 * SIGEP — Dados de demonstracao adicionais: lotacao de celas + volume de visitas.
 *
 * Localizacao: database/demo/demo_lotacao_celas_e_visitas.php (versionado no Git).
 * Script SEPARADO do demo_data_seed.php original (que cobre os 10 casos de Prisao
 * Preventiva) - proposito diferente, para nao arriscar mexer no que ja esta validado.
 *
 * Objetivo: testar visualmente a barra de ocupacao das celas e o comportamento
 * do sistema quando uma cela fica completamente cheia.
 *
 *   Cela A-01 (Preventivo, capacidade 20): 6 -> 20 (CHEIA)
 *   Cela B-02 (Condenado, capacidade 20): 1 -> 19 (QUASE CHEIA, sobra 1 vaga)
 *
 * Tambem adiciona ~15 visitas extra espalhadas pelos ultimos 30 dias, para dar
 * mais volume a tela de Visitas.
 *
 * Idempotente (firstOrCreate por BI) - seguro para correr mais do que uma vez.
 *
 *   php artisan tinker --execute="require base_path('database/demo/demo_lotacao_celas_e_visitas.php');"
 */

use \App\Models\Recluso;
use \App\Models\ProcessoJudicial;
use \App\Models\Visitante;
use \App\Models\Visita;

echo "=== SIGEP: Lotacao de Celas + Visitas ===" . PHP_EOL;

$tribunal = 'Tribunal Judicial de Inhambane';

$primeirosM = ['Carlos','Manuel','António','José','Francisco','Miguel','Rui','Pedro','Sérgio','Vasco','Hélio','Gil','Nelson','Edson','Bruno','Custódio','Elias','Firmino'];
$primeirosF = ['Maria','Ana','Joana','Beatriz','Rosa','Amélia','Cármen','Dulce','Esperança','Felismina','Graça','Irene','Judite','Lurdes','Madalena','Noémia','Otília','Palmira'];
$meios = ['Alberto','Armando','Bento','César','Domingos','Eugénio','Fernando','Guilherme','Henrique','Inácio','João','Lourenço','Marcelino','Nunes','Osvaldo','Paulo','Quintino','Raúl'];
$apelidos = ['Chissano','Dique','Guambe','Langa','Macamo','Ngoenha','Simango','Uamba','Vilanculos','Zunguze','Mondlane','Chivite','Nhampossa','Massinga','Tivane','Machava','Sithole','Bento','Muando'];
// Nota: este grupo tem 19 nomes (um a mais que os outros dois, de proposito) para
// evitar que a combinacao de nomes se repita dentro do intervalo usado neste script
// (o ciclo so se repetiria de facto ao fim de 18*18*19 combinacoes, bem alem de 32).

$crimesVariados = [1, 2, 4, 5, 6, 7, 8, 9, 10, 13];

$numeroProcessoAtual = 1030;

function gerarNome(int $indice, array $primeiros, array $meios, array $apelidos): string
{
    return $primeiros[$indice % count($primeiros)] . ' ' . $meios[($indice + 3) % count($meios)] . ' ' . $apelidos[($indice + 7) % count($apelidos)];
}

$reclusosGerados = [];

// --- Cela A-01 (cela_id=1, Preventivo): 6 -> 20 (CHEIA). Faltam 14. ---
for ($i = 1; $i <= 14; $i++) {
    // A-01 e um bloco Masculino - todos os reclusos aqui tem de ser Masculino,
    // para bater certo com a regra de compatibilidade sexo+bloco do sistema.
    $sexo = 'Masculino';
    $nome = gerarNome($i, $primeirosM, $meios, $apelidos);
    $bi = '9' . str_pad((string) (100000000 + $i), 11, '0', STR_PAD_LEFT) . 'A';

    $recluso = Recluso::firstOrCreate(
        ['bi' => $bi],
        [
            'nome_completo' => $nome,
            'data_nascimento' => sprintf('19%02d-%02d-%02d', 70 + ($i % 25), 1 + ($i % 12), 1 + ($i % 28)),
            'sexo' => $sexo,
            'nacionalidade' => 'Moçambicana',
            'situacao_juridica_id' => 1, // Preventivo
            'cela_id' => 1, // A-01
            'data_entrada' => now()->subDays(5 + $i)->format('Y-m-d'),
        ]
    );

    $numeroProcesso = $numeroProcessoAtual++ . '/2026';
    ProcessoJudicial::firstOrCreate(
        ['numero_processo' => $numeroProcesso],
        [
            'recluso_id' => $recluso->id,
            'crime_id' => $crimesVariados[$i % count($crimesVariados)],
            'tribunal' => $tribunal,
            'data_abertura' => now()->subDays(5 + $i)->format('Y-m-d'),
            'situacao_juridica_id' => 1,
        ]
    );

    $reclusosGerados[] = $recluso;
    echo "OK (A-01): {$nome} (recluso #{$recluso->id})" . PHP_EOL;
}

// --- Cela B-02 (cela_id=5, Condenado): 1 -> 19 (QUASE CHEIA). Faltam 18. ---
for ($i = 15; $i <= 32; $i++) {
    // B-02 e um bloco Masculino - mesma razao do loop anterior.
    $sexo = 'Masculino';
    $nome = gerarNome($i, $primeirosM, $meios, $apelidos);
    $bi = '9' . str_pad((string) (100000000 + $i), 11, '0', STR_PAD_LEFT) . 'A';

    $recluso = Recluso::firstOrCreate(
        ['bi' => $bi],
        [
            'nome_completo' => $nome,
            'data_nascimento' => sprintf('19%02d-%02d-%02d', 70 + ($i % 25), 1 + ($i % 12), 1 + ($i % 28)),
            'sexo' => $sexo,
            'nacionalidade' => 'Moçambicana',
            'situacao_juridica_id' => 2, // Condenado
            'cela_id' => 5, // B-02
            'data_entrada' => now()->subDays(10 + $i)->format('Y-m-d'),
        ]
    );

    $numeroProcesso = $numeroProcessoAtual++ . '/2026';
    ProcessoJudicial::firstOrCreate(
        ['numero_processo' => $numeroProcesso],
        [
            'recluso_id' => $recluso->id,
            'crime_id' => $crimesVariados[$i % count($crimesVariados)],
            'tribunal' => $tribunal,
            'data_abertura' => now()->subDays(10 + $i)->format('Y-m-d'),
            'situacao_juridica_id' => 2,
        ]
    );

    $reclusosGerados[] = $recluso;
    echo "OK (B-02): {$nome} (recluso #{$recluso->id})" . PHP_EOL;
}

echo "=== Celas ajustadas: A-01 (6->20 cheia), B-02 (1->19 quase cheia) ===" . PHP_EOL;

// --- Visitas extra: mais volume para a tela de Visitas, ultimos ~30 dias. ---
$primeirosVisitanteM = ['Jorge','Fábio','Anselmo','Zeca','Ricardo','Adão','Faruk','Óscar'];
$primeirosVisitanteF = ['Filomena','Ester','Alzira','Belmira','Conceição','Deolinda','Emília','Glória'];
$apelidosVisitante = ['Muchanga','Sumbana','Bata','Chirindza','Novela','Massango','Cuna','Timana'];
$parentescos = ['Esposa', 'Marido', 'Irmão', 'Irmã', 'Mãe', 'Pai', 'Filho', 'Amigo'];

// Reaproveita alguns reclusos originais (10 primeiros casos) + os recem-criados.
$bisOriginais = ['110695847123T', '090583261847L', '051192734685M', '180290564738P', '240695183627F'];
$reclusosParaVisitas = Recluso::whereIn('bi', $bisOriginais)->get()->concat(collect($reclusosGerados)->take(10));

$visitasContagem = 0;
foreach ($reclusosParaVisitas as $indice => $reclusoAlvo) {
    $sexoVisitante = $indice % 2 === 0 ? 'Feminino' : 'Masculino';
    $nomeVisitante = ($sexoVisitante === 'Masculino' ? $primeirosVisitanteM : $primeirosVisitanteF)[$indice % 8]
        . ' ' . $apelidosVisitante[$indice % 8];
    $documentoVisitante = '5' . str_pad((string) (200000000 + $indice), 11, '0', STR_PAD_LEFT) . 'V';

    $visitante = Visitante::firstOrCreate(
        ['documento' => $documentoVisitante],
        [
            'nome_completo' => $nomeVisitante,
            'contacto' => '84' . str_pad((string) (1000000 + $indice), 7, '0', STR_PAD_LEFT),
            'parentesco' => $parentescos[$indice % count($parentescos)],
        ]
    );

    $diasAtras = 1 + ($indice * 2) % 28; // espalha pelos ultimos ~30 dias
    $dataVisita = now()->subDays($diasAtras)->format('Y-m-d');
    $horaEntrada = sprintf('%02d:%02d:00', 9 + ($indice % 6), ($indice % 4) * 15);
    $horaSaida = sprintf('%02d:%02d:00', 10 + ($indice % 6), ($indice % 4) * 15);

    $visita = Visita::firstOrCreate(
        [
            'recluso_id' => $reclusoAlvo->id,
            'visitante_id' => $visitante->id,
            'data_visita' => $dataVisita,
            'hora_entrada' => $horaEntrada,
        ],
        [
            'hora_saida' => $horaSaida,
            'observacoes' => null,
        ]
    );

    if ($visita->wasRecentlyCreated) {
        $visitasContagem++;
    }
}

echo "OK: {$visitasContagem} nova(s) visita(s) criada(s) (dados de demonstracao)." . PHP_EOL;
echo "=== Concluido ===" . PHP_EOL;
