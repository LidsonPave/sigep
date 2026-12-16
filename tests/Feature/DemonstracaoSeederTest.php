<?php

namespace Tests\Feature;

use App\Models\Bloco;
use App\Models\Cela;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\SituacaoJuridica;
use App\Models\User;
use App\Models\Visitante;
use Carbon\Carbon;
use Database\Seeders\DemonstracaoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class DemonstracaoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function preparar(): void
    {
        $this->travelTo(Carbon::parse('2026-10-12 12:00:00'));
        Storage::fake('public');
    }

    private function preencher(): void
    {
        $this->artisan('db:seed', ['--class' => DemonstracaoSeeder::class, '--force' => true])->assertSuccessful();
    }

    private function registoAnterior(array $dados = []): Recluso
    {
        $situacao = SituacaoJuridica::firstOrCreate(['nome' => 'Preventivo']);

        return Recluso::create(array_replace([
            'bi' => 'OUTRO0001', 'nome_completo' => 'Registo anterior', 'sexo' => 'Masculino',
            'nacionalidade' => 'Moçambicana', 'data_nascimento' => '1980-01-01',
            'data_entrada' => '2026-01-01', 'situacao_juridica_id' => $situacao->id,
        ], $dados));
    }

    private function estado(): array
    {
        $estado = [];
        foreach (['roles', 'users', 'situacoes_juridicas', 'crimes', 'blocos', 'celas', 'reclusos', 'processos_judiciais', 'prisoes_preventivas', 'historico_situacoes_juridicas', 'movimentacoes', 'visitantes', 'visitas'] as $tabela) {
            $estado[$tabela] = DB::table($tabela)->orderBy('id')->get()->map(fn ($linha) => (array) $linha)->all();
        }

        return $estado;
    }

    private function exigirFotografiasDemo(): void
    {
        // As fotografias de demonstracao nao fazem parte do repositorio publico.
        if (count(glob(database_path('demo/fotografias/*/*.jpg')) ?: []) === 0) {
            $this->markTestSkipped('Fotografias de demonstração ausentes (não versionadas no repositório público).');
        }
    }

    public function test_preenche_42_reclusos_com_fotografias_do_sexo_certo_e_celas_compativeis(): void
    {
        $this->exigirFotografiasDemo();
        $this->preparar();

        $this->preencher();

        $this->assertDatabaseCount('reclusos', 42);
        $this->assertSame(38, Recluso::where('sexo', 'Masculino')->count());
        $this->assertSame(4, Recluso::where('sexo', 'Feminino')->count());
        $this->assertSame(37, Recluso::where('sexo', 'Masculino')->whereNotNull('fotografia')->count());
        $this->assertSame(4, Recluso::where('sexo', 'Feminino')->whereNotNull('fotografia')->count());
        $this->assertSame(1, Recluso::whereNull('fotografia')->count());
        $this->assertDatabaseCount('processos_judiciais', 42);
        $this->assertDatabaseCount('prisoes_preventivas', 8);
        $this->assertDatabaseCount('visitas', 15);
        $this->assertDatabaseCount('movimentacoes', 42);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 1);
        $this->assertCount(41, Storage::disk('public')->allFiles('reclusos/demo'));
        foreach (Recluso::with(['cela.bloco', 'situacaoJuridica'])->get() as $recluso) {
            if ($recluso->cela) {
                $this->assertSame($recluso->sexo, $recluso->cela->bloco->sexo);
                $this->assertSame($recluso->situacaoJuridica->nome, $recluso->cela->bloco->tipo_ocupacao);
            }
            if ($recluso->fotografia) {
                $pasta = $recluso->sexo === 'Masculino' ? 'homem' : 'mulher';
                $hash = hash('sha256', Storage::disk('public')->get($recluso->fotografia));
                $origens = glob(database_path('demo/fotografias/'.$pasta.'/*.jpg'));
                $this->assertContains($hash, array_map(fn ($f) => hash_file('sha256', $f), $origens));
            }
        }
        foreach (Cela::get() as $cela) {
            $this->assertLessThanOrEqual($cela->capacidade_maxima, $cela->reclusos()->count());
        }
        $this->assertNull(Recluso::where('bi', '251094687312H')->first()->cela_id);
    }

    public function test_repetir_noutro_dia_nao_duplica_nem_actualiza_os_registos(): void
    {
        $this->preparar();
        $this->preencher();
        $antes = $this->estado();
        $ficheiros = Storage::disk('public')->allFiles();
        $this->travel(7)->days();

        $this->preencher();

        $this->assertSame($antes, $this->estado());
        $this->assertSame($ficheiros, Storage::disk('public')->allFiles());
    }

    public function test_carmen_existente_recebe_fotografia_feminina_sem_mudar_os_seus_dados(): void
    {
        $this->exigirFotografiasDemo();
        $this->preparar();
        $recluso = $this->registoAnterior(['bi' => '900100000006A', 'nome_completo' => 'Cármen Inácio Massinga', 'sexo' => 'Feminino', 'observacoes' => 'Conservar os dados actuais']);
        $antes = $recluso->fresh()->getAttributes();

        $this->preencher();

        $depois = $recluso->fresh()->getAttributes();
        unset($antes['fotografia'], $antes['updated_at'], $depois['fotografia'], $depois['updated_at']);
        $this->assertSame($antes, $depois);
        $this->assertDatabaseCount('reclusos', 42);
        $this->assertSame('Cármen Inácio Massinga', $recluso->fresh()->nome_completo);
        $this->assertSame('Feminino', $recluso->fresh()->sexo);
        $caminho = $recluso->fresh()->fotografia;
        $this->assertSame('reclusos/demo/900100000006A.jpg', $caminho);
        $hash = hash('sha256', Storage::disk('public')->get($caminho));
        $fotografiasFemininas = array_map(fn ($f) => hash_file('sha256', $f), glob(database_path('demo/fotografias/mulher/*.jpg')));
        $fotografiasMasculinas = array_map(fn ($f) => hash_file('sha256', $f), glob(database_path('demo/fotografias/homem/*.jpg')));
        $this->assertContains($hash, $fotografiasFemininas);
        $this->assertNotContains($hash, $fotografiasMasculinas);
    }

    public function test_reutiliza_anastacio_e_processo_1048_sem_criar_outro_recluso(): void
    {
        $this->exigirFotografiasDemo();
        $this->preparar();
        $recluso = $this->registoAnterior(['bi' => '011283746529Y', 'nome_completo' => 'Anastácio Filipe Muchanga', 'observacoes' => 'Registo existente a conservar']);
        $processo = ProcessoJudicial::create([
            'numero_processo' => '1048/2026', 'recluso_id' => $recluso->id,
            'tribunal' => 'Tribunal existente', 'data_abertura' => '2025-12-01',
            'situacao_juridica_id' => $recluso->situacao_juridica_id,
        ]);
        $reclusoAntes = $recluso->fresh()->getAttributes();
        $processoAntes = $processo->fresh()->getAttributes();

        $this->preencher();

        $reclusoDepois = $recluso->fresh()->getAttributes();
        unset($reclusoAntes['fotografia'], $reclusoAntes['updated_at'], $reclusoDepois['fotografia'], $reclusoDepois['updated_at']);
        $this->assertSame($reclusoAntes, $reclusoDepois);
        $this->assertSame($processoAntes, $processo->fresh()->getAttributes());
        $this->assertDatabaseCount('reclusos', 42);
        $this->assertDatabaseCount('processos_judiciais', 42);
        $this->assertDatabaseMissing('reclusos', ['bi' => '900100000019A']);
        $caminho = $recluso->fresh()->fotografia;
        $this->assertSame('reclusos/demo/011283746529Y.jpg', $caminho);
        $hash = hash('sha256', Storage::disk('public')->get($caminho));
        $fotografiasMasculinas = array_map(fn ($f) => hash_file('sha256', $f), glob(database_path('demo/fotografias/homem/*.jpg')));
        $this->assertContains($hash, $fotografiasMasculinas);
    }

    public function test_preserva_registo_alheio_e_fotografia_ja_colocada(): void
    {
        $this->exigirFotografiasDemo();
        $this->preparar();
        $outro = $this->registoAnterior(['fotografia' => 'reclusos/anterior.jpg', 'observacoes' => 'Informação a conservar']);
        Storage::disk('public')->put('reclusos/anterior.jpg', 'Fotografia anterior');
        $dados = $outro->fresh()->getAttributes();
        $demo = $this->registoAnterior(['bi' => '110695847123T', 'nome_completo' => 'Armando Júlio Cossa', 'fotografia' => 'reclusos/minha.jpg']);
        Storage::disk('public')->put('reclusos/minha.jpg', 'Fotografia escolhida anteriormente');
        $demoAntes = $demo->fresh()->getAttributes();

        $this->preencher();

        $this->assertSame($dados, $outro->fresh()->getAttributes());
        $this->assertSame($demoAntes, $demo->fresh()->getAttributes());
        $this->assertSame('Fotografia anterior', Storage::disk('public')->get('reclusos/anterior.jpg'));
        $this->assertSame('Fotografia escolhida anteriormente', Storage::disk('public')->get('reclusos/minha.jpg'));
        $this->assertDatabaseCount('reclusos', 43);
    }

    public function test_preserva_encerramento_e_situacao_juridica_ja_alterada(): void
    {
        $this->preparar();
        $this->preencher();
        $recluso = Recluso::where('bi', '110695847123T')->first();
        $processo = $recluso->processosJudiciais()->first();
        $pp = $processo->prisaoPreventiva;
        $libertado = SituacaoJuridica::where('nome', 'Libertado')->value('id');
        $recluso->update(['situacao_juridica_id' => $libertado, 'cela_id' => null, 'observacoes' => 'Desfecho registado']);
        $processo->update(['situacao_juridica_id' => $libertado]);
        $pp->update(['data_fim' => '2026-10-12', 'motivo_encerramento' => 'libertacao', 'referencia_encerramento' => 'Decisão conservada', 'encerrado_por' => User::first()->id]);
        $antes = $this->estado();

        $this->preencher();

        $this->assertSame($antes, $this->estado());
        $this->assertTrue($pp->fresh()->encerrada);
        $this->assertSame('Libertado', $recluso->fresh()->situacaoJuridica->nome);
    }

    public function test_nao_restaura_recluso_apagado(): void
    {
        $this->preparar();
        $this->preencher();
        $recluso = Recluso::where('bi', '110695847123T')->first();
        $recluso->delete();
        $antes = $this->estado();

        $this->preencher();

        $this->assertSame($antes, $this->estado());
        $this->assertSoftDeleted($recluso);
        $this->assertDatabaseCount('reclusos', 42);
    }

    public function test_bi_de_outro_registo_interrompe_antes_de_alterar_dados(): void
    {
        $this->preparar();
        $this->registoAnterior(['bi' => '110695847123T', 'sexo' => 'Feminino']);
        $antes = $this->estado();

        try {
            $this->preencher();
            $this->fail('Devia rejeitar o BI ocupado por outro registo.');
        } catch (RuntimeException $error) {
            $this->assertStringContainsString('BI de demonstração', $error->getMessage());
        }

        $this->assertSame($antes, $this->estado());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_conflito_de_fotografia_anula_insercoes_e_remove_so_ficheiros_novos(): void
    {
        $this->exigirFotografiasDemo();
        $this->preparar();
        $caminho = 'reclusos/demo/051192734685M.jpg';
        Storage::disk('public')->put($caminho, 'Ficheiro preexistente a conservar');

        try {
            $this->preencher();
            $this->fail('Devia rejeitar a substituição do ficheiro existente.');
        } catch (RuntimeException $error) {
            $this->assertStringContainsString('fotografia diferente', $error->getMessage());
        }

        $this->assertDatabaseCount('reclusos', 0);
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('processos_judiciais', 0);
        $this->assertDatabaseCount('movimentacoes', 0);
        $this->assertSame([$caminho], Storage::disk('public')->allFiles());
        $this->assertSame('Ficheiro preexistente a conservar', Storage::disk('public')->get($caminho));
    }

    public function test_cela_existente_cheia_nao_e_sobrelotada_nem_alterada(): void
    {
        $this->preparar();
        $bloco = Bloco::create(['nome' => 'Anterior', 'sexo' => 'Masculino', 'tipo_ocupacao' => 'Preventivo']);
        $cela = Cela::create(['bloco_id' => $bloco->id, 'numero' => '01', 'capacidade_maxima' => 1, 'status' => 'Disponível']);
        $recluso = $this->registoAnterior(['cela_id' => $cela->id]);
        $antes = $cela->fresh()->getAttributes();

        $this->preencher();

        $this->assertSame($antes, $cela->fresh()->getAttributes());
        $this->assertSame(1, $cela->reclusos()->count());
        $this->assertSame($cela->id, $recluso->fresh()->cela_id);
        $this->assertSame(42, ProcessoJudicial::count());
    }

    public function test_documento_de_visitante_diferente_anula_todo_o_preenchimento(): void
    {
        $this->preparar();
        $visitante = Visitante::create(['nome_completo' => 'Visitante anterior', 'documento' => '500200000000V', 'parentesco' => 'Amigo']);
        $antes = $visitante->fresh()->getAttributes();

        try {
            $this->preencher();
            $this->fail('Devia rejeitar o documento ocupado.');
        } catch (RuntimeException $error) {
            $this->assertStringContainsString('documento de visitante', $error->getMessage());
        }

        $this->assertSame($antes, $visitante->fresh()->getAttributes());
        $this->assertDatabaseCount('reclusos', 0);
        $this->assertDatabaseCount('visitas', 0);
        $this->assertDatabaseCount('users', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
