<?php

namespace Database\Seeders;

use App\Models\Bloco;
use App\Models\Cela;
use App\Models\Crime;
use App\Models\HistoricoSituacaoJuridica;
use App\Models\Movimentacao;
use App\Models\PrisaoPreventiva;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\User;
use App\Models\Visita;
use App\Models\Visitante;
use App\Services\CompatibilidadeAlocacaoService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class DemonstracaoSeeder extends Seeder
{
    private array $fotografiasCriadas = [];

    private array $totais = [];

    public function run(): void
    {
        $dados = json_decode(file_get_contents(database_path('demo/demonstracao.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->fotografiasCriadas = [];
        $this->totais = ['reclusos' => 0, 'fotografias' => 0, 'visitas' => 0, 'omitidos' => 0];
        $lock = fopen(storage_path('app/demonstracao.lock'), 'c');
        if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
            throw new RuntimeException('Já existe um preenchimento de demonstração em curso.');
        }
        try {
            $this->validarDados($dados['reclusos']);
            DB::transaction(function () use ($dados): void {
                $this->call([RoleSeeder::class, SituacaoJuridicaSeeder::class, CrimeSeeder::class]);
                if (! User::withTrashed()->where('email', 'admin@sigep.local')->exists()) {
                    $this->call(AdminUserSeeder::class);
                }
                $admin = User::where('status', 'ativo')->whereHas('role', fn ($q) => $q->where('nome', 'Administrador'))->first();
                if (! $admin) {
                    throw new RuntimeException('É necessário um administrador activo para os dados de demonstração.');
                }
                $reclusos = [];
                foreach ($dados['reclusos'] as $caso) {
                    $recluso = $this->preencherCaso($caso, $admin);
                    if ($recluso) {
                        $reclusos[$caso['bi']] = $recluso;
                    }
                }
                $this->preencherVisitas($dados['visitas_bis'], $reclusos);
            });
        } catch (Throwable $error) {
            foreach ($this->fotografiasCriadas as $caminho) {
                Storage::disk('public')->delete($caminho);
            }
            throw $error;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
        $this->command?->info('Demonstração preparada: '.$this->totais['reclusos'].' novo(s) recluso(s), '.$this->totais['fotografias'].' fotografia(s) associada(s) e '.$this->totais['visitas'].' nova(s) visita(s).');
        $this->command?->line('Registos e fotografias existentes conservados. Registos apagados ignorados: '.$this->totais['omitidos'].'.');
    }

    private function validarDados(array $casos): void
    {
        foreach ($casos as $caso) {
            $recluso = Recluso::withTrashed()->where('bi', $caso['bi'])->first();
            if ($recluso && ($recluso->nome_completo !== $caso['nome'] || $recluso->sexo !== $caso['sexo'])) {
                throw new RuntimeException('Um BI de demonstração pertence a um registo diferente (BI: '.$caso['bi'].'). Nenhum dado foi alterado.');
            }
            $processo = ProcessoJudicial::withTrashed()->where('numero_processo', $caso['numero_processo'])->first();
            if ($processo && (! $recluso || (int) $processo->recluso_id !== (int) $recluso->id)) {
                throw new RuntimeException('Um número de processo de demonstração já pertence a outro registo. Nenhum dado foi alterado.');
            }
            if ($caso['foto_demo']) {
                $pasta = $caso['sexo'] === 'Masculino' ? 'homem/' : 'mulher/';
                $origem = database_path('demo/fotografias/'.$caso['foto_demo']);
                // As fotografias de demonstracao nao fazem parte do repositorio publico: se o ficheiro
                // nao existir, o recluso e criado sem fotografia.
                if (is_file($origem) && (! str_starts_with($caso['foto_demo'], $pasta) || str_contains($caso['foto_demo'], '..') || ! is_readable($origem) || (getimagesize($origem)['mime'] ?? null) !== 'image/jpeg')) {
                    throw new RuntimeException('A fotografia de demonstração está em falta, é inválida ou não corresponde à pasta indicada para o sexo.');
                }
            }
        }
    }

    private function preencherCaso(array $caso, User $admin): ?Recluso
    {
        $recluso = Recluso::withTrashed()->where('bi', $caso['bi'])->lockForUpdate()->first();
        if ($recluso?->trashed()) {
            $this->totais['omitidos']++;

            return null;
        }
        if ($recluso && ($recluso->nome_completo !== $caso['nome'] || $recluso->sexo !== $caso['sexo'])) {
            throw new RuntimeException('O registo mudou durante o preenchimento. Nenhum dado foi alterado.');
        }
        $novaEntrada = $caso['data_entrada'] ?? now()->subDays($caso['dias_entrada'])->toDateString();
        if (! $recluso) {
            $cela = $this->escolherCela($caso['sexo'], $caso['situacao']);
            $recluso = Recluso::create([
                'bi' => $caso['bi'], 'nome_completo' => $caso['nome'], 'data_nascimento' => $caso['nascimento'],
                'sexo' => $caso['sexo'], 'nacionalidade' => 'Moçambicana',
                'situacao_juridica_id' => SituacaoJuridica::where('nome', $caso['situacao'])->value('id'),
                'cela_id' => $cela?->id, 'data_entrada' => $novaEntrada,
            ]);
            $this->totais['reclusos']++;
        }
        $processo = ProcessoJudicial::withTrashed()->firstOrCreate(
            ['numero_processo' => $caso['numero_processo']],
            ['recluso_id' => $recluso->id, 'crime_id' => Crime::where('nome', $caso['crime'])->value('id'),
                'tribunal' => 'Tribunal Judicial de Inhambane', 'data_abertura' => $recluso->data_entrada,
                'situacao_juridica_id' => $recluso->situacao_juridica_id]
        );
        if ((int) $processo->recluso_id !== (int) $recluso->id) {
            throw new RuntimeException('O processo pertence a outro recluso. Nenhum dado foi alterado.');
        }
        if (! $processo->trashed() && isset($caso['pp']) && ($processo->wasRecentlyCreated || $processo->situacaoJuridica->nome === 'Preventivo')) {
            PrisaoPreventiva::firstOrCreate(['processo_id' => $processo->id], $caso['pp']);
        }
        if ($recluso->wasRecentlyCreated) {
            $libertado = $caso['situacao'] === 'Libertado';
            if ($libertado) {
                HistoricoSituacaoJuridica::create([
                    'recluso_id' => $recluso->id, 'processo_id' => $processo->id,
                    'situacao_anterior_id' => SituacaoJuridica::where('nome', 'Preventivo')->value('id'),
                    'situacao_nova_id' => $recluso->situacao_juridica_id,
                    'data_alteracao' => '2026-08-01 10:00:00',
                    'observacoes' => 'Libertação por decisão judicial (dados de demonstração).',
                ]);
            }
            Movimentacao::create([
                'recluso_id' => $recluso->id, 'user_id' => $admin->id,
                'tipo' => $libertado ? 'Libertação' : 'Entrada',
                'descricao' => $libertado ? 'Libertação por decisão judicial (dados de demonstração).' : 'Admissão no estabelecimento penitenciário.',
                'data_movimentacao' => $libertado ? '2026-08-01 10:00:00' : $recluso->data_entrada,
                'destino' => $recluso->cela ? $recluso->cela->bloco->nome.'-'.$recluso->cela->numero : null,
            ]);
        }
        $this->associarFotografia($recluso, $caso);

        return $recluso;
    }

    private function escolherCela(string $sexo, string $situacao): ?Cela
    {
        if ($situacao === 'Libertado') {
            return null;
        }
        $alocacao = app(CompatibilidadeAlocacaoService::class);
        $celas = Cela::where('status', 'Disponível')->whereHas('bloco', fn ($q) => $q->where('sexo', $sexo)->where('tipo_ocupacao', $situacao))
            ->with('bloco')->orderBy('id')->lockForUpdate()->get();
        foreach ($celas as $cela) {
            if ($alocacao->podeAlocar($cela, $sexo, $situacao)['compativel']) {
                return $cela;
            }
        }
        $bloco = $alocacao->blocosCompativeis($sexo, $situacao)->orderBy('id')->first();
        if (! $bloco) {
            $letra = match ($sexo.' '.$situacao) {
                'Masculino Preventivo' => 'A',
                'Masculino Condenado' => 'B',
                'Feminino Preventivo' => 'C',
                default => 'D',
            };
            $nome = $letra;
            $sufixo = 2;
            while (Bloco::withTrashed()->where('nome', $nome)->exists()) {
                $nome = $letra.'-'.$sufixo++;
            }
            $bloco = Bloco::create(['nome' => $nome, 'sexo' => $sexo, 'tipo_ocupacao' => $situacao,
                'descricao' => 'Bloco destinado a reclusos '.($sexo === 'Masculino' ? 'masculinos' : 'femininos').'.']);
        }
        $indice = 1;
        $numero = str_pad((string) $indice, 2, '0', STR_PAD_LEFT);
        while ($bloco->celas()->withTrashed()->where('numero', $numero)->exists()) {
            $numero = str_pad((string) ++$indice, 2, '0', STR_PAD_LEFT);
        }

        return $bloco->celas()->create(['numero' => $numero, 'capacidade_maxima' => 20, 'status' => 'Disponível']);
    }

    private function associarFotografia(Recluso $recluso, array $caso): void
    {
        if ($recluso->fotografia || ! $caso['foto_demo']) {
            return;
        }
        $origem = database_path('demo/fotografias/'.$caso['foto_demo']);
        if (! is_file($origem)) {
            return;
        }
        $caminho = 'reclusos/demo/'.$caso['bi'].'.jpg';
        $conteudo = file_get_contents($origem);
        $disk = Storage::disk('public');
        if ($disk->exists($caminho)) {
            if (hash('sha256', $disk->get($caminho)) !== hash('sha256', $conteudo)) {
                throw new RuntimeException('Já existe uma fotografia diferente no destino. Foi conservada, sem substituir dados.');
            }
        } else {
            $this->fotografiasCriadas[] = $caminho;
            if (! $disk->put($caminho, $conteudo)) {
                throw new RuntimeException('Não foi possível guardar a fotografia. Verifique as permissões de storage/app/public.');
            }
        }
        $recluso->update(['fotografia' => $caminho]);
        $this->totais['fotografias']++;
    }

    private function preencherVisitas(array $bis, array $reclusos): void
    {
        $nomesM = ['Jorge', 'Fábio', 'Anselmo', 'Zeca', 'Ricardo', 'Adão', 'Faruk', 'Óscar'];
        $nomesF = ['Filomena', 'Ester', 'Alzira', 'Belmira', 'Conceição', 'Deolinda', 'Emília', 'Glória'];
        $apelidos = ['Muchanga', 'Sumbana', 'Bata', 'Chirindza', 'Novela', 'Massango', 'Cuna', 'Timana'];
        $parentescos = ['Esposa', 'Marido', 'Irmão', 'Irmã', 'Mãe', 'Pai', 'Filho', 'Amigo'];
        foreach ($bis as $indice => $bi) {
            $recluso = $reclusos[$bi] ?? null;
            if (! $recluso || $recluso->situacaoJuridica->nome === 'Libertado') {
                continue;
            }
            $nome = ($indice % 2 === 0 ? $nomesF : $nomesM)[$indice % 8].' '.$apelidos[$indice % 8];
            $documento = '5'.str_pad((string) (200000000 + $indice), 11, '0', STR_PAD_LEFT).'V';
            $visitante = Visitante::withTrashed()->where('documento', $documento)->first();
            if ($visitante?->trashed()) {
                continue;
            }
            if ($visitante && $visitante->nome_completo !== $nome) {
                throw new RuntimeException('Um documento de visitante de demonstração pertence a outro registo. Nenhum dado foi alterado.');
            }
            $visitante ??= Visitante::create(['documento' => $documento, 'nome_completo' => $nome,
                'contacto' => '84'.str_pad((string) (1000000 + $indice), 7, '0', STR_PAD_LEFT),
                'parentesco' => $parentescos[$indice % count($parentescos)]]);
            $visita = Visita::firstOrCreate(['recluso_id' => $recluso->id, 'visitante_id' => $visitante->id], [
                'data_visita' => now()->subDays(1 + ($indice * 2) % 28)->toDateString(),
                'hora_entrada' => sprintf('%02d:%02d:00', 9 + ($indice % 6), ($indice % 4) * 15),
                'hora_saida' => sprintf('%02d:%02d:00', 10 + ($indice % 6), ($indice % 4) * 15),
            ]);
            if ($visita->wasRecentlyCreated) {
                $this->totais['visitas']++;
            }
        }
    }
}
