<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperController;
use App\Http\Controllers\OrganizacaoController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\CoordenadorController;
use App\Http\Controllers\ChefeController;
use App\Http\Controllers\PrestadorController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
  return view('welcome');
});

Route::get('/reuniao', function () {
  return view('reuniao');
});
Route::post('/login_reuniao', [DashboardController::class, 'index_reuniao'])->name('login_reuniao');
Route::post('/meeting/enviar-codigo', [DashboardController::class, 'enviarCodigo'])->name('meeting.enviar.codigo');
Route::post('/redefinir', [DashboardController::class, 'redefinir'])->name('redefinir');
Route::post('/redefinir/code', [DashboardController::class, 'code'])->name('redefinir.code');
Route::get('/forget', [DashboardController::class, 'forget'])->name('welcome.forget');
Route::post('/forget', [DashboardController::class, 'forgered'])->name('welcome.forget');
Route::post('/redefinir/forget', [DashboardController::class, 'redefinition'])->name('welcome.forget.redefinir');







Route::group(['middleware' => ['auth']], function () {

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/dashboard/perfil', [DashboardController::class, 'perfil'])->name('perfil');
  Route::post('/dashboard/update_info', [DashboardController::class, 'update'])->name('update_info');
  Route::post('/dashboard/signature', [DashboardController::class, 'signature'])->name('signature');
  Route::get('/preview-justificativo/{filename}', [CoordenadorController::class, 'preview_justificativo'])->name('justificativo.preview');
  Route::post('/dashboard/agregados', [DashboardController::class, 'agregado'])->name('agregados');
  Route::post('/dashboard/clinicos', [DashboardController::class, 'clinico'])->name('clinico.add');
  Route::post('/dashboard/baixa', [DashboardController::class, 'baixa'])->name('baixa');
  Route::post('/dashboard/baixa/delete', [DashboardController::class, 'baixa_update'])->name('baixa.delete');
  Route::post('/dashboard/baixa/edit', [DashboardController::class, 'baixa_update'])->name('baixa.edit');
  Route::get('/preview-guia/{filename}', [DashboardController::class, 'preview'])->name('guia.preview');
  Route::get('/dashboard/recibos/salario', [DashboardController::class, 'recibo'])->name('recibo.all');
  Route::post('/dashboard/recibo/sending', [DashboardController::class, 'recibo_send'])->name('recibo.add');
  Route::post('/dashboard/recibo/editing', [DashboardController::class, 'recibo_edit'])->name('recibo.edit');
  Route::get('/preview-recibo/{filename}', [DashboardController::class, 'recibo_preview'])->name('recibo.preview');
  Route::post('/sign-recibo/mensal', [DashboardController::class, 'sign_recibo'])->name('recibo.sign');
  Route::get('/dashboard/recibos/processar/{month?}/{year?}', [DashboardController::class, 'processar'])->name('processar.recibos');
  Route::get('/dashboard/capital/ferias/{ano}', [DashboardController::class, 'ferias'])->name('capital.ferias');
  Route::post('/dashboard/capital/parecer', [DashboardController::class, 'capital_parecer'])->name('capital.parecer');
  /////////////////////

  ///////////////////////////////////////////////


  Route::post('/dashboard/guia/elaborar/pedido/capital', [DashboardController::class, 'elaborar_pedido'])->name('guias.elaborar.pedido');

  Route::get('/dashboard/guia/aprovadas/apoio', [DashboardController::class, 'guias_aprovadas'])->name('guias_aprovadas');
  Route::post('/dashboard/guia/envia/apoio', [DashboardController::class, 'enviar'])->name('super.enviar');
  //////////////////////////////////////////////////////
  Route::get('/dashboard/faltas/capital/{ano?}', [DashboardController::class, 'faltas'])->name('faltas.capital');

  /////////////////////////////////////////////////////////////////////////////////////////////
  Route::get('/dashboard/processos', [DashboardController::class, 'processos'])->name('processos');
  Route::post('/dashboard/processos/add', [DashboardController::class, 'processo_add'])->name('processo.add');
  Route::get('/dashboard/processos/todos', [DashboardController::class, 'processos_todos'])->name('processos.todos');
  Route::post('/dashboard/processos/verificar', [DashboardController::class, 'processos_verificar'])->name('processo.verificado');
  Route::post('/dashboard/processos/publicar', [DashboardController::class, 'processos_publicar'])->name('processo.publicado');

  Route::get('/dashboard/processos/todos', [DashboardController::class, 'processos_todos'])->name('processos.todos');
  Route::post('/dashboard/processos/todos/resultados', [DashboardController::class, 'processos_todos'])->name('processos.todos.procurados');

  ///////////////////////////////// SOLICITAÇOES DE TRANSPORTES ////////////////////////////////////////////////////////
  Route::get('/dashboard/transportes', [DashboardController::class, 'transportes'])->name('transportes');
  Route::post('/dashboard/transportes/add', [DashboardController::class, 'transportes_add'])->name('transporte.add');
  Route::post('/dashboard/transportes/edit', [DashboardController::class, 'transportes_edit'])->name('transporte.edit');
  Route::post('/dashboard/transportes/etinerario/delete', [DashboardController::class, 'etinerario_update'])->name('transporte.etinerario.delete');
  Route::post('/dashboard/transportes/etinerario/add', [DashboardController::class, 'etinerario_update'])->name('transporte.etinerario.add');
  Route::post('/dashboard/transportes/passageiro/delete', [DashboardController::class, 'passageiro_update'])->name('transporte.passageiro.delete');
  Route::post('/dashboard/transportes/passageiro/add', [DashboardController::class, 'passageiro_update'])->name('transporte.passageiro.add');

  // Add this to your routes/web.php
  Route::post('/validate-emails', [DashboardController::class, 'valid_email'])->name('valid.email');

  //////////////////// transportes /////////////////////////////////////
  Route::get('/dashboard/veiculos', [DashboardController::class, 'veiculos'])->name('veiculos');

  Route::post('/dashboard/adicionar/veiculo', [DashboardController::class, 'add_veiculo'])->name('add.veiculo');
  Route::post('/dashboard/editando/veiculo', [DashboardController::class, 'edit_veiculo'])->name('edit.veiculo');
  Route::post('/dashboard/delete/veiculo', [DashboardController::class, 'delete_veiculo'])->name('delete.veiculo');

  /////////////////////// pedidos de transportes logistica ////////////////
  Route::get('/dashboard/pedidos/{month}', [DashboardController::class, 'pedidos'])->name('pedidos');
  Route::post('/dashboard/transporte/action', [DashboardController::class, 'transporteAction'])->name('trasnporte_action');



  ///////////////////////// Meritos //////////////////////////////////////
  Route::get('/dashboard/meritos/{month}', [DashboardController::class, 'meritos'])->name('meritos');
  Route::post('/dashboard/requisicaos/edit', [DashboardController::class, 'requisicao_edit'])->name('edit.requisicao');
  Route::post('/dashboard/requisicaos/add', [DashboardController::class, 'requisicao'])->name('add.requisicao');
  Route::post('/dashboard/requisicaos/delete', [DashboardController::class, 'requisicao_delete'])->name('delete.requisicao');
  Route::post('/dashboard/requisicaos/add_produto', [DashboardController::class, 'requisicao_produto'])->name('add.requisicao.produto');
  Route::get('/fetch-demanda-info/{demandaId}', [DashboardController::class, 'requisicao_fetch']);
  Route::post('/dashboard/requisicao/update/produto', [DashboardController::class, 'requisicao_produto_update'])->name('update.requisicao.produto');


  ////////////////////////////////////////////// logistica meritos /////////////////////////////////////////////////////
  Route::get('/dashboard/logistica/meritos/{month}', [DashboardController::class, 'compras'])->name('logistica.compras');
  Route::post('/dashboard/meritos/action/logistica', [DashboardController::class, 'merito_action'])->name('logistica.action.requisicao');

  ////// ////////////////////////// financas meritos ////////////////////////////////////////////////////////
  Route::get('/dashboard/financas/meritos/{month}', [DashboardController::class, 'compras_financas'])->name('financas.compras');
  Route::post('/dashboard/meritos/action/financas', [DashboardController::class, 'merito_pagamentos'])->name('requisicao.pagamento');



  //////////////////////////////////////////////////todos envio de recibos de pagamento //////////////////
  Route::post('/dashboard/meritos/action/recibo', [DashboardController::class, 'merito_recibo'])->name('requisicao.recibo');

  ////////////////////////////////////////////////// documentos ////////////////////////////////////////////
  Route::get('/dashboard/documentos_all', [DashboardController::class, 'documentos'])->name('documentos_all');



  ///////////////////////////////////////////////////// rotas para interinar chefias ////////////////////////////////////
  Route::get('/dashboard/interinar/chefia', [DashboardController::class, 'interinar_chefia'])->name('interinar.chefia');















  /////////////////////////////////////////////// REEMBOLSO /////////////////////////////////////////////
  Route::get('/dashboard/refund/{month}', [DashboardController::class, 'refund'])->name('refund');


  /////////////////////////////////////////////// MEETING /////////////////////////////////////////////
  Route::get('/dashboard/meeting/{month}', [DashboardController::class, 'meeting'])->name('meeting');
  Route::post('/dashboard/meeting/add', [DashboardController::class, 'meeting_add'])->name('meeting.add');
  Route::get('/dashboard/meeting/delete/{reuniao}', [DashboardController::class, 'meeting_delete'])->name('meeting.delete');
  Route::get('/dashboard/meeting/lista/{reuniao}', [DashboardController::class, 'meeting_lista'])->name('meeting.lista');
  Route::post('/dashboard/meeting/lista/update', [DashboardController::class, 'meeting_lista_update'])->name('meeting.lista.update');
  Route::post('/dashboard/meeting/update', [DashboardController::class, 'meeting_update'])->name('meeting.update');
  Route::get('/dashboard/meeting/lista/gerar/{reuniao}', [DashboardController::class, 'elaborar_lista'])->name('meeting.lista.gerar');
  Route::post('/dashboard/convidado/add', [DashboardController::class, 'convidado_add'])->name('add.convidado');
  Route::get('/dashboard/meeting/anexos/{reuniao}', [DashboardController::class, 'meeting_anexos'])->name('meeting.anexos');
  Route::post('/dashboard/meeting/add/anexo', [DashboardController::class, 'meeting_anexo_add'])->name('add.meetin.anexo');
  Route::get('/dashboard/salas', [DashboardController::class, 'dashboard'])->name('salas.dashboard');
  Route::post('/dashboard/salas/store', [DashboardController::class, 'salas_store'])->name('salas.store');
  Route::delete('/dashboard/salas/{id}', [DashboardController::class, 'salas_destroy'])->name('salas.destroy');
  Route::get('/dashboard/meeting/{id}/edit', [DashboardController::class, 'meeting_edit'])->name('meeting.edit');
  Route::get('/dashboard/meeting/{id}/participantes', [DashboardController::class, 'addParticipante'])->name('participante.add');
  Route::post('/dashboard/meeting/{id}/store-participantes', [DashboardController::class, 'storeParticipantes'])->name('meeting.storeParticipantes');
  Route::get('/dashboard/{id}/add-participante', [DashboardController::class, 'addParticipante'])->name('reunioes.addParticipante');
  Route::post('/dashboard/meeting/verificar-codigo', [DashboardController::class, 'verificarCodigo'])->name('meeting.verificarCodigo');
  Route::post('/dashboard/meeting/update-participantes', [DashboardController::class, 'updateParticipantes'])->name('participante.update');
  Route::get('dashboard//meeting/salas/{id}/detalhe', [DashboardController::class, 'detalhe'])->name('detalhe');




  Route::get('/dashboard/salas}', [DashboardController::class, 'salas'])->name('salas.list');







  ////////////////////////////////////////////////// NOVA LOGICA GUIAS MÉDICAS //////////////////////////////////
  Route::get('/dashboard/guias', [DashboardController::class, 'guias'])->name('guias');
  Route::get('/dashboard/guia/capital', [DashboardController::class, 'guias_novas'])->name('guias_novas');
  Route::post('/dashboard/guia/elaborar/capital', [DashboardController::class, 'elaborar'])->name('guias.elaborar');
  Route::get('/dashboard/guia/enviar/apoio', [DashboardController::class, 'guias_elaboradas'])->name('guias_elaboradas');





  //////////////////////////////////////////////////////// NOVA LOGICA FÉRIAS /////////////////////////////////////////////////
  Route::post('/dashboard/ferias_todos', [DashboardController::class, 'ferias_todos'])->name('ferias_todos');
  Route::get('/dashboard/ferias', [DashboardController::class, 'vacations'])->name('vacations');
  Route::post('/dashboard/editing/ferias', [DashboardController::class, 'edit_ferias'])->name('edit.ferias');
  Route::get('/dashboard/delete/ferias/{feria}', [DashboardController::class, 'delete_ferias'])->name('delete.ferias');
  Route::post('/dashboard/vacations/parecer', [DashboardController::class, 'aprovar_feiras'])->name('vacation.parecer');












  ///////////////////////////////////////// NOVA LOGICA DE JUSTIFICAÇOES ////////////////////////////////////////////////////
  Route::get('/dashboard/faltas/todos/{ano}', [DashboardController::class, 'faltas_todos'])->name('faltas.nova');








  ///////////////////////////////////////////////////// minimos ///////////////////////////////////////////////////////////// 
  Route::get('/dashboard/estrategias', [DashboardController::class, 'estrategias'])->name('estrategias');
  Route::post('/dashboard/add_tarefa_atraso', [SuperController::class, 'add_tarefa_atraso'])->name('add_tarefa_atraso');
});


