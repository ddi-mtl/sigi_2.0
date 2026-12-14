<?php

use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\RelatorioFolhasController;
use Illuminate\Support\Facades\Route;

/*
| Módulo Relatório (acompanhamento diário). Incluído no fim de routes/web.php.
| As permissões finas (responsável / GGA / direcção / administrador) são verificadas
| no controlador através de App\Support\RelatorioAcesso.
*/

Route::middleware('auth')->prefix('relatorio')->name('relatorio.')->group(function () {
    Route::get('/', [RelatorioController::class, 'inicio'])->name('inicio');

    Route::get('/registo', [RelatorioController::class, 'registo'])->name('registo');
    Route::post('/registo', [RelatorioController::class, 'guardar'])->name('guardar');
    Route::get('/registo/{registo}/evidencia', [RelatorioController::class, 'evidencia'])->name('evidencia');
    Route::get('/registo/{registo}/alteracoes', [RelatorioController::class, 'alteracoes'])->name('alteracoes');

    Route::get('/aprovacoes', [RelatorioController::class, 'aprovacoes'])->name('aprovacoes');
    Route::post('/aprovacoes/validar-todos', [RelatorioController::class, 'validarTodos'])->name('validar_todos');
    Route::post('/aprovacoes/{registo}', [RelatorioController::class, 'decidir'])->name('decidir');
    Route::post('/fecho', [RelatorioController::class, 'fecharDia'])->name('fechar');
    Route::post('/fecho/reabrir', [RelatorioController::class, 'reabrirDia'])->name('reabrir');

    Route::get('/dashboard', [RelatorioController::class, 'dashboard'])->name('dashboard');
    Route::get('/historico', [RelatorioController::class, 'historico'])->name('historico');
    Route::get('/historico/exportar', [RelatorioController::class, 'exportar'])->name('exportar');

    Route::get('/folhas', [RelatorioFolhasController::class, 'indice'])->name('folhas');
    Route::get('/folhas/{slug}', [RelatorioFolhasController::class, 'ver'])->name('folhas.ver');
    Route::post('/folhas/{slug}', [RelatorioFolhasController::class, 'guardar'])->name('folhas.guardar');
    Route::get('/folhas/{slug}/exportar', [RelatorioFolhasController::class, 'exportar'])->name('folhas.exportar');
    Route::delete('/folhas/{slug}/{linha}', [RelatorioFolhasController::class, 'apagar'])->whereNumber('linha')->name('folhas.apagar');
    Route::get('/folhas/{slug}/{linha}/alteracoes', [RelatorioFolhasController::class, 'alteracoes'])->whereNumber('linha')->name('folhas.alteracoes');
    Route::get('/guia', [RelatorioFolhasController::class, 'guia'])->name('guia');

    Route::get('/configuracao', [RelatorioController::class, 'configuracao'])->name('configuracao');
    Route::post('/configuracao/indicador', [RelatorioController::class, 'guardarIndicador'])->name('indicador.guardar');
    Route::post('/configuracao/area', [RelatorioController::class, 'guardarArea'])->name('area.guardar');
    Route::post('/configuracao/membro', [RelatorioController::class, 'adicionarMembro'])->name('membro.adicionar');
    Route::delete('/configuracao/membro/{membro}', [RelatorioController::class, 'removerMembro'])->name('membro.remover');
});
