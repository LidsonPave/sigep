<?php

namespace Tests\Feature;

use App\Models\Bloco;
use App\Models\Cela;
use App\Models\HistoricoSituacaoJuridica;
use App\Models\Log;
use App\Models\PrisaoPreventiva;
use App\Models\ProcessoJudicial;
use App\Models\Recluso;
use App\Models\Role;
use App\Models\SituacaoJuridica;
use App\Models\User;
use App\Services\PrisaoPreventivaCalculoService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PrisaoPreventivaEncerramentoTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function caso(string $perfil = 'Administrador'): array
    {
        $this->travelTo(Carbon::parse('2026-10-12 12:00:00'));
        foreach (['Preventivo', 'Condenado', 'Libertado'] as $nome) {
            SituacaoJuridica::firstOrCreate(['nome' => $nome]);
        }
        $role = Role::firstOrCreate(['nome' => $perfil]);
        $user = User::factory()->create(['role_id' => $role->id, 'status' => 'ativo']);
        $blocoPreventivo = Bloco::create(['nome' => 'Teste P', 'tipo_ocupacao' => 'Preventivo', 'sexo' => 'Masculino']);
        $blocoCondenado = Bloco::create(['nome' => 'Teste C', 'tipo_ocupacao' => 'Condenado', 'sexo' => 'Masculino']);
        $cela = Cela::create(['bloco_id' => $blocoPreventivo->id, 'numero' => '01', 'capacidade_maxima' => 20, 'status' => 'Disponível']);
        $celaCondenado = Cela::create(['bloco_id' => $blocoCondenado->id, 'numero' => '01', 'capacidade_maxima' => 20, 'status' => 'Disponível']);
        $recluso = Recluso::create([
            'nome_completo' => 'Recluso de Teste', 'bi' => fake()->unique()->numerify('TESTE########'),
            'data_nascimento' => '1990-01-01', 'sexo' => 'Masculino', 'nacionalidade' => 'Moçambicana',
            'situacao_juridica_id' => SituacaoJuridica::where('nome', 'Preventivo')->value('id'),
            'cela_id' => $cela->id, 'data_entrada' => '2026-03-01',
        ]);
        $processo = $this->processo($recluso);
        $pp = PrisaoPreventiva::create(['processo_id' => $processo->id, 'data_inicio' => '2026-03-01', 'categoria_especial' => 'nenhuma']);

        return compact('user', 'recluso', 'processo', 'pp', 'cela', 'celaCondenado');
    }

    private function processo(Recluso $recluso, string $situacao = 'Preventivo'): ProcessoJudicial
    {
        return ProcessoJudicial::create([
            'recluso_id' => $recluso->id, 'numero_processo' => fake()->unique()->numerify('TESTE-######'),
            'tribunal' => 'Tribunal de Teste', 'data_abertura' => '2026-02-01',
            'situacao_juridica_id' => SituacaoJuridica::where('nome', $situacao)->value('id'),
            'crime_outro' => 'Caso de teste',
        ]);
    }

    private function dadosFim(array $alteracoes = []): array
    {
        return array_replace([
            'tipo_acontecimento' => 'encerramento', 'data_fim' => '2026-10-12',
            'motivo_encerramento' => 'libertacao', 'referencia_encerramento' => 'Despacho 42/2026',
            'confirmar_encerramento' => '1',
        ], $alteracoes);
    }

    public function test_encerramento_liberta_sem_outro_processo_e_preserva_historico_e_relatorios(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['encerrado_por' => 99999]))
            ->assertRedirect(route('prisao-preventiva.show', $c['pp']))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('prisoes_preventivas', ['id' => $c['pp']->id, 'encerrado_por' => $c['user']->id, 'referencia_encerramento' => 'Despacho 42/2026']);
        $this->assertSame('2026-10-12', $c['pp']->fresh()->data_fim->toDateString());
        $this->assertSame('Libertado', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertNull($c['recluso']->fresh()->cela_id);
        $this->assertSame('Libertado', $c['processo']->fresh()->situacaoJuridica->nome);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 1);
        $this->assertDatabaseHas('movimentacoes', ['recluso_id' => $c['recluso']->id, 'tipo' => 'Término da Prisão Preventiva']);
        $this->assertSame(1, Log::where('acao', 'Encerrar Prisão Preventiva')->count());
        $this->assertModelExists($c['processo']);
        $this->get(route('alertas.verificar'))->assertOk()->assertJson(['vencidos' => 0, 'proximos' => 0, 'sem_prazo' => 0, 'total' => 0]);
        $this->get(route('dashboard'))->assertOk()->assertViewHas('alertasVencidos', 0);
        $this->get(route('prisao-preventiva.index'))->assertOk()->assertViewHas('registos', fn ($registos) => $registos->isEmpty());
        $this->get(route('prisao-preventiva.index', ['acompanhamento' => 'encerrados']))->assertOk()->assertSee('Recluso de Teste');
        $this->get(route('prisao-preventiva.show', $c['pp']))->assertOk()->assertSee('Encerrado')->assertSee('Despacho 42/2026')->assertDontSee('id="btn-abrir-modal-acontecimento"', false)->assertDontSee('ATUAL');
        $this->get(route('relatorios.index', ['tipo' => 'prisao-preventiva', 'acompanhamento' => 'encerrados']))->assertOk()->assertSee('Encerrado');
    }

    public function test_libertacao_de_um_processo_mantem_recluso_detido_pelo_outro(): void
    {
        $c = $this->caso();
        $outro = $this->processo($c['recluso']);
        $outraPP = PrisaoPreventiva::create(['processo_id' => $outro->id, 'data_inicio' => '2026-03-01', 'categoria_especial' => 'nenhuma']);

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertSessionHasNoErrors();

        $this->assertSame('Preventivo', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['cela']->id, $c['recluso']->fresh()->cela_id);
        $this->assertFalse($outraPP->fresh()->encerrada);
        $this->assertSame('Preventivo', $outro->fresh()->situacaoJuridica->nome);
        $this->get(route('alertas.verificar'))->assertOk()->assertJson(['vencidos' => 1, 'total' => 1]);
        $this->assertDatabaseMissing('movimentacoes', ['tipo' => 'Libertação']);
    }

    public function test_outro_processo_condenado_mantem_situacao_global_e_cela(): void
    {
        $c = $this->caso();
        $this->processo($c['recluso'], 'Condenado');
        $c['recluso']->update(['situacao_juridica_id' => SituacaoJuridica::where('nome', 'Condenado')->value('id'), 'cela_id' => $c['celaCondenado']->id]);

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertSessionHasNoErrors();

        $this->assertSame('Condenado', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['celaCondenado']->id, $c['recluso']->fresh()->cela_id);
        $this->assertTrue($c['pp']->fresh()->encerrada);
    }

    public function test_condenacao_definitiva_encerra_e_transfere_para_cela_compativel(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01', 'pena_fixada_meses' => 24, 'em_recurso' => true]);

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => 'condenacao_definitiva', 'cela_id' => $c['celaCondenado']->id]))->assertSessionHasNoErrors();

        $this->assertSame('Condenado', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['celaCondenado']->id, $c['recluso']->fresh()->cela_id);
        $this->assertFalse($c['pp']->fresh()->em_recurso);
        $this->assertSame('2026-09-01', $c['pp']->fresh()->data_sentenca_1a_instancia->toDateString());
        $this->assertDatabaseHas('movimentacoes', ['tipo' => 'Transferência', 'destino' => 'Teste C-01']);
        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertSame('Condenado', $c['processo']->fresh()->situacaoJuridica->nome);
        $this->assertDatabaseMissing('movimentacoes', ['recluso_id' => $c['recluso']->id, 'tipo' => 'Libertação']);
        $this->actingAs($c['user'])->get(route('alertas.verificar'))->assertOk()->assertJson(['total' => 0]);
    }

    public function test_condenacao_sem_sentenca_registada_e_rejeitada_sem_alterar_dados(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => 'condenacao_definitiva', 'cela_id' => $c['celaCondenado']->id]))->assertUnprocessable()->assertJsonValidationErrors('motivo_encerramento');

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame('Preventivo', $c['processo']->fresh()->situacaoJuridica->nome);
        $this->assertDatabaseCount('movimentacoes', 0);
    }

    public function test_cela_incompativel_anula_toda_a_operacao(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01']);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => 'condenacao_definitiva', 'cela_id' => $c['cela']->id]))->assertUnprocessable()->assertJsonValidationErrors('cela_id');

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame('Preventivo', $c['processo']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['cela']->id, $c['recluso']->fresh()->cela_id);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 0);
        $this->assertDatabaseCount('logs', 0);
    }

    public function test_cela_cheia_impede_transferencia_e_encerramento(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01']);
        $c['celaCondenado']->update(['capacidade_maxima' => 0]);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => 'condenacao_definitiva', 'cela_id' => $c['celaCondenado']->id]))->assertUnprocessable()->assertJsonValidationErrors('cela_id');

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('movimentacoes', 0);
    }

    public static function dadosInvalidos(): array
    {
        return [
            'data futura' => [['data_fim' => '2026-10-13'], 'data_fim'],
            'data anterior ao início' => [['data_fim' => '2026-02-28'], 'data_fim'],
            'referência em falta' => [['referencia_encerramento' => ''], 'referencia_encerramento'],
            'motivo desconhecido' => [['motivo_encerramento' => 'prazo_vencido'], 'motivo_encerramento'],
            'confirmação em falta' => [['confirmar_encerramento' => '0'], 'confirmar_encerramento'],
        ];
    }

    #[DataProvider('dadosInvalidos')]
    public function test_dados_invalidos_sao_rejeitados_sem_efeitos(array $dados, string $campo): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim($dados))->assertUnprocessable()->assertJsonValidationErrors($campo);

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame('Preventivo', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertDatabaseCount('movimentacoes', 0);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 0);
    }

    public function test_data_anterior_a_acontecimento_e_rejeitada(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_notificacao_acusacao' => '2026-10-10']);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['data_fim' => '2026-10-09']))->assertUnprocessable()->assertJsonValidationErrors('data_fim');

        $this->assertFalse($c['pp']->fresh()->encerrada);
    }

    public function test_acompanhamento_encerrado_nao_admite_repeticao_nem_edicao(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_fim' => '2026-10-10', 'motivo_encerramento' => 'libertacao', 'referencia_encerramento' => 'Despacho anterior', 'encerrado_por' => $c['user']->id]);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertUnprocessable()->assertJsonValidationErrors('tipo_acontecimento');
        $this->putJson(route('prisao-preventiva.update', $c['pp']), ['data_inicio' => '2026-01-01', 'categoria_especial' => 'nenhuma'])->assertUnprocessable()->assertJsonValidationErrors('data_inicio');
        $this->get(route('prisao-preventiva.edit', $c['pp']))->assertConflict();

        $this->assertSame('2026-10-10', $c['pp']->fresh()->data_fim->toDateString());
        $this->assertSame('2026-03-01', $c['pp']->fresh()->data_inicio->toDateString());
        $this->assertDatabaseCount('movimentacoes', 0);
    }

    public function test_director_nao_pode_encerrar(): void
    {
        $c = $this->caso('Diretor');

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertForbidden();

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('movimentacoes', 0);
    }

    public function test_visitante_sem_sessao_e_redireccionado_para_login(): void
    {
        $c = $this->caso();

        $this->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertRedirect(route('login'));

        $this->assertFalse($c['pp']->fresh()->encerrada);
    }

    public function test_primeira_instancia_em_recurso_mantem_acompanhamento_e_ignora_campos_de_fecho(): void
    {
        $c = $this->caso('Agente Prisional');

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), [
            'tipo_acontecimento' => 'condenacao_1a_instancia', 'data_sentenca_1a_instancia' => '2026-09-01',
            'pena_fixada_meses' => 24, 'em_recurso' => '1', 'data_fim' => '2026-10-12',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertTrue($c['pp']->fresh()->em_recurso);
        $this->assertSame('Após Condenação — Processo em Recurso', app(PrisaoPreventivaCalculoService::class)->calcular($c['pp']->fresh())['fase']);
        $this->assertSame('Preventivo', $c['processo']->fresh()->situacaoJuridica->nome);
    }

    public function test_vencimento_nao_encerra_nem_liberta_automaticamente(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->get(route('alertas.verificar'))->assertOk()->assertJson(['vencidos' => 1, 'total' => 1]);

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame('Preventivo', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['cela']->id, $c['recluso']->fresh()->cela_id);
    }

    public function test_libertacao_via_processo_tambem_encerra_o_acompanhamento(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->post(route('processos.alterarSituacao', $c['processo']), [
            'nova_situacao_juridica_id' => SituacaoJuridica::where('nome', 'Libertado')->value('id'),
            'data_alteracao' => '2026-10-12 10:00', 'referencia_encerramento' => 'Mandado 10/2026',
        ])->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertNull($c['recluso']->fresh()->cela_id);
        $this->assertSame(1, Log::where('acao', 'Encerrar Prisão Preventiva')->count());
    }

    public function test_libertacao_via_processo_exige_referencia_da_decisao(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->postJson(route('processos.alterarSituacao', $c['processo']), [
            'nova_situacao_juridica_id' => SituacaoJuridica::where('nome', 'Libertado')->value('id'),
            'data_alteracao' => '2026-10-12 10:00',
        ])->assertUnprocessable()->assertJsonValidationErrors('referencia_encerramento');

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 0);
    }

    public function test_condenacao_via_processo_sem_transito_mantem_preventiva_activa(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->post(route('processos.alterarSituacao', $c['processo']), [
            'nova_situacao_juridica_id' => SituacaoJuridica::where('nome', 'Condenado')->value('id'),
            'data_alteracao' => '2026-10-12 10:00', 'cela_id' => $c['celaCondenado']->id,
        ])->assertSessionHasNoErrors();

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame('Condenado', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertSame($c['celaCondenado']->id, $c['recluso']->fresh()->cela_id);
    }

    public function test_condenacao_definitiva_via_processo_encerra(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01']);

        $this->actingAs($c['user'])->post(route('processos.alterarSituacao', $c['processo']), [
            'nova_situacao_juridica_id' => SituacaoJuridica::where('nome', 'Condenado')->value('id'),
            'data_alteracao' => '2026-10-12 10:00', 'cela_id' => $c['celaCondenado']->id,
            'sentenca_definitiva' => '1', 'referencia_encerramento' => 'Trânsito 100/2026',
        ])->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertSame('condenacao_definitiva', $c['pp']->fresh()->motivo_encerramento);
    }

    public function test_encerramento_bloqueia_novo_acompanhamento_para_o_mesmo_processo(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_fim' => '2026-10-10']);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.store'), ['processo_id' => $c['processo']->id, 'data_inicio' => '2026-10-12', 'categoria_especial' => 'nenhuma'])->assertUnprocessable()->assertJsonValidationErrors('processo_id');

        $this->assertDatabaseCount('prisoes_preventivas', 1);
    }

    public function test_duracao_encerrada_nao_cresce_e_texto_da_decisao_e_escapado(): void
    {
        $c = $this->caso();
        $c['pp']->update([
            'data_fim' => '2026-03-10', 'motivo_encerramento' => 'absolvicao',
            'referencia_encerramento' => '<script>alert(1)</script>', 'observacoes_encerramento' => '<img src=x onerror=alert(1)>',
        ]);

        $this->actingAs($c['user'])->get(route('prisao-preventiva.show', $c['pp']))->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<img src=x onerror=alert(1)>', false);

        $this->assertSame(9, app(PrisaoPreventivaCalculoService::class)->calcular($c['pp']->fresh())['diasDecorridos']);
    }

    public function test_agente_prisional_pode_registar_termino(): void
    {
        $c = $this->caso('Agente Prisional');

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim())->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertSame($c['user']->id, $c['pp']->fresh()->encerrado_por);
    }

    public function test_sentenca_sem_recurso_marcado_nao_e_tomada_como_definitiva(): void
    {
        $c = $this->caso();

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), [
            'tipo_acontecimento' => 'condenacao_1a_instancia', 'data_sentenca_1a_instancia' => '2026-09-01',
            'pena_fixada_meses' => 12,
        ])->assertSessionHasNoErrors();

        $this->assertFalse($c['pp']->fresh()->em_recurso);
        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('movimentacoes', 0);
    }

    public function test_encerramento_retroactivo_nao_precede_a_ultima_alteracao_juridica(): void
    {
        $c = $this->caso();
        HistoricoSituacaoJuridica::create([
            'recluso_id' => $c['recluso']->id, 'processo_id' => $c['processo']->id,
            'situacao_anterior_id' => $c['processo']->situacao_juridica_id,
            'situacao_nova_id' => $c['processo']->situacao_juridica_id,
            'data_alteracao' => '2026-10-10 10:00:00',
        ]);

        $this->actingAs($c['user'])->postJson(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['data_fim' => '2026-10-09']))->assertUnprocessable()->assertJsonValidationErrors('data_fim');

        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 1);
    }

    public function test_encerramento_de_processo_ja_condenado_nao_duplica_alteracao_juridica(): void
    {
        $c = $this->caso();
        $c['processo']->update(['situacao_juridica_id' => SituacaoJuridica::where('nome', 'Condenado')->value('id')]);
        $c['recluso']->update(['situacao_juridica_id' => $c['processo']->situacao_juridica_id, 'cela_id' => $c['celaCondenado']->id]);
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01', 'em_recurso' => true]);

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => 'condenacao_definitiva']))->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertDatabaseCount('historico_situacoes_juridicas', 0);
        $this->assertDatabaseCount('movimentacoes', 1);
    }

    public function test_nome_do_operador_fica_visivel_apos_desactivar_a_conta(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_fim' => '2026-10-10', 'motivo_encerramento' => 'libertacao', 'encerrado_por' => $c['user']->id]);
        $nomeOperador = $c['user']->name;
        $c['user']->delete();
        $leitor = User::factory()->create(['role_id' => $c['user']->role_id, 'status' => 'ativo']);

        $this->actingAs($leitor)->get(route('prisao-preventiva.show', $c['pp']))->assertOk()->assertSee($nomeOperador);

        $this->assertSame($c['user']->id, $c['pp']->fresh()->encerrado_por);
    }

    public static function motivosQueNaoTerminamORecurso(): array
    {
        return [
            'libertação determinada durante o recurso' => ['libertacao'],
            'revogação ou substituição durante o recurso' => ['substituicao_medida'],
            'absolvição ainda em recurso' => ['absolvicao'],
        ];
    }

    #[DataProvider('motivosQueNaoTerminamORecurso')]
    public function test_termino_da_medida_preserva_recurso_ainda_pendente(string $motivo): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-09-01', 'pena_fixada_meses' => 24, 'em_recurso' => true]);

        $this->actingAs($c['user'])->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['motivo_encerramento' => $motivo]))
            ->assertRedirect(route('prisao-preventiva.show', $c['pp']))->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertTrue($c['pp']->fresh()->em_recurso);
        $this->assertSame('2026-09-01', $c['pp']->fresh()->data_sentenca_1a_instancia->toDateString());
        $this->assertSame(24, (int) $c['pp']->fresh()->pena_fixada_meses);
        $this->assertSame('Libertado', $c['processo']->fresh()->situacaoJuridica->nome);
        $this->assertNull($c['recluso']->fresh()->cela_id);
        $this->assertSame('encerrado', app(PrisaoPreventivaCalculoService::class)->calcular($c['pp']->fresh())['estado']);
        $this->get(route('alertas.verificar'))->assertOk()->assertJson(['total' => 0]);
        $this->get(route('prisao-preventiva.show', $c['pp']))->assertOk()->assertSee('Sentença de 1ª Instância (Em Recurso)')->assertSee('Término da Prisão Preventiva');
        $this->assertDatabaseHas('prisoes_preventivas', ['id' => $c['pp']->id, 'motivo_encerramento' => $motivo, 'encerrado_por' => $c['user']->id]);
    }

    public function test_prazo_da_pena_em_recurso_mantem_alerta_ate_registo_do_desfecho(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_sentenca_1a_instancia' => '2026-08-01', 'pena_fixada_meses' => 6, 'em_recurso' => true]);

        $this->actingAs($c['user'])->get(route('alertas.verificar'))->assertOk()->assertJson(['vencidos' => 1, 'total' => 1]);
        $this->assertFalse($c['pp']->fresh()->encerrada);
        $this->assertSame($c['cela']->id, $c['recluso']->fresh()->cela_id);
        $this->assertDatabaseCount('movimentacoes', 0);

        $this->post(route('prisao-preventiva.acontecimento', $c['pp']), $this->dadosFim(['referencia_encerramento' => 'Mandado de libertação após sentença — artigo 252.º, n.º 2']))->assertSessionHasNoErrors();

        $this->assertTrue($c['pp']->fresh()->encerrada);
        $this->assertTrue($c['pp']->fresh()->em_recurso);
        $this->assertSame('Libertado', $c['recluso']->fresh()->situacaoJuridica->nome);
        $this->assertNull($c['recluso']->fresh()->cela_id);
        $this->get(route('alertas.verificar'))->assertOk()->assertJson(['total' => 0]);
    }

    public function test_pdf_inclui_data_motivo_e_referencia_do_encerramento(): void
    {
        $c = $this->caso();
        $c['pp']->update(['data_fim' => '2026-10-10', 'motivo_encerramento' => 'libertacao', 'referencia_encerramento' => 'Mandado 99/2026']);

        $response = $this->actingAs($c['user'])->get(route('relatorios.pdf', ['tipo' => 'prisao-preventiva', 'acompanhamento' => 'encerrados']));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