//ROTAS DO SUPERVISOR
Route::group(['middleware' => ['auth', 'role:supervisor']], function () {
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');
  /* rota para adicionar nova estrategia para o trimestre */
  Route::post('/dashboard/add_estrategia', [SuperController::class, 'add_estrategia'])->name('add_estrategia');


  /* rota para editar ou eliminar estrategia para o trimestre */
  Route::post('/dashboard/update_estrategia', [SuperController::class, 'update_estrategia'])->name('update_estrategia');

  /* rota para adicionar novo aspecto comportamental */
  Route::post('/dashboard/add_aspecto', [SuperController::class, 'add_aspecto'])->name('add_aspecto');

  /* rota para eliminar aspecto comportamental */
  Route::post('/dashboard/delete_aspecto', [SuperController::class, 'delete_aspecto'])->name('delete_aspecto');

  /* rota para atualizar percentagens */
  Route::post('/dashboard/add_percentagem', [SuperController::class, 'add_percentagem'])->name('add_percentagem');

  /* rota de lista de todos colaboradores */

  Route::get('/dashboard/colaboradores', [SuperController::class, 'colaboradores'])->name('colaboradores');

  /* rota para supervisor adicionar colaboradores */
  Route::post('/dashboard/add_colaborador', [SuperController::class, 'add_colaborador'])->name('add_colaborador');

  /* rota para eliminar ou actualizar colaborador */
  Route::post('/dashboard/update_colaborador', [SuperController::class, 'update_colaborador'])->name('update_colaborador');

  /* organização: departamentos, direções, coordenadores e chefes */
  Route::get('/dashboard/departamentos', [OrganizacaoController::class, 'departamentos'])->name('departamentos');

  Route::get('/dashboard/direccoes', [OrganizacaoController::class, 'direccoes'])->name('direccoes');

  Route::post('/dashboard/add_departamento', [OrganizacaoController::class, 'add_departamento'])->name('add_departamento');

  Route::post('/dashboard/update_departamento', [OrganizacaoController::class, 'update_departamento'])->name('update_departamento');

  Route::post('/dashboard/add_direccao', [OrganizacaoController::class, 'add_direccao'])->name('add_direccao');

  Route::post('/dashboard/update_direccao', [OrganizacaoController::class, 'update_direccao'])->name('update_direccao');

  Route::post('/dashboard/agregar_colaborador', [OrganizacaoController::class, 'agregar_colaborador'])->name('agregar_colaborador');
  
  Route::post('/dashboard/departamento/coordenador', [OrganizacaoController::class, 'definir_coordenador'])->name('definir_coordenador');
 
  /* rota para criar novo trimestre */
  Route::post('/dashboard/add_trimestre', [SuperController::class, 'add_trimestre'])->name('add_trimestre');


  /* rota para actualizar o password */

  Route::post('/dashboard/update_pass', [SuperController::class, 'update_pass'])->name('update_pass');


  /* rota geral atender avaliações */
  Route::get('/dashboard/geral_directores', [SuperController::class, 'director'])->name('geral.director');
  Route::get('/dashboard/geral_chefes', [SuperController::class, 'chefe'])->name('geral.chefe');
  Route::get('/dashboard/geral_coordenadores', [SuperController::class, 'coordenador'])->name('geral.coordenador');
  Route::get('/dashboard/geral_tecnicos/{trimestre}', [SuperController::class, 'tecnico'])->name('geral.tecnicos');
  Route::post('/dashboard/geral_tecnicos/{trimestre}', [SuperController::class, 'tecnico'])->name('geral.tecnicoss');

  // Route::post('/dashboard/gerall_tecnicos', [SuperController ::class, 'tecnico'])->name('gerall.tecnico');
  Route::get('/dashboard/balanco/trimestral/{trimestre}', [SuperController::class, 'balanco_mensal'])->name('balanco.mensal');
  Route::get('/dashboard/balanco/objectivos/trimestral/{trimestre}', [SuperController::class, 'balanco_mensal_geral'])->name('balanco.mensal.geral');
  Route::get('/dashboard/balanco/trimestral/{trimestre}/colaborador/{colaborador}', [SuperController::class, 'resumo_mensal'])->name('resumo.mensal');



  Route::get('/dashboard/rel/{trimestre}', [SuperController::class, 'rel'])->name('super.rel');
  Route::post('/dashboard/relatorio_super', [SuperController::class, 'relatorio'])->name('super.relatorio');
  Route::post('/dashboard/rever_super', [SuperController::class, 'rever'])->name('super.rever');
  Route::post('/dashboard/ajuste_super', [SuperController::class, 'ajuste'])->name('supervisor.ajuste');

  Route::get('/dashboard/ferias_rh', [SuperController::class, 'ferias'])->name('rh.ferias');
  Route::post('/dashboard/parecer_rh', [SuperController::class, 'parecer'])->name('rh.parecer');
  Route::get('/dashboard/recibos', [SuperController::class, 'recibo'])->name('recibo');
  Route::post('/dashboard/recibo/mes', [SuperController::class, 'recibo'])->name('recibo.mes');
  Route::post('/dashboard/recibo/ano', [SuperController::class, 'recibo'])->name('recibo.ano');
  Route::post('/dashboard/recibo/send', [SuperController::class, 'recibo_send'])->name('recibo.send');
  Route::get('/dashboard/faltas', [SuperController::class, 'faltas'])->name('faltas.super');
  Route::post('/dashboard/justifica', [SuperController::class, 'justifica'])->name('super.justifica');
  Route::get('/dashboard/remanescente', [SuperController::class, 'remanescente'])->name('super.remanescente');
  Route::get('/dashboard/reset', [SuperController::class, 'reset'])->name('super.reset');
  Route::get('/dashboard/guia/aprovadas/super', [SuperController::class, 'guias_aprovadas'])->name('super.guias_aprovadas');
  Route::post('/dashboard/guia/elaborar/super', [SuperController::class, 'elaborar'])->name('super.guias.elaborar');
  Route::get('/dashboard/guia/enviar/super', [SuperController::class, 'guias_enviados'])->name('super.guias_enviadas');
  Route::post('/dashboard/guia/envia/super', [SuperController::class, 'enviar'])->name('super.enviar');

  Route::post('/dashboard/resolve', [SuperController::class, 'resolve'])->name('resolve.tecnico');
  Route::post('/dashboard/resolve/update', [SuperController::class, 'resolve_update'])->name('update_resolve');
  Route::get('/dashboard/t/enviar/super', [SuperController::class, 'duplicarTrimestreAnterior'])->name('super.objectivos');


 

  Route::get('/dashboard/desactivar/{colaborador}', [SuperController::class, 'desactivar_tecnico'])->name('dashboard.desactivar');
  Route::get('/dashboard/activar/{colaborador}', [SuperController::class, 'activar_tecnico'])->name('dashboard.activar');
  Route::post('/dashboard/desactivar/chefias', [SuperController::class, 'desactivar_chefia'])->name('desactivar.chefia');

  //////////////////////////////// INTERINAR FUNÇOES ///////////////////////////////////
  Route::get('/dashboard/interinar', [SuperController::class, 'interinar'])->name('interinar');
  Route::post('/dashboard/add/interino', [SuperController::class, 'interino'])->name('add.interino');
  Route::post('/dashboard/edit/interino', [SuperController::class, 'interino_edit'])->name('edit.interino');




  ////////////////////////////////////////////////////// OBJ AUTO //////////////////////////////////// 
  Route::get('/dashboard/auto/obj/{trimestre}', [SuperController::class, 'preencherObjectivosAutomaticamente'])->name('obj.automatico');
  
});

