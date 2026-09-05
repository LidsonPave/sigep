<?php

/**
 * SIGEP — Dados de demonstracao para a defesa do TCC.
 *
 * Localizacao: database/demo/demo_data_seed.php (versionado no Git).
 * Script idempotente (firstOrCreate por BI/numero_processo/processo_id) — seguro
 * para correr mais do que uma vez, nunca duplica.
 *
 * IMPORTANTE: NAO esta ligado ao DatabaseSeeder principal (nao corre com
 * `php artisan db:seed`). E um script independente, para correr manualmente
 * quando for preciso (ex.: reajustar datas perto da defesa do TCC):
 *
 *   php artisan tinker --execute="require base_path('database/demo/demo_data_seed.php');"
 *
 * Registo dos BIs usados aqui (para referencia futura, NAO aparece nos dados em si):
 * 110695847123T, 090583261847L, 051192734685M, 180290564738P, 240695183627F,
 * 090991472583J, 220487659134N, 011283746529K, 140889235671R, 251094687312H
 *
 * Datas actuais calibradas para 05/09/2026 (ver tabela de estados na conversa
 * com o assistente). Se reajustares as datas, corre outra vez o script de
 * verificacao para confirmar os novos estados antes da apresentacao.
 */

use \App\Models\Recluso;
use \App\Models\ProcessoJudicial;
use \App\Models\PrisaoPreventiva;
use \App\Models\HistoricoSituacaoJuridica;
use \App\Models\Movimentacao;
use \App\Models\User;

echo "=== SIGEP: Dados de Demonstracao ===" . PHP_EOL;

$adminId = User::where('email', 'admin@sigep.local')->value('id');
$tribunal = 'Tribunal Judicial de Inhambane';

$casos = [
    [
        'bi' => '110695847123T', 'nome' => 'Armando Júlio Cossa',
        'nascimento' => '1985-05-14', 'sexo' => 'Masculino',
        'situacao' => 1, 'cela_id' => 1, 'data_entrada' => '2026-03-01',
        'crime_id' => 1, 'numero_processo' => '1011/2026',
        'pp' => ['data_inicio' => '2026-03-01', 'categoria_especial' => 'nenhuma'],
    ],
    [
        'bi' => '090583261847L', 'nome' => 'Fernando Alberto Nhaca',
        'nascimento' => '1978-09-22', 'sexo' => 'Masculino',
        'situacao' => 1, 'cela_id' => 2, 'data_entrada' => '2026-01-15',
        'crime_id' => 3, 'numero_processo' => '1012/2026',
        'pp' => ['data_inicio' => '2026-01-15', 'categoria_especial' => 'terrorismo_violenta_organizada'],
    ],
    [
        'bi' => '051192734685M', 'nome' => 'Ivone Amélia Muianga',
        'nascimento' => '1994-02-10', 'sexo' => 'Feminino',
        'situacao' => 1, 'cela_id' => 3, 'data_entrada' => '2026-05-15',
        'crime_id' => 8, 'numero_processo' => '1013/2026',
        'pp' => ['data_inicio' => '2026-05-15', 'categoria_especial' => 'nenhuma'],
    ],
    [
        'bi' => '180290564738P', 'nome' => 'Domingos Paulo Sitoe',
        'nascimento' => '1990-11-03', 'sexo' => 'Masculino',
        'situacao' => 1, 'cela_id' => 1, 'data_entrada' => '2026-01-10',
        'crime_id' => 6, 'numero_processo' => '1014/2026',
        'pp' => [
            'data_inicio' => '2026-01-10',
            'data_deducao_acusacao' => '2026-03-10',
            'data_notificacao_acusacao' => '2026-05-12',
            'categoria_especial' => 'nenhuma',
        ],
    ],
    [
        'bi' => '240695183627F', 'nome' => 'Cremilda Isabel Tembe',
        'nascimento' => '1998-07-19', 'sexo' => 'Feminino',
        'situacao' => 1, 'cela_id' => 2, 'data_entrada' => '2026-08-20',
        'crime_id' => 9, 'numero_processo' => '1015/2026',
        'pp' => ['data_inicio' => '2026-08-20', 'categoria_especial' => 'nenhuma'],
    ],
    [
        'bi' => '090991472583J', 'nome' => 'Jaime Carlos Macuácua',
        'nascimento' => '1988-04-27', 'sexo' => 'Masculino',
        'situacao' => 1, 'cela_id' => 3, 'data_entrada' => '2026-06-01',
        'crime_id' => 10, 'numero_processo' => '1016/2026',
        'pp' => [
            'data_inicio' => '2026-06-01',
            'data_deducao_acusacao' => '2026-07-01',
            'data_notificacao_acusacao' => '2026-08-01',
            'categoria_especial' => 'nenhuma',
        ],
    ],
    [
        'bi' => '220487659134N', 'nome' => 'Inácio Fernando Bila',
        'nascimento' => '1982-12-08', 'sexo' => 'Masculino',
        'situacao' => 1, 'cela_id' => 1, 'data_entrada' => '2026-04-01',
        'crime_id' => 11, 'numero_processo' => '1017/2026',
        'pp' => [
            'data_inicio' => '2026-04-01',
            'data_deducao_acusacao' => '2026-05-01',
            'data_notificacao_acusacao' => '2026-06-01',
            'data_despacho_pronuncia' => '2026-07-01',
            'categoria_especial' => 'nenhuma',
        ],
    ],
    [
        'bi' => '011283746529K', 'nome' => 'Alberto João Matsinhe',
        'nascimento' => '1975-03-30', 'sexo' => 'Masculino',
        'situacao' => 2, 'cela_id' => 5, 'data_entrada' => '2026-01-05',
        'crime_id' => 2, 'numero_processo' => '1018/2026',
        'pp' => [
            'data_inicio' => '2026-01-05',
            'data_deducao_acusacao' => '2026-02-05',
            'data_notificacao_acusacao' => '2026-04-05',
            'data_despacho_pronuncia' => '2026-06-05',
            'data_sentenca_1a_instancia' => '2026-08-05',
            'pena_fixada_meses' => 24,
            'em_recurso' => true,
            'categoria_especial' => 'nenhuma',
        ],
    ],
];

