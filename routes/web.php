<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Celas\BlocoController;
use App\Http\Controllers\Celas\CelaController;
use App\Http\Controllers\Configuracoes\ConfiguracaoController;
use App\Http\Controllers\Auditoria\AuditoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Configuracoes\PreferenciaController;
use App\Http\Controllers\Processos\ProcessoJudicialController;
use App\Http\Controllers\Movimentacoes\MovimentacaoController;
use App\Http\Controllers\Alertas\AlertaController;
use App\Http\Controllers\PrisaoPreventiva\PrisaoPreventivaController;
use App\Http\Controllers\Relatorios\RelatorioController;
use App\Http\Controllers\Reclusos\ReclusoController;
use App\Http\Controllers\Utilizadores\UserController;
use App\Http\Controllers\Visitas\VisitaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::put('/preferencias', [PreferenciaController::class, 'update'])->name('preferencias.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware('role:Administrador,Diretor,Agente Prisional');

    // ===== CONSULTA: os tres perfis (indices/listagens) =====
    Route::middleware('role:Administrador,Diretor')->group(function () {
        Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
        Route::get('/relatorios/pdf', [RelatorioController::class, 'exportarPdf'])->name('relatorios.pdf');
    });

    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {
        Route::get('/reclusos', [ReclusoController::class, 'index'])->name('reclusos.index');
        Route::get('/celas', [BlocoController::class, 'index'])->name('celas.index');
        Route::get('/processos', [ProcessoJudicialController::class, 'index'])->name('processos.index');
        Route::get('/visitas', [VisitaController::class, 'index'])->name('visitas.index');
        Route::get('/movimentacoes', [MovimentacaoController::class, 'index'])->name('movimentacoes.index');
        Route::get('/alertas', [AlertaController::class, 'index'])->name('alertas.index');
        Route::get('/alertas/verificar', [AlertaController::class, 'verificar'])->name('alertas.verificar');
        Route::get('/prisao-preventiva', [PrisaoPreventivaController::class, 'index'])->name('prisao-preventiva.index');
        Route::get('/utilizadores', [UserController::class, 'index'])->name('utilizadores.index');
    });

    // ===== OPERAR: Administrador + Agente Prisional (criar/editar) =====
    // Rotas literais ("/criar") sempre ANTES das rotas com parametro ("/{id}") do mesmo recurso.
    Route::middleware('role:Administrador,Agente Prisional')->group(function () {
        Route::get('/reclusos/criar', [ReclusoController::class, 'create'])->name('reclusos.create');
        Route::post('/reclusos', [ReclusoController::class, 'store'])->name('reclusos.store');

        Route::get('/processos/criar', [ProcessoJudicialController::class, 'create'])->name('processos.create');
        Route::post('/processos', [ProcessoJudicialController::class, 'store'])->name('processos.store');
        Route::get('/processos/{processo}/editar', [ProcessoJudicialController::class, 'edit'])->name('processos.edit');
        Route::get('/processos/{processo}/editar-modal', [ProcessoJudicialController::class, 'editarModal'])->name('processos.editarModal');
        Route::put('/processos/{processo}', [ProcessoJudicialController::class, 'update'])->name('processos.update');
        Route::post('/processos/{processo}/alterar-situacao', [ProcessoJudicialController::class, 'alterarSituacao'])->name('processos.alterarSituacao');
        Route::get('/processos/{processo}/alterar-situacao', function (\App\Models\ProcessoJudicial $processo) {
            return redirect()->route('processos.show', $processo);
        });

        Route::get('/prisao-preventiva/criar', [PrisaoPreventivaController::class, 'create'])->name('prisao-preventiva.create');
        Route::post('/prisao-preventiva', [PrisaoPreventivaController::class, 'store'])->name('prisao-preventiva.store');
        Route::get('/prisao-preventiva/{prisaoPreventiva}/editar', [PrisaoPreventivaController::class, 'edit'])->name('prisao-preventiva.edit');
        Route::put('/prisao-preventiva/{prisaoPreventiva}', [PrisaoPreventivaController::class, 'update'])->name('prisao-preventiva.update');
        Route::post('/prisao-preventiva/{prisaoPreventiva}/acontecimento', [PrisaoPreventivaController::class, 'registarAcontecimento'])->name('prisao-preventiva.acontecimento');

        Route::get('/visitas/visitantes/pesquisar', [VisitaController::class, 'pesquisarVisitantes'])->name('visitas.visitantes.pesquisar');
        Route::get('/movimentacoes/criar', [MovimentacaoController::class, 'create'])->name('movimentacoes.create');
        Route::post('/movimentacoes', [MovimentacaoController::class, 'store'])->name('movimentacoes.store');
        Route::get('/movimentacoes/{movimentacao}/editar', [MovimentacaoController::class, 'edit'])->name('movimentacoes.edit');
        Route::get('/movimentacoes/{movimentacao}/editar-modal', [MovimentacaoController::class, 'editarModal'])->name('movimentacoes.editarModal');
        Route::put('/movimentacoes/{movimentacao}', [MovimentacaoController::class, 'update'])->name('movimentacoes.update');

        Route::get('/visitas/criar', [VisitaController::class, 'create'])->name('visitas.create');
        Route::post('/visitas', [VisitaController::class, 'store'])->name('visitas.store');
        Route::get('/visitas/{visita}/editar', [VisitaController::class, 'edit'])->name('visitas.edit');
        Route::get('/visitas/{visita}/editar-modal', [VisitaController::class, 'editarModal'])->name('visitas.editarModal');
        Route::put('/visitas/{visita}', [VisitaController::class, 'update'])->name('visitas.update');

        Route::get('/celas/blocos/criar', [BlocoController::class, 'create'])->name('celas.blocos.create');
        Route::post('/celas/blocos', [BlocoController::class, 'store'])->name('celas.blocos.store');
        Route::get('/celas/blocos/{bloco}/editar', [BlocoController::class, 'edit'])->name('celas.blocos.edit');
        Route::get('/celas/blocos/{bloco}/editar-modal', [BlocoController::class, 'editarModal'])->name('celas.blocos.editarModal');
        Route::put('/celas/blocos/{bloco}', [BlocoController::class, 'update'])->name('celas.blocos.update');

        Route::get('/celas/celas/criar', [CelaController::class, 'create'])->name('celas.celas.create');
        Route::post('/celas/celas', [CelaController::class, 'store'])->name('celas.celas.store');
        Route::get('/celas/celas/{cela}/editar', [CelaController::class, 'edit'])->name('celas.celas.edit');
        Route::get('/celas/celas/{cela}/editar-modal', [CelaController::class, 'editarModal'])->name('celas.celas.editarModal');
        Route::put('/celas/celas/{cela}', [CelaController::class, 'update'])->name('celas.celas.update');
    });

    // ===== CONSULTA: rotas com parametro (show), registadas DEPOIS das rotas "/criar" acima =====
    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {
        Route::get('/reclusos/{recluso}', [ReclusoController::class, 'show'])->name('reclusos.show');
        Route::get('/processos/{processo}', [ProcessoJudicialController::class, 'show'])->name('processos.show');
        Route::get('/visitas/{visita}', [VisitaController::class, 'show'])->name('visitas.show');
        Route::get('/movimentacoes/{movimentacao}', [MovimentacaoController::class, 'show'])->name('movimentacoes.show');
        Route::get('/prisao-preventiva/{prisaoPreventiva}', [PrisaoPreventivaController::class, 'show'])->name('prisao-preventiva.show');
    });

    Route::middleware('role:Administrador,Agente Prisional')->group(function () {
        Route::get('/reclusos/{recluso}/editar', [ReclusoController::class, 'edit'])->name('reclusos.edit');
        Route::get('/reclusos/{recluso}/editar-modal', [ReclusoController::class, 'editarModal'])->name('reclusos.editarModal');
        Route::put('/reclusos/{recluso}', [ReclusoController::class, 'update'])->name('reclusos.update');
    });

    // ===== ADMINISTRADOR APENAS: Utilizadores, eliminacoes (RN05), Configuracoes institucionais =====
    Route::middleware('role:Administrador')->group(function () {
        Route::get('/utilizadores/criar', [UserController::class, 'create'])->name('utilizadores.create');
        Route::post('/utilizadores', [UserController::class, 'store'])->name('utilizadores.store');
        Route::get('/utilizadores/{user}/editar', [UserController::class, 'edit'])->name('utilizadores.edit');
        Route::get('/utilizadores/{user}/editar-modal', [UserController::class, 'editarModal'])->name('utilizadores.editarModal');
        Route::put('/utilizadores/{user}', [UserController::class, 'update'])->name('utilizadores.update');
        Route::delete('/utilizadores/{user}', [UserController::class, 'destroy'])->name('utilizadores.destroy');

        Route::delete('/reclusos/{recluso}', [ReclusoController::class, 'destroy'])->name('reclusos.destroy');
        Route::delete('/celas/blocos/{bloco}', [BlocoController::class, 'destroy'])->name('celas.blocos.destroy');
        Route::delete('/celas/celas/{cela}', [CelaController::class, 'destroy'])->name('celas.celas.destroy');
        Route::delete('/processos/{processo}', [ProcessoJudicialController::class, 'destroy'])->name('processos.destroy');
        Route::delete('/visitas/{visita}', [VisitaController::class, 'destroy'])->name('visitas.destroy');

        Route::put('/configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');
        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
    });
});