//ROTAS DO DIRECTOR
Route::group(['middleware' => ['auth', 'role:director']], function () {
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');

  /* rota para adicionar novo objectivo para o trimestre */
  Route::post('/dashboard/add_objectivo', [DirectorController::class, 'add_objectivo'])->name('add_objectivo');

  /* rota para adicionar novo objectivo para o trimestre */
  Route::post('/dashboard/add_objectivo_dir', [DirectorController::class, 'add_objectivo_dir'])->name('add_objectivo_dir');


  /* rota para editar objectivo */
  Route::post('/dashboard/update_objectivo', [DirectorController::class, 'update_objectivo'])->name('update_objectivo');

  /* rota que mostra detalhes do objectivo */
  Route::post('/dashboard/detail_objectivo', [DirectorController::class, 'detail_objectivo'])->name('detail_objectivo');

  /* rota que adiciona objectivos ao colaborador */
  Route::post('/dashboard/grep_colaborador', [DirectorController::class, 'grep_colaborador'])->name('grep_colaborador');

  /* rota que elimina objectivo ao colaborador */
  Route::post('/dashboard/delete_objecto', [DirectorController::class, 'delete_objecto'])->name('delete_objecto');

  /* rota de acesso para os departamentos */
  Route::get('/dashboard/director_departamentos', [DirectorController::class, 'director_departamentos'])->name('director_departamentos');

  /* rota de acesso para os colaboradores */
  Route::get('/dashboard/director_colaboradores', [DirectorController::class, 'director_colaboradores'])->name('director_colaboradores');

  /* rota de acesso para tarefas dos colaboradores */
  Route::get('/dashboard/director_tarefas', [DirectorController::class, 'director_tarefas'])->name('director_tarefas');

  /* rota de acesso para os objectivos da direccao */
  Route::post('/dashboard/director_objectivos', [DirectorController::class, 'director_objectivos'])->name('director_objectivos');
  Route::get('/dashboard/director_objectivoss', [DirectorController::class, 'director_objectivos'])->name('director_objectivoss');

  /* rota para baixar pdf dos objectivos*/
  Route::get('/dashboard/relatorio_objectivo', [DirectorController::class, 'relatorio_objectivo'])->name('relatorio_objectivo');

  /* rota para avaliar colaboradores e coordenadores */
  Route::get('/dashboard/avaliacao_director', [DirectorController::class, 'avaliacao'])->name('avaliacao_director');
  Route::post('/dashboard/avaliacao_directorr', [DirectorController::class, 'avaliacao'])->name('avaliacao_directorr');

  Route::post('/dashboard/revisao_director', [DirectorController::class, 'revisao'])->name('revisao_director');

  Route::post('/dashboard/task_update_director', [DirectorController::class, 'task_update'])->name('task_update_director');

  Route::post('/dashboard/avaliar_director', [DirectorController::class, 'avaliar_director'])->name('avaliar_director');
  Route::post('/dashboard/envio_director', [DirectorController::class, 'envio_director'])->name('envio_director');
  Route::post('/dashboard/relatorio_obj', [DirectorController::class, 'relatorio_obj'])->name('relatorio_obj');
  Route::post('/dashboard/personal_report', [DirectorController::class, 'personal_report'])->name('personal_report');
  Route::post('/dashboard/rever_prova', [DirectorController::class, 'rever_prova'])->name('rever_prova');
  Route::post('/dashboard/transferir_objectivo_dir', [DirectorController::class, 'transferir_objectivo_dir'])->name('transferir_objectivo_dir');

  /* objectivos correntes */
  Route::get('/dashboard/director_corrente', [DirectorController::class, 'corrente'])->name('director_corrente');

  /* rota para adicionar tarefas ao colaborador */

  /* rota para estrategis*/



  /* rota pdf only */
  Route::post('/dashboard/pdf', [DirectorController::class, 'pdf'])->name('pdf');

  Route::post('/dashboard/relatorio_director', [DirectorController::class, 'relatorio'])->name('director.relatorio');

  Route::post('/dashboard/rever_avaliacao_director', [DirectorController::class, 'rever_avaliacao'])->name('director.reavalia');

  Route::get('/dashboard/solicitacao_director', [DirectorController::class, 'solicitacao'])->name('director.solicitacao');
  Route::post('/dashboard/solicitacao_director', [DirectorController::class, 'solicitacao'])->name('director.solicitacaos');

  Route::post('/dashboard/director_parecer', [DirectorController::class, 'parecer'])->name('director.parecer');
  Route::get('/dashboard/director_todos', [DirectorController::class, 'todos'])->name('director.todos');
  Route::post('/dashboard/director_todos', [DirectorController::class, 'todos'])->name('director.todoss');
  Route::post('/dashboard/director_geral', [DirectorController::class, 'geral'])->name('geral.parecer');
  Route::get('/dashboard/ferias_director', [DirectorController::class, 'ferias'])->name('director.ferias');
  Route::post('/dashboard/director/solicita', [DirectorController::class, 'solicita'])->name('director_solicita');
  Route::get('/dashboard/recibos/directo', [DirectorController::class, 'recibo'])->name('recibo.director');
  Route::get('/prevew-pdf/{filename}', [DirectorController::class, 'preview'])->name('pdf.prevew');
  Route::get('/sign-pdff/{filename}', [DirectorController::class, 'sign'])->name('pdf.signe');
  /* menus faltas */

  Route::get('/dashboard/faltas/director', [DirectorController::class, 'falta'])->name('falta.director');
  Route::post('/dashboard/justifica/director', [DirectorController::class, 'justificar'])->name('director.justifica');
  Route::post('/dashboard/justificas/director', [DirectorController::class, 'falta_delete'])->name('director.justifica.delete');
  Route::post('/dashboard/justifica/edit/director', [DirectorController::class, 'falta_edit'])->name('director.justifica.editar');
  Route::post('/dashboard/justifica/anexo/director', [DirectorController::class, 'anexo'])->name('director.justifica.anexo');
  Route::post('/dashboard/justifica/anexo/delete/director', [DirectorController::class, 'anexo_delete'])->name('director.justifica.anexo.delete');
  Route::get('/preview-anexxo/{filename}', [DirectorController::class, 'preview_anexo'])->name('anexo.preview.director');

  /**fim faltas */


  Route::get('/dashboard/justificativos/director', [DirectorController::class, 'justificativos'])->name('director.justificativos');
  Route::post('/dashboard/justificativos/visar/director', [DirectorController::class, 'visar'])->name('director.visar.justificativo');
  Route::get('/dashboard/baixa/super', [DirectorController::class, 'baixa'])->name('director.baixa');
  Route::get('/dashboard/baixa/aprovados/super', [DirectorController::class, 'baixa_aprovados'])->name('director.baixa_aprovada');
  Route::post('/dashboard/baixa/assinado/super', [DirectorController::class, 'baixa_assinado'])->name('baixa.assinado');
  /////////////////////////////////////////// processos ////////////////////////////////////////////////////
  Route::get('/dashboard/processos/direccao', [DirectorController::class, 'processos_direccao'])->name('processos.direccao');
  Route::get('/dashboard/processos/peloro', [DirectorController::class, 'processos_peloro'])->name('processos.peloro');
  Route::post('/dashboard/processos/elaborar', [DirectorController::class, 'processos_elaborar'])->name('processo.elaborado');
  Route::post('/dashboard/processos/peloro/aprovado', [DirectorController::class, 'processos_peloro_aprovar'])->name('processo.peloro.aprovar');

  ///////////////////////// solicitações de transpoprte /////////////////////
  Route::get('/dashboard/pedido/{month}', [DirectorController::class, 'pedidos'])->name('pedido');
  Route::post('/dashboard/transporte/action/director', [DirectorController::class, 'transporteAction'])->name('trasnporte_action_director');


  ///////////////////////// Meritos //////////////////////////////////////
  Route::get('/dashboard/meritos/director/{month}', [DirectorController::class, 'meritos'])->name('director.meritos');
  Route::post('/dashboard/meritos/action/director', [DirectorController::class, 'merito_action'])->name('director.action.requisicao');

  Route::post('/dashboard/meritos/action/pelorio', [DirectorController::class, 'pelorio_action'])->name('pelorio.action.requisicao');

  /////////////////////////////////////// rota para avaliar o director ////////////////////////////
  Route::get('/dashboard/director/all_tasks', [DirectorController::class, 'director_tasks'])->name('director_tasks');
  /* rota para preparar e enviar prova para o CEO/CTO */
  Route::post('/dashboard/enviar_prova/director', [DirectorController::class, 'enviar_prova_director'])->name('enviar_prova_director');
  Route::post('/dashboard/add_tarefa_director', [DirectorController::class, 'add_tarefa'])->name('add_tarefa_director');
  Route::post('/dashboard/add_tarefa_director/mine', [DirectorController::class, 'add_tarefa_mine'])->name('add_tarefa_director_mine');
  Route::post('/dashboard/delete_evidencia/director', [DirectorController::class, 'delete_evidencia_director'])->name('delete_evidencia_director');
  Route::post('/dashboard/update_tarefa/dir', [DirectorController::class, 'update_tarefa_dir'])->name('update_tarefa_dir');
  Route::post('/dashboard/delete_tarefa/dir', [DirectorController::class, 'delete_tarefa_dir'])->name('delete_tarefa_dir');

  Route::post('/dashboard/director_avaliacaos', [DirectorController::class, 'director_avaliacao'])->name('director_avaliacaos');
  Route::get('/dashboard/director_avaliacao', [DirectorController::class, 'director_avaliacao'])->name('director_avaliacao');
  Route::get('/dashboard/kpi/meus', [DirectorController::class, 'kpi'])->name('kpi.meus');
});

