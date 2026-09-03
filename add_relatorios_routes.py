path = "routes/web.php"
with open(path) as f:
    content = f.read()

old_import = "use App\\Http\\Controllers\\Movimentacoes\\MovimentacaoController;"
new_import = old_import + "\nuse App\\Http\\Controllers\\Relatorios\\RelatorioController;"
content = content.replace(old_import, new_import)

# Nova permissao 'ver-relatorios': ja existe como Gate, mas ainda nao ha um grupo de rota para ela.
old_anchor = "    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {\n        Route::get('/reclusos', [ReclusoController::class, 'index'])->name('reclusos.index');"
new_anchor = """    Route::middleware('role:Administrador,Diretor')->group(function () {
        Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
        Route::get('/relatorios/pdf', [RelatorioController::class, 'exportarPdf'])->name('relatorios.pdf');
    });

    Route::middleware('role:Administrador,Diretor,Agente Prisional')->group(function () {
        Route::get('/reclusos', [ReclusoController::class, 'index'])->name('reclusos.index');"""

if old_anchor in content:
    content = content.replace(old_anchor, new_anchor, 1)
    with open(path, "w") as f:
        f.write(content)
    print("OK")
else:
    print("ATENCAO: padrao nao encontrado")
