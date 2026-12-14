<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AgroController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Rota protegida pelo middleware 'auth:sanctum'
Route::middleware('auth:sanctum')->get('/', function (Request $request) {
    return;
});

Route::post('login', [AuthController::class, 'store']);



// Example protected route
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    

});

/// servicos

    Route::post('ponto/store', [AgroController::class, 'store']);
    Route::get('ponto/list', [AgroController::class, 'list']);
    Route::get('ponto/show/{id}', [AgroController::class, 'show']);
    Route::post('ponto/update_servico', [AgroController::class, 'update_servico']);





    Route::get('ponto/equipamento/{id}', [AgroController::class, 'getEquipamento']); // tipo de equipamento cmo sensor,gateway
    Route::get('ponto/equipamentos', [AgroController::class, 'getEquipamentos']); // tipo de equipamento cmo sensor,gateway
    Route::get('ponto/referenciamento/{id}', [AgroController::class, 'getReferencia_equipamento']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
    Route::get('ponto/referencia/{id}', [AgroController::class, 'getReferencia']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
    Route::post('ponto/store_equipamento', [AgroController::class, 'store_equipamento']); // a referencia do equipamento adicionado na solucao do cliente
    Route::get('ponto/lista_equipamento/{id}', [AgroController::class, 'lista_equipamento']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp

    // update eqipamento //
    Route::post('ponto/update_equipamento', [AgroController::class, 'update_equipamento']);
    Route::post('ponto/delete_equipamento/{id}', [AgroController::class, 'delete_equipamento']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp

    // items
    Route::get('ponto/items', [AgroController::class, 'getItems']); // Get all Items
    Route::get('ponto/item/{id}', [AgroController::class, 'getItem']); // get Info item
    Route::post('ponto/store_item', [AgroController::class, 'store_item']); // 
    Route::get('ponto/lista_item/{id}', [AgroController::class, 'lista_item']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
    Route::post('ponto/delete_item/{id}', [AgroController::class, 'delete_item']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
    Route::post('ponto/update_item', [AgroController::class, 'update_item']);



        // plataformas
        Route::get('ponto/plataformas', [AgroController::class, 'getPlataformas']); // Get all Items
        Route::get('ponto/plataforma/{id}/{solucao}', [AgroController::class, 'getPlataforma']);
        Route::post('ponto/store_plataforma', [AgroController::class, 'store_plataforma']); // 
        Route::get('ponto/lista_plataforma/{id}', [AgroController::class, 'lista_plataforma']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
        Route::post('ponto/delete_plataforma/{id}', [AgroController::class, 'delete_plataforma']); // referencia dos equipamentos como sensor senscap 123 ou gateway indoor xp
        Route::post('ponto/update_plataforma', [AgroController::class, 'update_plataforma']);



        ///////// profromas vendas ////////////
        Route::get('ponto/proforma/{id}/pdf', [AgroController::class, 'gerarProforma']);

   

    
    
    

    




  