//ROTAS DO TECNICO
Route::group(['middleware' => ['auth', 'role:tecnico']], function () {
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');
  /* rota para acessar objectivos/tarefas do tecnico */
  Route::get('/dashboard/tecnico_tarefas', [TecnicoController::class, 'tecnico_tarefas'])->name('tecnico_tarefas');

  /* rota para adicionar tarefas ao colaborador */
  Route::post('/dashboard/add_tarefa', [TecnicoController::class, 'add_tarefa'])->name('add_tarefa');

  /* rota para ajustar tarefa */
  Route::post('/dashboard/ajustar_tarefa', [TecnicoController::class, 'ajustar_tarefa'])->name('ajustar_tarefa');

  /* rota para actualizar tarefa */
  Route::post('/dashboard/update_tarefa', [TecnicoController::class, 'update_tarefa'])->name('update_tarefa');


  /* rota para deletar evidencia da tarefa */
  Route::post('/dashboard/delete_evidencia', [TecnicoController::class, 'delete_evidencia'])->name('delete_evidencia');

  /* rota para preparar e enviar prova para o coordenador */
  Route::post('/dashboard/enviar_prova', [TecnicoController::class, 'enviar_prova'])->name('enviar_prova');


  /* rota para eliminar tarefa */
  Route::post('/dashboard/delete_tarefa', [TecnicoController::class, 'delete_tarefa'])->name('delete_tarefa');


  /* rota para ver resumo de avaliações*/
  Route::post('/dashboard/tecnico_avaliacaos', [TecnicoController::class, 'tecnico_avaliacao'])->name('tecnico_avaliacaos');

  Route::get('/dashboard/tecnico_avaliacao', [TecnicoController::class, 'tecnico_avaliacao'])->name('tecnico_avaliacao');

  /* rota pdf only */
  Route::post('/dashboard/pdf_tecnico', [TecnicoController::class, 'pdf'])->name('pdf_tecnico');


  Route::post('/dashboard/tecnico_feedbacks', [TecnicoController::class, 'feedback'])->name('add_feedback');

  Route::post('/dashboard/relatorio_tecnico', [TecnicoController::class, 'relatorio'])->name('tecnico.relatorio');

  Route::get('/dashboard/ferias_tecnico', [TecnicoController::class, 'ferias'])->name('tecnico.ferias');

  Route::post('/dashboard/solicita', [TecnicoController::class, 'solicita'])->name('tecnico_solicita');
  Route::get('/dashboard/recibos/tecnico', [TecnicoController::class, 'recibo'])->name('recibo.tecnico');
  Route::get('/preview-pdf/{filename}', [TecnicoController::class, 'preview'])->name('pdf.preview');
  Route::get('/sign-pdf/{filename}', [TecnicoController::class, 'sign'])->name('pdf.sign');
  Route::get('/dashboard/faltas/tecnico', [TecnicoController::class, 'falta'])->name('falta.tecnico');
  Route::post('/dashboard/justifica/tecnico', [TecnicoController::class, 'justificar'])->name('tecnico.justifica');
  Route::post('/dashboard/justificas/tecnico', [TecnicoController::class, 'falta_delete'])->name('tecnico.justifica.delete');
  Route::post('/dashboard/justifica/edit/tecnico', [TecnicoController::class, 'falta_edit'])->name('tecnico.justifica.editar');
  Route::post('/dashboard/justifica/anexo/tecnico', [TecnicoController::class, 'anexo'])->name('tecnico.justifica.anexo');
  Route::post('/dashboard/justifica/anexo/delete/tecnico', [TecnicoController::class, 'anexo_delete'])->name('tecnico.justifica.anexo.delete');
  Route::get('/preview-anexo/{filename}', [TecnicoController::class, 'preview_anexo'])->name('anexo.preview');
});