$idsProcessosCriados = [];

foreach ($casos as $c) {
    $recluso = Recluso::firstOrCreate(
        ['bi' => $c['bi']],
        [
            'nome_completo' => $c['nome'],
            'data_nascimento' => $c['nascimento'],
            'sexo' => $c['sexo'],
            'nacionalidade' => 'Moçambicana',
            'situacao_juridica_id' => $c['situacao'],
            'cela_id' => $c['cela_id'],
            'data_entrada' => $c['data_entrada'],
        ]
    );

    $processo = ProcessoJudicial::firstOrCreate(
        ['numero_processo' => $c['numero_processo']],
        [
            'recluso_id' => $recluso->id,
            'crime_id' => $c['crime_id'],
            'tribunal' => $tribunal,
            'data_abertura' => $c['data_entrada'],
            'situacao_juridica_id' => $c['situacao'],
        ]
    );

    $dadosPP = $c['pp'];
    $dadosPP['processo_id'] = $processo->id;
    PrisaoPreventiva::firstOrCreate(['processo_id' => $processo->id], $dadosPP);

    $idsProcessosCriados[] = $processo->id;
    echo "OK: {$c['nome']} (recluso #{$recluso->id}, processo {$processo->numero_processo})" . PHP_EOL;
}

// Caso 9: Condenado sem acompanhamento de Prisao Preventiva.
$recluso9 = Recluso::firstOrCreate(
    ['bi' => '140889235671R'],
    [
        'nome_completo' => 'Filomena Graça Manjate',
        'data_nascimento' => '1991-06-16', 'sexo' => 'Feminino',
        'nacionalidade' => 'Moçambicana',
        'situacao_juridica_id' => 2, 'cela_id' => 6,
        'data_entrada' => '2026-02-01',
    ]
);
$processo9 = ProcessoJudicial::firstOrCreate(
    ['numero_processo' => '1019/2026'],
    [
        'recluso_id' => $recluso9->id, 'crime_id' => 13,
        'tribunal' => $tribunal, 'data_abertura' => '2026-02-01',
        'situacao_juridica_id' => 2,
    ]
);
echo "OK: Filomena Graça Manjate (recluso #{$recluso9->id}, sem Prisao Preventiva)" . PHP_EOL;

// Caso 10: Libertado, com historico de situacao juridica preservado.
$recluso10 = Recluso::firstOrCreate(
    ['bi' => '251094687312H'],
    [
        'nome_completo' => 'Paulo Domingos Wate',
        'data_nascimento' => '1996-10-05', 'sexo' => 'Masculino',
        'nacionalidade' => 'Moçambicana',
        'situacao_juridica_id' => 3, 'cela_id' => null,
        'data_entrada' => '2026-01-20',
    ]
);
$processo10 = ProcessoJudicial::firstOrCreate(
    ['numero_processo' => '1020/2026'],
    [
        'recluso_id' => $recluso10->id, 'crime_id' => 14,
        'tribunal' => $tribunal, 'data_abertura' => '2026-01-20',
        'situacao_juridica_id' => 3,
    ]
);

if ($recluso10->wasRecentlyCreated) {
    HistoricoSituacaoJuridica::create([
        'recluso_id' => $recluso10->id, 'processo_id' => $processo10->id,
        'situacao_anterior_id' => 1, 'situacao_nova_id' => 3,
        'data_alteracao' => '2026-08-01 10:00:00',
        'observacoes' => 'Libertação por decisão judicial (dados de demonstração).',
    ]);
    Movimentacao::create([
        'recluso_id' => $recluso10->id, 'user_id' => $adminId,
        'tipo' => 'Libertação',
        'descricao' => 'Libertação por decisão judicial (dados de demonstração).',
        'origem' => null, 'destino' => null,
        'data_movimentacao' => '2026-08-01 10:00:00',
    ]);
    echo "OK: Paulo Domingos Wate (recluso #{$recluso10->id}, historico + movimentacao criados)" . PHP_EOL;
} else {
    echo "OK: Paulo Domingos Wate ja existia, nada novo criado." . PHP_EOL;
}

echo "=== Concluido ===" . PHP_EOL;

// Guardar os IDs dos processos criados para o relatorio de verificacao a seguir.
file_put_contents(storage_path('app/demo_processos_ids.json'), json_encode($idsProcessosCriados));
