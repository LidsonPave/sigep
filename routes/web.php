<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Reclusos\ReclusoController;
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

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard')->middleware('role:Administrador,Diretor,Agente Prisional');

    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {
        Route::get('/reclusos', [ReclusoController::class, 'index'])->name('reclusos.index');
    });

    Route::middleware('role:Administrador,Agente Prisional')->group(function () {
        Route::get('/reclusos/criar', [ReclusoController::class, 'create'])->name('reclusos.create');
        Route::post('/reclusos', [ReclusoController::class, 'store'])->name('reclusos.store');
    });

    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {
        Route::get('/reclusos/{recluso}', [ReclusoController::class, 'show'])->name('reclusos.show');
    });

    Route::middleware('role:Administrador,Agente Prisional')->group(function () {
        Route::get('/reclusos/{recluso}/editar', [ReclusoController::class, 'edit'])->name('reclusos.edit');
        Route::put('/reclusos/{recluso}', [ReclusoController::class, 'update'])->name('reclusos.update');
    });

    Route::middleware('role:Administrador')->group(function () {
        Route::delete('/reclusos/{recluso}', [ReclusoController::class, 'destroy'])->name('reclusos.destroy');
    });
});