//ROTAS DO COORDENADOR
Route::group(['middleware' => ['auth', 'role:coordenador']], function () {
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');
  /* rota para acessar objectivos/tarefas do coordenador */
  Route::get('/dashboard/tarefas_coordenador', [CoordenadorController::class, 'tarefas_coordenador'])->name('tarefas_coordenador');

  /* rota para adicionar tarefas ao colaborador */
  Route::post('/dashboard/add_tarefa_coordenador', [CoordenadorController::class, 'add_tarefa_coordenador'])->name('add_tarefa_coordenador');

  /* rota para ajustar tarefa */
  Route::post('/dashboard/ajustar_tarefa_coordenador', [CoordenadorController::class, 'ajustar_tarefa_coordenador'])->name('ajustar_tarefa_coordenador');

  /* rota para actualizar tarefa */
  Route::post('/dashboard/update_tarefa_coordenador', [CoordenadorController::class, 'update_tarefa_coordenador'])->name('update_tarefa_coordenador');


  /* rota para deletar evidencia da tarefa */
  Route::post('/dashboard/delete_evidencia_coordenador', [CoordenadorController::class, 'delete_evidencia_coordenador'])->name('delete_evidencia_coordenador');

  /* rota para preparar e enviar prova para o coordenador */
  Route::post('/dashboard/enviar_prova_coordenador', [CoordenadorController::class, 'enviar_prova_coordenador'])->name('enviar_prova_coordenador');

  Route::post('/dashboard/avaliacao_coordenadorr', [CoordenadorController::class, 'avaliacao'])->name('avaliacao_coordenadorr');
  Route::get('/dashboard/avaliacao_coordenador', [CoordenadorController::class, 'avaliacao'])->name('avaliacao_coordenador');

  Route::post('/dashboard/revisao_coordenador', [CoordenadorController::class, 'revisao'])->name('revisao_coordenador');

  Route::post('/dashboard/task_update_coordenador', [CoordenadorController::class, 'task_update'])->name('task_update_coordenador');

  Route::post('/dashboard/avaliar_coordenador', [CoordenadorController::class, 'avaliar_coordenador'])->name('avaliar_coordenador');
  Route::post('/dashboard/envio_coordenador', [CoordenadorController::class, 'envio_coordenador'])->name('envio_coordenador');

  /* deletando tarefa do coordenador */
  Route::post('/dashboard/delete_tarefa_coordenador', [CoordenadorController::class, 'delete_tarefa_coordenador'])->name('delete_tarefa_coordenador');

  /* resultados do coordenador */
  Route::get('/dashboard/resultados', [CoordenadorController::class, 'meu_resultado'])->name('resultados_coordenador');
  Route::post('/dashboard/resultadoss', [CoordenadorController::class, 'meu_resultado'])->name('coordenador_resultados');

  /* rota pdf only */
  Route::post('/dashboard/pdff', [CoordenadorController::class, 'pdf'])->name('pdff');


  Route::post('/dashboard/relatorio_coordenador', [CoordenadorController::class, 'relatorio'])->name('coordenador.relatorio');

  Route::post('/dashboard/rever_prova_coordenador', [CoordenadorController::class, 'rever_prova'])->name('rever_prova_coordenador');

  Route::post('/dashboard/rever_avaliacao_coordenador', [CoordenadorController::class, 'rever_avaliacao'])->name('coordenador.reavalia');

  Route::post('/dashboard/coordenador_feedbacks', [CoordenadorController::class, 'feedback'])->name('coordenador_feedback');
  Route::get('/dashboard/coordenador_solicitacao', [CoordenadorController::class, 'solicitacao'])->name('coordenador.solicitacao');
  Route::post('/dashboard/coordenador_solicitacao', [CoordenadorController::class, 'solicitacao'])->name('coordenador.solicitacaos');
  Route::post('/dashboard/coordenador_parecer', [CoordenadorController::class, 'parecer'])->name('coordenador.parecer');
  Route::get('/dashboard/ferias_coordenador', [CoordenadorController::class, 'ferias'])->name('coordenador.ferias');
  Route::post('/dashboard/coordenador/solicita', [CoordenadorController::class, 'solicita'])->name('coordenador_solicita');
  Route::get('/dashboard/recibos/coordenador', [CoordenadorController::class, 'recibo'])->name('recibo.coordenador');
  Route::get('/preve-pdf/{filename}', [CoordenadorController::class, 'preview'])->name('pdf.preve');
  Route::get('/sig-pdf/{filename}', [CoordenadorController::class, 'sign'])->name('pdf.sig');
  /* menus faltas */

  Route::get('/dashboard/faltas/coordenador', [CoordenadorController::class, 'falta'])->name('falta.coordenador');
  Route::post('/dashboard/justifica/coordenador', [CoordenadorController::class, 'justificar'])->name('coordenador.justifica');
  Route::post('/dashboard/justificas/coordenador', [CoordenadorController::class, 'falta_delete'])->name('coordenador.justifica.delete');
  Route::post('/dashboard/justifica/edit/coordenador', [CoordenadorController::class, 'falta_edit'])->name('coordenador.justifica.editar');
  Route::post('/dashboard/justifica/anexo/coordenador', [CoordenadorController::class, 'anexo'])->name('coordenador.justifica.anexo');
  Route::post('/dashboard/justifica/anexo/delete/coordenador', [CoordenadorController::class, 'anexo_delete'])->name('coordenador.justifica.anexo.delete');
  Route::get('/preview-anexoo/{filename}', [CoordenadorController::class, 'preview_anexo'])->name('anexo.preview.coordenador');

  /**fim faltas */

  Route::get('/dashboard/justificativos/coordenador', [CoordenadorController::class, 'justificativos'])->name('coordenador.justificativos');
  Route::post('/dashboard/justificativos/visar/coordenador', [CoordenadorController::class, 'visar'])->name('coordenador.visar.justificativo');


  Route::get('/dashboard/assinaturas/coordenador', [CoordenadorController::class, 'assinaturas'])->name('geral.assinaturas');
  Route::post('/dashboard/assinaturas/nova/coordenador', [CoordenadorController::class, 'add_signature'])->name('signature.add');
  Route::post('/dashboard/assinaturas/edit/coordenador', [CoordenadorController::class, 'edit_signature'])->name('signature.edit');
  ////////////////////////////////////////
  Route::get('/dashboard/apoio_todos', [CoordenadorController::class, 'todos'])->name('coordenador.todos');
  Route::post('/dashboard/apoio_todos', [CoordenadorController::class, 'todos'])->name('coordenador.todoss');
  Route::post('/dashboard/apoio_geral', [CoordenadorController::class, 'geral'])->name('geral.parecer.apoio');
  Route::get('/dashboard/baixa/apoio', [CoordenadorController::class, 'baixa'])->name('apoio.baixa');
  Route::get('/dashboard/baixa/aprovados/apoio', [CoordenadorController::class, 'baixa_aprovados'])->name('apoio.baixa_aprovada');
  Route::post('/dashboard/baixa/assinado/apoio', [CoordenadorController::class, 'baixa_assinado'])->name('apoio.assinado');
  Route::get('/dashboard/apoio/ferias', [CoordenadorController::class, 'ferias_director'])->name('apoio.ferias');
  Route::post('/dashboard/apoio/parecer', [CoordenadorController::class, 'apoio_parecer'])->name('apoio.parecer');
  Route::get('/dashboard/apoio/extra', [CoordenadorController::class, 'ferias_extra'])->name('apoio.extra.ferias');
  Route::post('/dashboard/apoio/extra/parecer', [CoordenadorController::class, 'parecer_extra'])->name('apoio.extra.parecer');
  ///////////////////////////// guias apoio/////////////////////////////
  Route::get('/dashboard/guia/apoio', [CoordenadorController::class, 'guias_novas'])->name('apoio.guias');
  Route::get('/dashboard/guia/aprovadas/apoio', [CoordenadorController::class, 'guias_aprovadas'])->name('apoio.guias.aprovadas');
  Route::post('/dashboard/guia/elaborar/pedido/apoio', [CoordenadorController::class, 'elaborar_pedido_apoio'])->name('guias.elaborar.apoio');
  ///////////////////////////////////////
  Route::get('/dashboard/documentos', [CoordenadorController::class, 'documentos'])->name('documentos');
  Route::post('/dashboard/processos/publica', [CoordenadorController::class, 'publicar'])->name('processo.publicar');
  ///////////////////////////////////////////// _DOcumentos_ ////////////////////////////



  ////////////////// apoio objectivos /////////////////////////////////
  Route::get('/dashboard/apoio_objectivoss', [CoordenadorController::class, 'apoio_objectivos'])->name('apoio_objectivoss');
  Route::post('/dashboard/apoio_objectivos', [CoordenadorController::class, 'apoio_objectivos'])->name('apoio_objectivos');
  /* rota para adicionar novo objectivo para o trimestre */
  Route::post('/dashboard/add_objectivo/apoio', [CoordenadorController::class, 'add_objectivo'])->name('add_objectivo_apoio');
  Route::post('/dashboard/transferir_objectivo_apoio', [CoordenadorController::class, 'transferir_objectivo'])->name('transferir_objectivo_apoio');
  /* rota para editar objectivo */
  Route::post('/dashboard/update_objectivo/apoio', [CoordenadorController::class, 'update_objectivo'])->name('update_objectivo_apoio');

  /* rota que mostra detalhes do objectivo */
  Route::post('/dashboard/detail_objectivo_apoio', [CoordenadorController::class, 'detail_objectivo'])->name('detail_objectivo_apoio');
  /* rota que adiciona objectivos ao colaborador */
  Route::post('/dashboard/grep_colaborador_apoio', [CoordenadorController::class, 'grep_colaborador'])->name('grep_colaborador_apoio');

  /* rota que elimina objectivo ao colaborador */
  Route::post('/dashboard/delete_objecto/apoio', [CoordenadorController::class, 'delete_objecto'])->name('delete_objecto_apoio');





  ///////////// rota para apoio em objectivos ///////////////////////
  Route::post('/dashboard/apoio_objectivos', [CoordenadorController::class, 'apoio_objectivoss'])->name('apoio_objectivos');
  Route::get('/dashboard/apoio_objectivoss', [CoordenadorController::class, 'apoio_objectivoss'])->name('apoio_objectivoss');
  Route::post('/dashboard/add_objectivo_apoio', [CoordenadorController::class, 'add_objectivo_apoio'])->name('add_objectivo_apoio');
  Route::post('/dashboard/apoio_estrategia', [CoordenadorController::class, 'apoio_estrategia'])->name('apoio_estrategia');
  Route::post('/dashboard/update_objectivo_apoio', [CoordenadorController::class, 'update_objectivo_apoio'])->name('update_objectivo_apoio');
  Route::post('/dashboard/detail_objectivo_apoio', [CoordenadorController::class, 'detail_objectivo_apoio'])->name('detail_objectivo_apoio');
  Route::post('/dashboard/grep_colaborador_ap', [CoordenadorController::class, 'grep_colaborador_ap'])->name('grep_colaborador_ap');
  Route::post('/dashboard/delete_objecto_ap', [CoordenadorController::class, 'delete_objecto_ap'])->name('delete_objecto_ap');
  Route::post('/dashboard/transferir_objectivo_ap', [CoordenadorController::class, 'transferir_objectivo_ap'])->name('transferir_objectivo_ap');


  /////////////////////////// rota de avaliações ////////////////////////////////
  Route::get('/dashboard/avaliacao_apoio', [CoordenadorController::class, 'avaliacao_ap'])->name('avaliacao_ap');
  Route::post('/dashboard/avaliacao_apoio', [CoordenadorController::class, 'avaliacao_ap'])->name('avaliacao_ap');
  Route::post('/dashboard/revisao_apoio', [CoordenadorController::class, 'revisao_ap'])->name('revisao_apoio');
  Route::post('/dashboard/rever_prova_apoio', [CoordenadorController::class, 'rever_prova_ap'])->name('rever_prova_ap');
  Route::post('/dashboard/task_update_apoio', [CoordenadorController::class, 'task_update_ap'])->name('task_update_ap');
  Route::post('/dashboard/avaliar_apoio', [CoordenadorController::class, 'avaliar_apoio'])->name('avaliar_ap');
  Route::post('/dashboard/rever_avaliacao_apoio', [CoordenadorController::class, 'rever_avaliacao_apoio'])->name('apoio.reavalia');



  //////////////////// tarefas e minimos olimpicos ////////////////////// 
  /* rota de acesso para os colaboradores */
  Route::get('/dashboard/gga_colaboradores', [CoordenadorController::class, 'gga_colaboradores'])->name('gga_colaboradores');
  Route::post('/dashboard/gga_tarefas', [CoordenadorController::class, 'gga_tarefa'])->name('add_tarefa_gga');
  Route::post('/dashboard/gga_tarefas_delete', [CoordenadorController::class, 'gga_tarefa_delete'])->name('delete_tarefa_gga');



  Route::get('/dashboard/coordenador_corrente', [CoordenadorController::class, 'corrente'])->name('coordenador_corrente');
  Route::post('/dashboard/coordenador_objectivos', [CoordenadorController::class, 'coordenador_objectivos'])->name('coordenador_objectivos');
  Route::get('/dashboard/coordenador_objectivoss', [CoordenadorController::class, 'coordenador_objectivos'])->name('coordenador_objectivoss');
});

