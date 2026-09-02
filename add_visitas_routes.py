path = "routes/web.php"
with open(path) as f:
    content = f.read()

old_import = "use App\\Http\\Controllers\\Utilizadores\\UserController;"
new_import = old_import + "\nuse App\\Http\\Controllers\\Visitas\\VisitaController;"
content = content.replace(old_import, new_import)

old_consultar = "        Route::get('/utilizadores', [UserController::class, 'index'])->name('utilizadores.index');\n    });"
new_consultar = "        Route::get('/utilizadores', [UserController::class, 'index'])->name('utilizadores.index');\n        Route::get('/visitas', [VisitaController::class, 'index'])->name('visitas.index');\n    });"
content = content.replace(old_consultar, new_consultar, 1)

old_operar = "        Route::get('/utilizadores/{user}/editar', [UserController::class, 'edit'])->name('utilizadores.edit');"
new_operar = "        Route::get('/visitas/criar', [VisitaController::class, 'create'])->name('visitas.create');\n        Route::post('/visitas', [VisitaController::class, 'store'])->name('visitas.store');\n        Route::get('/visitas/{visita}/editar', [VisitaController::class, 'edit'])->name('visitas.edit');\n        Route::put('/visitas/{visita}', [VisitaController::class, 'update'])->name('visitas.update');\n\n" + old_operar
content = content.replace(old_operar, new_operar, 1)

old_show_group = "        Route::get('/processos/{processo}', [ProcessoJudicialController::class, 'show'])->name('processos.show');\n    });"
new_show_group = "        Route::get('/processos/{processo}', [ProcessoJudicialController::class, 'show'])->name('processos.show');\n        Route::get('/visitas/{visita}', [VisitaController::class, 'show'])->name('visitas.show');\n    });"
content = content.replace(old_show_group, new_show_group, 1)

old_admin_delete = "        Route::delete('/utilizadores/{user}', [UserController::class, 'destroy'])->name('utilizadores.destroy');"
new_admin_delete = old_admin_delete + "\n        Route::delete('/visitas/{visita}', [VisitaController::class, 'destroy'])->name('visitas.destroy');"
content = content.replace(old_admin_delete, new_admin_delete, 1)

with open(path, "w") as f:
    f.write(content)
print("Rotas atualizadas.")