//ROTAS DO CHEFE DE DEPARTAMENTO
Route::group(['middleware' => ['auth', 'role:chefe']], function () {
  Route::get('/dashboard/resultado_chefe', [ChefeController::class, 'resultado'])->name('resultados_chefe');
  Route::post('/dashboard/revisao_chefe', [ChefeController::class, 'revisao'])->name('revisao_chefe');
  Route::post('/dashboard/avaliar_chefe', [ChefeController::class, 'avaliar_chefe'])->name('avaliar_chefe');
  Route::post('/dashboard/task_update_chefe', [ChefeController::class, 'task_update'])->name('task_update_chefe');
  Route::get('/dashboard/tarefas_chefe', [ChefeController::class, 'tarefas_chefe'])->name('tarefas_chefe');
  Route::post('/dashboard/enviar_prova_chefe', [ChefeController::class, 'enviar_prova_chefe'])->name('enviar_prova_chefe');
  Route::post('/dashboard/add_tarefa_chefe', [ChefeController::class, 'add_tarefa_chefe'])->name('add_tarefa_chefe');

  Route::post('/dashboard/update_tarefa_chefe', [ChefeController::class, 'update_tarefa_chefe'])->name('update_tarefa_chefe');

  Route::post('/dashboard/delete_tarefa_chefe', [CoordenadorController::class, 'delete_tarefa_chefe'])->name('delete_tarefa_chefe');

  Route::post('/dashboard/delete_evidencia_chefe', [ChefeController::class, 'delete_evidencia_chefe'])->name('delete_evidencia_chefe');
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');
  /* rota para acessar objectivos/tarefas do chefe */



  /* rota para ajustar tarefa */
  Route::post('/dashboard/ajustar_tarefa_chefe', [ChefeController::class, 'ajustar_tarefa_chefe'])->name('ajustar_tarefa_chefe');

  Route::post('/dashboard/chefe_feedbacks', [ChefeController::class, 'feedback'])->name('chefe_feedback');




  /* rota para deletar evidencia da tarefa */
  Route::post('/dashboard/chefe/solicita', [ChefeController::class, 'solicita'])->name('chefe_solicita');

  ////////////////////////////////
  /* rota para ver resumo de avaliações*/
  Route::post('/dashboard/chefe_avaliacaos', [ChefeController::class, 'chefe_avaliacao'])->name('chefe_avaliacaos');

  Route::get('/dashboard/chefe_avaliacao', [ChefeController::class, 'chefe_avaliacao'])->name('chefe_avaliacao');

  /////////////////////////////////////////////////
  /* rota para avaliar colaboradores e coordenadores */
  Route::get('/dashboard/avaliacao_chefe', [ChefeController::class, 'avaliacao'])->name('avaliacao_chefe');
  Route::post('/dashboard/avaliacao_chefee', [ChefeController::class, 'avaliacao'])->name('avaliacao_chefee');

  ////////////////////////////////////////// ferias chefe de departamento ///////////////////////////
  Route::get('/dashboard/ferias_chefe', [ChefeController::class, 'ferias'])->name('chefe.ferias');
  Route::get('/dashboard/chefe_solicitacao', [ChefeController::class, 'solicitacao'])->name('chefe.solicitacao');
  Route::post('/dashboard/chefe_solicitacao', [ChefeController::class, 'solicitacao'])->name('chefe.solicitacaos');
  Route::post('/dashboard/chefe_parecer', [ChefeController::class, 'parecer'])->name('chefe.parecer');



  /* deletando tarefa do coordenador */
  Route::post('/dashboard/delete_tarefa_chefe', [ChefeController::class, 'delete_tarefa_chefe'])->name('delete_tarefa_chefe');


  /* faltas chefe de departamento */
  /* menus faltas */

  Route::get('/dashboard/faltas/chefe', [ChefeController::class, 'falta'])->name('falta.chefe');
  Route::post('/dashboard/justifica/chefe', [ChefeController::class, 'justificar'])->name('chefe.justifica');
  Route::post('/dashboard/justificas/chefe', [ChefeController::class, 'falta_delete'])->name('chefe.justifica.delete');
  Route::post('/dashboard/justifica/edit/chefe', [ChefeController::class, 'falta_edit'])->name('chefe.justifica.editar');
  Route::post('/dashboard/justifica/anexo/chefe', [ChefeController::class, 'anexo'])->name('chefe.justifica.anexo');
  Route::post('/dashboard/justifica/anexo/delete/chefe', [ChefeController::class, 'anexo_delete'])->name('chefe.justifica.anexo.delete');
  Route::get('/preview-anexoo/{filename}', [ChefeController::class, 'preview_anexo'])->name('anexo.preview.chefe');

  /**fim faltas */

  /*fim faltas chefes de departamento*/
});

//ROTAS DO PRESTADOR DE SERVIÇO
Route::group(['middleware' => ['auth', 'role:prestador']], function () {
  //Route::get('/dashboard', [DashboardController ::class, 'index'])->name('dashboard');
  /* rota para acessar objectivos/tarefas do chefe */
  Route::get('/dashboard/tarefas_prestador', [PrestadorController::class, 'tarefas_prestador'])->name('tarefas_prestador');

  /* rota para adicionar tarefas ao colaborador */
  Route::post('/dashboard/add_tarefa_prestador', [PrestadorController::class, 'add_tarefa_prestador'])->name('add_tarefa_prestador');

  /* rota para ajustar tarefa */
  Route::post('/dashboard/ajustar_tarefa_prestador', [PrestadorController::class, 'ajustar_tarefa_prestador'])->name('ajustar_tarefa_prestador');

  /* rota para actualizar tarefa */
  Route::post('/dashboard/update_tarefa_prestador', [PrestadorController::class, 'update_tarefa_prestador'])->name('update_tarefa_prestador');


  /* rota para deletar evidencia da tarefa */
  Route::post('/dashboard/delete_evidencia_prestador', [PrestadorController::class, 'delete_evidencia_prestador'])->name('delete_evidencia_prestador');

  /* rota para preparar e enviar prova para o chefe */
  Route::post('/dashboard/enviar_prova_prestador', [PrestadorController::class, 'enviar_prova_prestador'])->name('enviar_prova_prestador');

  /* deletando tarefa do prestador */
  Route::post('/dashboard/delete_tarefa_prestador', [PrestadorController::class, 'delete_tarefa_prestador'])->name('delete_tarefa_prestador');
  Route::get('/dashboard/guia/prestador', [PrestadorController::class, 'guias'])->name('prestador.guias');
});



/*
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
*/

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/////////////////////////// rotas kpi a ser melhoradas ////////////////////////////////
Route::get('/dashboard/kpi', [DashboardController::class, 'kpi'])->name('kpi.todos');
Route::get('/dashboard/kpi/info/{id}', [DashboardController::class, 'info_kpi'])->name('info_kpi');
Route::post('/dashboard/indicador', [DashboardController::class, 'indicador'])->name('add.indicador');

Route::get('/dashboard/indicador/edit/{id}', [DashboardController::class, 'edit_indicador'])->name('edit_indicador');
Route::post('/dashboard/add/kpi', [DashboardController::class, 'add_kpi'])->name('add_kpi');
Route::post('/dashboard/add/resultado', [DashboardController::class, 'add_resultado'])->name('add_resultado');


// Módulo Relatório (acompanhamento diário)
require __DIR__ . '/relatorio.php';

require __DIR__ . '/auth.php';
