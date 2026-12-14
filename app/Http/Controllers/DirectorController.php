<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Trimestre;
use App\Models\Estrategia;
use App\Models\Aspecto;
use App\Models\Departamento;
use App\Models\Direccao;
use App\Models\Meu;
use App\Models\Objectivo;
use App\Models\Objecto;
use App\Models\Tarefa;
use App\Models\Resultado;
use App\Models\Resposta;
use App\Models\Evidencia;
use App\Models\Prova;
use App\Models\Ano;
use App\Models\Feedback;
use App\Models\Solicitacao;
use App\Models\Ferias;
use App\Models\Agenda;
use App\Models\Remanescente;
use App\Models\Recibo;
use App\Models\Meses;
use App\Models\Signature;
use App\Models\Falta;
use App\Models\Anexo;
use App\Models\Guia;
use App\Models\Agregado;
use App\Models\Processo;
use App\Models\Viatura;
use App\Models\Pedido;
use App\Models\Etinerario;
use App\Models\Passageiro;
use App\Models\Credencial;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\CorporateEmail;
use App\Mail\FaltaEmail;
use App\Mail\GuiaEmail;
use App\Mail\ProcessoEmail;
use App\Mail\TransporteEmail;
use Carbon\Carbon;
use setasign\Fpdi\Tcpdf\Fpdi;
use Illuminate\Support\Facades\Response;
use App\Models\Peticao;
use App\Models\Demanda;
use App\Models\Similare;
use App\Mail\MeritoMail;
use App\Models\Indicador;
use App\Models\Indice;
use App\Models\Kpi;



class DirectorController extends Controller
{
    //
    public function add_objectivo(Request $request)
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimestre=$trimestre->id;
        }
        $request->validate([
            'estrategia' => ['required'],
            'objectivo' => ['required', 'max:255',],
            'padrao' => ['required', 'max:255'],
            'prazo' => ['required', 'max:50'],
            'indicador' => ['required', 'max:255'],
        ]);

      
            $objectivo = Objectivo::create([
                'trimestre' => $trimestre,
                'direccao' => $request->direccao,
                'departamento' => $request->departamento,
                'estrategia' => $request->estrategia,
                'objectivo' => $request->objectivo,
                'estado'=> 'em progresso',
                'padrao'=>$request->padrao,
                'prazo'=>$request->prazo,
                'indicador'=>$request->indicador,
    
                
            ]);
            event(new Registered($objectivo));
            return redirect()->to('/dashboard/director_corrente'); 

      
       
        
    }
     /*passando objectivo de um trimestre para outro*/
    public function transferir_objectivo_dir(Request $request)
    {
       
        $trimestres=Trimestre::where('id','=',$request->trimestre)->get();
        $estado='';
        foreach($trimestres as $trimestre)
        {
            $estado=$trimestre->status;
        }
       
        if ($request->objectivos)
        {
            $size=count($request->objectivos);
            $i=0;
            for($i=0;$i < $size; $i ++)
            {
                $objs=Objectivo::where('id','=',$request->objectivos[$i])->get();
                foreach($objs as $obj)
                {
                    $objectivo_t = Objectivo::create([
                        'trimestre' => $request->trimestre,
                        'direccao' => $obj->direccao,
                        'departamento' => $obj->departamento,
                        'estrategia' => $obj->estrategia,
                        'objectivo' => $obj->objectivo,
                        'estado'=> $estado,
                        'padrao'=>$obj->padrao,
                        'prazo'=>$obj->prazo,
                        'indicador'=>$obj->indicador,
                        
                    ]);
                    event(new Registered($objectivo_t));

                }


            }
            
            
        }
        return redirect()->to('/dashboard/director_objectivoss'); 

        
       
       

    }

    public function add_objectivo_dir(Request $request)
    {
        $estado="";
        $request->validate([
            'estrategia' => ['required'],
            'objectivo' => ['required', 'max:255', 'unique:'.Objectivo::class],
            'padrao' => ['required', 'max:255'],
            'prazo' => ['required', 'max:50'],
            'indicador' => ['required', 'max:255'],
        ]);
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimestre=$trimestre->id;
        }

        if($request->trimestre == $trimestre)
        {
            $estado="open";
        }
        else{
            if($request->trimestre > $trimestre)
            {
                $estado="wait";
            }
            else{
                return redirect()->to('/dashboard/director_objectivoss');  
            }
        }
            $objectivo = Objectivo::create([
                'trimestre' => $request->trimestre,
                'direccao' => $request->direccao,
                'departamento' => $request->departamento,
                'estrategia' => $request->estrategia,
                'objectivo' => $request->objectivo,
                'estado'=> $estado,
                'padrao'=>$request->padrao,
                'prazo'=>$request->prazo,
                'indicador'=>$request->indicador,
    
                
            ]);
            event(new Registered($objectivo));
           return redirect()->to('/dashboard/director_objectivoss'); 

      
       
        
    }
   


    public function update_objectivo(Request $request)
    {
        if ($request->option == 'delete')
        {
            Objectivo::where('id','=',$request->obj)->delete();
           

        }
        else
        {
           

        Objectivo::where('id','=',$request->obj)->update([
            'objectivo'=>$request->objectivo,
            'departamento'=>$request->departamento,
            'estrategia'=>$request->estrategia,
        ]);


        }

        return redirect()->to('/dashboard/director_objectivoss');  

    }
    public function detail_objectivo(Request $request)
    {
        $colaboradores=User::where('estado','!=','inativo')->get();
        $departamentos=Departamento::get();
        $direccaos=Direccao::get();
        $objectos=Objecto::where('objectivo','=',$request->objectivo)->get();
        $meus=Meu::get();
        $objectivos=Objectivo::where('id','=',$request->objectivo)->get();
        $tarefas=Tarefa::where('objectivo','=',$request->objectivo)->get();
        return view('director.pages.detail_objectivo',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamentos,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
        ]);
    }

    public function grep_colaborador(Request $request)
    {
       
        $trim=0;
        $trimestres=Trimestre::where('status','=','open')->get();

        foreach($trimestres as $trimestre)
        {

            $trim=$trimestre->id;

        }
       
        $i=0;
        $size=count($request->colaboradores);

       

        for($i=0; $i < $size; $i ++)
        {
            
            $grep[$i] = Objecto::create([
                'colaborador' => $request->colaboradores[$i],
                'objectivo' => $request->objectivo,
                'trimestre' => $trim,
                'nota'=> 0,
                
            ]);
            event(new Registered($grep[$i]));

        }


        return redirect()->to('/dashboard/director_objectivoss');  
        
    }

    public function delete_objecto(Request $request)
    {
        Objecto::where('id','=',$request->objectivo)->delete();
        return redirect()->to('/dashboard/director_objectivoss');  
    }
    public function director_departamentos()
{
    $trim = 0;
    $trimestres = Trimestre::where('status', '=', 'open')->get();
    foreach ($trimestres as $trimestre) {
        $trim = $trimestre->id;
    }

    $resultados = Resultado::where('trimestre', '=', $trim)->get();
    $objectos = Objecto::where('trimestre', '=', $trim)->get();
    $tarefas = Tarefa::where('trimestre', '=', $trim)->get();
    $colaboradores = User::where('estado', '!=', 'inativo')->get();
    $user = Auth::user();

    // Verifica se é Lenoel ou Kussi
    if (in_array($user->email, ['leonel.augusto@multitel.co.ao', 'kussi.bernardo@multitel.co.ao'])) {
        // Carregar todos os departamentos
        $departamentos = Departamento::all();
        $direccaos = Direccao::all();
        $meus = Meu::all();
        $objectivos = Objectivo::where('trimestre', '=', $trim)->get();
    } else {
        $direccaos = Direccao::where('director', '=', $user->id)->get();
        // Pega o primeiro ID da direção
        foreach ($direccaos as $direccao) {
            $direccao_id = $direccao->id;
        }

        $departamentos = Departamento::where('direccao', '=', $direccao_id)->get();
        $meus = Meu::where('direccao', '=', $direccao_id)->get();
        $objectivos = Objectivo::where('direccao', '=', $direccao_id)->where('trimestre', '=', $trim)->get();
    }

    return view('director.pages.director_departamentos', [
        'colaboradores' => $colaboradores,
        'departamentos' => $departamentos,
        'direccaos' => $direccaos,
        'meus' => $meus,
        'resultados' => $resultados,
        'objectivos' => $objectivos,
        'objectos' => $objectos,
        'tarefas' => $tarefas,
    ]);
}


public function director_colaboradores(Request $request)
{
    $anos = Ano::get();

    if ($request->ano) {
        $year = $request->ano;
    } else {
        $year = optional(Ano::where('status', 'open')->first())->ano ?? date('Y');
    }

    $trimestres = Trimestre::where('ano', '=', $year)->get();

    // pega o trimestre "atual" dentro do ano selecionado (o que estiver open, ou o primeiro)
    $trimestreAtual = $trimestres->firstWhere('status', 'open') ?? $trimestres->first();
    $trim = optional($trimestreAtual)->id;

    // calcula a posição real do trimestre (1º, 2º, 3º ou 4º) dentro do ano
    $numeroTrimestre = 1;
    if ($trimestreAtual) {
        $numeroTrimestre = Trimestre::where('ano', $trimestreAtual->ano)
            ->where('id', '<=', $trimestreAtual->id)
            ->count();
    }

    $colaboradores = User::orderBy('name')->where('estado', '!=', 'inativo')->get();
    $tarefas = Tarefa::where('trimestre', '=', $trim)->get();
    $objectivos = Objectivo::get();
    $objectos = Objecto::where('trimestre', '=', $trim)->get();

    $tasks = 0;
    $user = Auth::user();

    if (in_array($user->email, ['leonel.augusto@multitel.co.ao', 'kussi.bernardo@multitel.co.ao'])) {
        $direccaos = Direccao::all();
        $departamentos = Departamento::all();
        $meus = Meu::all();
    } else {
        $direccaos = Direccao::where('director', $user->id)->get();
        $direccaoIds = $direccaos->pluck('id')->toArray();

        $departamentos = Departamento::whereIn('direccao', $direccaoIds)->get();
        $meus = Meu::whereIn('direccao', $direccaoIds)->get();
    }

    foreach ($meus as $meu) {
        foreach ($tarefas as $tarefa) {
            if ($tarefa->colaborador == $meu->colaborador) {
                $tasks++;
            }
        }
    }

    return view('director.pages.director_colaboradores', [
        'colaboradores' => $colaboradores,
        'departamentos' => $departamentos,
        'direccaos' => $direccaos,
        'meus' => $meus,
        'objectos' => $objectos,
        'objectivos' => $objectivos,
        'tarefas' => $tarefas,
        'trimestres' => $trimestres,
        'numeroTrimestre' => $numeroTrimestre,
        'anos' => $anos,
        'year' => $year,
    ]);
}

    public function director_tarefas()
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $objectivos=Objectivo::where('trimestre','=',$trimestre->id)->get();
            $trimestre=$trimestre->id;
            
        }

        $colaboradores=User::where('estado','!=','inativo')->get();
        $direccaos=Direccao::where('director','=', Auth::user()->id)->get();
        foreach($direccaos as $direccao)
        {
            $direccao=$direccao->id;
        }
        
        $departamentos=Departamento::where('direccao','=',$direccao)->get();
        $meus=Meu::where('direccao','=',$direccao)->get();
        $tarefas=Tarefa::where('trimestre','=',$trimestre)->get();
        return view('director.pages.director_tarefas',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamentos,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'tarefas'=>$tarefas,
            'objectivos'=>$objectivos
        ]);
    }

    public function director_objectivos(Request $request)
    {
        $anos=Ano::get();
        $year=0;
        
        if($request->ano == null)
        {
            foreach($anos as $ano)
            {
                if($ano->status == 'open')
                {
                    $year=$ano->ano;
                }
            }

        }
        else

        {
            $year=$request->ano;
        }

        $trimestres=Trimestre::where('ano','=',$year)->get();
       
        $direccaos=Direccao::where('director','=', Auth::user()->id)->get();
        $colaboradores=User::where('estado','!=','inativo')->get();
        $estrategias=Estrategia::orderBy('estrategia', 'asc')->get();
        $direccao = null;
        foreach($direccaos as $dir)
        {
            $direccao=$dir->id;
        }
        $objectivos=Objectivo::where('direccao','=',$direccao)->orderBy('objectivo', 'asc')->get();
        $departamentos=Departamento::where('direccao','=',$direccao)->get();
        $meus=Meu::where('direccao','=',$direccao)->get();
        $tarefas=Tarefa::get();
        $actuals=Ano::where('ano','=',$year)->get();
        
        return view('director.pages.director_objectivos',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamentos,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'tarefas'=>$tarefas,
            'objectivos'=>$objectivos,
            'estrategias'=>$estrategias,
            'trimestres'=>$trimestres,
            'anos'=>$anos,
            'actuals'=>$actuals,
        ]);

    }

    public function relatorio_objectivo()
    {
        $colaboradores=User::where('estado','!=','inativo')->get();
        $departamentos=Departamento::get();
        $trimestres=Trimestre::where('id','=',$request->trimestre)->get();
        foreach($trimestres as $trimestre)
        {
            $trimestre=$trimestre->id;
        }
        $estrategias=Estrategia::where('trimestre','=',$request->trimestre)->get();
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach($direccaos as $direccao)
        {
            $direccao=$direccao->id;
        }
        $meus=Meu::where('direccao','=',$direccao)->get();
        $objections=Objecto::where('nota','<=',0.0)->get();
        $objectivos=Objectivo::where('direccao','=',$direccao)->where('trimestre','=',$trimestre)->get();
        $data =[

            'titulo'=>'todos colaboradores',
            'date'=>date('d/m/Y'),
            'colaboradores'=>$colaboradores,
            '$trimestres'=>$trimestres,
            

        ];
       /* $pdf = PDF::loadView('director.pages.relatorio',[
            'trimestres'=>$trimestres,
            'direccaos'=>$direccaos,
            'colaboradores'=>$colaboradores,
            'estrategias'=>$estrategias,
            'meus'=>$meus,
            'departamentos'=>$departamentos
        ]);
        return $pdf->stream('users.pdf');
        */
        return view('director.pages.relatorio',[

            'trimestres'=>$trimestres,
            'direccaos'=>$direccaos,
            'colaboradores'=>$colaboradores,
            'estrategias'=>$estrategias,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
            'objectivos'=>$objectivos,
            'objections'=>$objections
            
        ]);

    }
  /*  
public function avaliacao(Request $request)
{
    $anos=Ano::get();
    $year=0;
    $trim=0;
    $direction=0;
   


    if($request->ano == null)
    {
        foreach($anos as $ano)
        {
            if($ano->status == 'open')
            {
                $year=$ano->ano;
            }
        }

    }
    else

    {
        $year=$request->ano;
    }
   
    $departament=0;
    $trim=0;
    $direccao = Direccao::where('director',Auth::user()->id)->first();
   
    $trimestres=Trimestre::where('ano','=',$year)->get();
    foreach($trimestres as $trimestre)
    {
        $trim=$trimestre->id;
    }
   
    $departamentos = Departamento::where('direccao', $direccao->id)->get();
    foreach($departamentos as $departamento)
    {
        $departament=$departamento->id;
    }
    

// pega só os IDs dos departamentos
$departamentoIds = $departamentos->pluck('id');

$resultados=Resultado::whereIn('departamento',$departamentoIds)->get();

$meus = Meu::whereIn('departamento', $departamentoIds)
    ->where('colaborador', '!=', Auth::user()->id)
    ->where('colaborador', '!=', 49)
    ->where('colaborador', '!=', 126)
    ->get();

   $colaboradores=User::where('estado','!=','inativo')->get();
    $tarefas=Tarefa::get();
    $objectivos=Objectivo::where('trimestre','=',$trim)->get();
    $objectos=Objecto::get();
    $feedbacks=Feedback::get();
    
    $provas=Prova::get();
    $actuals=Ano::where('ano','=',$year)->get();
    $todos=Meu::where('departamento','=',$departament)->get('colaborador');
    $colaboradoress=User::get();

    return view('director.pages.avaliacao',[
        'departamentos'=>$departamentos,
        'meus'=>$meus,
        'colaboradores'=>$colaboradores,
        'tarefas'=>$tarefas,
        'trimestres'=>$trimestres,
        'objectivos'=>$objectivos,
        'objectos'=>$objectos,
        'provas'=>$provas,
        'resultados'=>$resultados,
        'anos'=>$anos,
        'actuals'=>$actuals,
        'feedbacks'=>$feedbacks,
        'todos'=>$todos,
        'colaboradoress'=> $colaboradoress,
    ]);
} */
public function avaliacao(Request $request)
{
    $anos = Ano::get();
    $year = 0;

    if ($request->ano == null) {
        foreach ($anos as $ano) {
            if ($ano->status == 'open') {
                $year = $ano->ano;
            }
        }
    } else {
        $year = $request->ano;
    }

    $user = Auth::user();
    $trimestres = Trimestre::where('ano', '=', $year)->get();

    $trim = 0;
    foreach ($trimestres as $trimestre) {
        $trim = $trimestre->id;
    }

    // Emails especiais
    $emailLeonel = 'leonel.augusto@multitel.co.ao';
    $emailKussi = 'kussi.bernardo@multitel.co.ao';

    if ($user->email === $emailLeonel || $user->email === $emailKussi) {
        // Definir ids para exclusão conforme regra
        $excluir_ids = [$user->id]; // sempre exclui ele mesmo

        if ($user->email === $emailLeonel) {
            // Leonel exclui Kussi também
            $kussi = User::where('email', $emailKussi)->first();
            if ($kussi) {
                $excluir_ids[] = $kussi->id;
            }
        }
        // Se for Kussi, não exclui Leonel (não adiciona Leonel em exclusão)

        // Funções permitidas
        $funcoesPermitidas = ['coordenador', 'chefe', 'director'];

        // Pega só pessoas com essas funções e que não estejam no excluir_ids
        $meus = Meu::whereNotIn('colaborador', $excluir_ids)
            ->get();

        // Carrega os demais dados normalmente para esses usuários
        $direccaos = Direccao::all();
        $departamentos = Departamento::all();
        $resultados = Resultado::all();
        $objectivos = Objectivo::all();
        $objectos = Objecto::all();
        $tarefas = Tarefa::all();
    } else {
        // Lógica normal para outros usuários
        $direccao = Direccao::where('director', $user->id)->first();
        if ($direccao) {
            $departamentos = Departamento::where('direccao', $direccao->id)->get();
            $departamentoIds = $departamentos->pluck('id');

            $resultados = Resultado::whereIn('departamento', $departamentoIds)->get();
            $objectivos = Objectivo::where('trimestre', '=', $trim)->get();
            $objectos = Objecto::where('trimestre', '=', $trim)->get();
            $tarefas = Tarefa::where('trimestre', '=', $trim)->get();

            $meus = Meu::whereIn('departamento', $departamentoIds)
                ->where('colaborador', '!=', $user->id)
                //->where('colaborador', '!=', 49)
                //->where('colaborador', '!=', 126)
                ->get();

            $direccaos = collect([$direccao]);
        } else {
            // Se não for diretor de nenhuma direção, carrega vazio ou o que preferir
            $direccaos = collect();
            $departamentos = collect();
            $meus = collect();
            $resultados = collect();
            $objectivos = collect();
            $objectos = collect();
            $tarefas = collect();
        }
    }

    $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();
    $feedbacks = Feedback::all();
    $provas = Prova::all();
    $actuals = Ano::where('ano', '=', $year)->get();
    $todos = Meu::get('colaborador');
    $colaboradoress = User::orderBy('name')->get();

    return view('director.pages.avaliacao', [
        'departamentos' => $departamentos,
        'direccaos' => $direccaos,
        'meus' => $meus,
        'colaboradores' => $colaboradores,
        'tarefas' => $tarefas,
        'trimestres' => $trimestres,
        'objectivos' => $objectivos,
        'objectos' => $objectos,
        'provas' => $provas,
        'resultados' => $resultados,
        'anos' => $anos,
        'actuals' => $actuals,
        'feedbacks' => $feedbacks,
        'todos' => $todos,
        'colaboradoress' => $colaboradoress,
    ]);
}





    public function revisao(Request $request)
    {
        
        $trimestret=0;
        $meus=Meu::get();
        $departamentos=Departamento::get();
        $evidencias=Evidencia::get();
        $aspectos=Aspecto::get();
        $objectivos=Objectivo::get();
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {

            $trimestret=$trimestre->id;

        }
        $colaboradores=User::where('estado','!=','inativo')->where('id','=',$request->colaborador)->get();
        $objectos=Objecto::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();
        $tarefas=Tarefa::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestret)->get();
        return view('director.pages.revisao',[
            'colaboradores'=>$colaboradores,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
            'evidencias'=>$evidencias,
            'objectivos'=>$objectivos,
            'aspectos'=>$aspectos,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
           
        ]); 

    }

    public function task_update(Request $request)
    {
        Tarefa::where('id','=',$request->tarefa)->update(['execucao'=>$request->execucao]);
        $tarefas=Tarefa::where('objectivo','=',$request->objectivo)->get();
        $somatorio=0;
        $total=$tarefas->count();
        foreach($tarefas as $tarefa)
        {
            
            $somatorio=$tarefa->execucao + $somatorio;
        }

        Objecto::where('objectivo','=',$request->objectivo)->where('colaborador','=',$request->colaborador)
        ->update(['nota'=>$somatorio/$total]);

        //return redirect()->to('/dashboard/avaliacao_director');
      

         $trimestret=0;
        $meus=Meu::get();
        $departamentos=Departamento::get();
        $evidencias=Evidencia::get();
        $aspectos=Aspecto::get();
        $objectivos=Objectivo::get();
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {

            $trimestret=$trimestre->id;

        }
        $colaboradores=User::where('estado','!=','inativo')->where('id','=',$request->colaborador)->get();
        $objectos=Objecto::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();
        $tarefas=Tarefa::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestret)->get();
        return view('director.pages.revisao',[
            'colaboradores'=>$colaboradores,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
            'evidencias'=>$evidencias,
            'objectivos'=>$objectivos,
            'aspectos'=>$aspectos,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
           
        ]);

      
        
    }

    public function avaliar_director(Request $request)
    {
        
        $i=0;
        $trimestret=0;
        $peso_objectivo=0;
        $peso_aspecto=0;
        $departamento=0;
        $trimestres=Trimestre::where('status','=','open')->get();
        
        $meus=Meu::where('colaborador','=',$request->colaborador)->get();
        foreach($trimestres as $trimestre)
        {
            $trimestret=$trimestre->id;
           $peso_objectivo=$trimestre->objectivo;
           $peso_aspecto=$trimestre->comportamento;
        }
        foreach($meus as $meu)
        {
            $departamento=$meu->departamento;
          
        }
        //////logica para atribuir qualquer departamento ao director /////
        $director=Direccao::where('director',$request->colaborador)->first();
        if($director)
        {
            $departamento=2;
        }
        
       
        $size=count($request->aspecto);
        for($i=0; $i < $size; $i ++)
        {
            $resposta[$i] = Resposta::create([
                'colaborador' => $request->colaborador,
                'trimestre' => $trimestret,
                'aspecto' => $request->aspecto[$i],
                'nota' => $request->nota[$i],
                
            ]);
        }

        $objectos=Objecto::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();
        $comportamentos=Resposta::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();

        $objectivos = $objectos->sum('nota')/$objectos->count();
        $comportamento = $comportamentos->sum('nota')/$comportamentos->count();

        $media = $objectivos * $peso_objectivo/100 + $comportamento * $peso_aspecto/100;

        Resultado::create([
            'colaborador' => $request->colaborador,
            'trimestre' => $trimestret,
            'departamento' => $departamento,
            'comportamento' => $comportamento,
            'objectivos' => $objectivos,
            'media'=>$media,
            'obs'=>'director'
            
            
        ]);
        
        return redirect()->route('avaliacao_director', ['trimestre' => $trimestret]);

        
    }

    public function envio_director(Request $request)
    {
        dd($request->resultado);
        $size=count($request->resultado);
        for($i=0; $i < $size; $i ++)
        {
            $resultado[$i] = Resultado::where('id','=',$request->resultado[$i])->update([
                'obs'=>'director',
            ]);
        }

        return redirect()->to('/dashboard/avaliacao_director'); 
    }

    public function relatorio_obj(Request $request)
    {
        $direction=0;
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach($direccaos as $direccao)
        {
            $direction=$direccao->id;
        }
        $trimestres=Trimestre::where('id','=',$request->trimestre)->get();
        $departamentos=Departamento::get();
        $colaboradores=USer::where('estado','!=','inativo')->get();
        $objectivos=Objectivo::where('trimestre','=',$request->trimestre)->get();
        $objectos=Objecto::where('trimestre','=',$request->trimestre)->get();
        $meus=Meu::where('direccao','=',$direction)->get();
        $estrategias=Estrategia::get();
      /*  $pdf = PDF::loadView('director.pages.relatorio',[
            'departamentos'=>$departamentos,
            'direccaos'=>$direccaos,
            'colaboradores'=>$colaboradores,
            'trimestres'=>$trimestres,
            'meus'=>$meus,
            'estrategias'=>$estrategias,
            'objectivos'=>$objectivos,
            'objections'=>$objectos,
           
        ]);
            
           
           
        
            return $pdf->download('Relatorio_objectivos.pdf'); */

            return view('director.pages.relatorio',[
                'departamentos'=>$departamentos,
                'direccaos'=>$direccaos,
                'colaboradores'=>$colaboradores,
                'trimestres'=>$trimestres,
                'meus'=>$meus,
                'estrategias'=>$estrategias,
                'objectivos'=>$objectivos,
                'objectos'=>$objectos,
               
            ]);

    }

    public function corrente ()
    {
        $trimest=0;
        
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimest=$trimestre->id;
        }
            $estrategias=Estrategia::get();
            $direccaos=Direccao::where('director','=', Auth::user()->id)->get();
            $direccao = null;
            foreach($direccaos as $dir)
            {
                $direccao=$dir->id;
            }
            
            $departamentos=Departamento::where('direccao','=',$direccao)->get();
            $meus=Meu::where('direccao','=',$direccao)->get();
            $tarefas=Tarefa::where('trimestre','=',$trimest)->get();

            $objectivos=Objectivo::where('direccao','=',$direccao)->where('trimestre','=',$trimest)->get();
            $objectos=Objecto::where('trimestre','=',$trimest)->get();
            $colaboradores=User::where('estado','!=','inativo')->get();
            $anos=Ano::get();
            return view('director.pages.corrente',[
                'trimestres'=>$trimestres,
                'estrategias'=>$estrategias,
                'colaboradores'=>$colaboradores,
                'departamentos'=>$departamentos,
                'direccaos'=>$direccaos,
                'objectivos'=>$objectivos,
                'tarefas'=>$tarefas,
                'meus'=>$meus,
                'objectos'=>$objectos,
                'anos'=>$anos,
            ]);
    }
    public function personal_report(Request $request)
    {

        $trim=0;
        $direction=0;
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach($direccaos as $direccao)
        {
            $direction=$direccao->id;
        }
		$aspectos=Aspecto::get();
		$trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
		$respostas=Resposta::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->get();
		$departamentos=Departamento::get();
        $colaboradores=User::where('estado','!=','inativo')->where('id','=',$request->colaborador)->get();
        $objectivos=Objectivo::get();
        $objectos=Objecto::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->get();
        $meus=Meu::where('colaborador','=',$request->colaborador)->get();
        $estrategias=Estrategia::get();
        $tarefas=Tarefa::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->get();
        $resultados=Resultado::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->get();
        $nossos=Meu::where('direccao','=',$direction)->where('colaborador','!=',Auth::user()->id)->get();
        $results=Resultado::where('trimestre','=',$trim)->OrderBy('media','DESC')->get();
     

            return view('director.pages.single_report',[
                'departamentos'=>$departamentos,
                'direccaos'=>$direccaos,
                'colaboradores'=>$colaboradores,
                'trimestres'=>$trimestres,
                'meus'=>$meus,
                'estrategias'=>$estrategias,
                'objectivos'=>$objectivos,
                'objectos'=>$objectos,
				'respostas'=>$respostas,
				'aspectos'=>$aspectos,
                'tarefas'=>$tarefas,
                'resultados'=>$resultados,
                'nossos'=>$nossos,
                'results'=>$results,
				
               
            ]);

    }

    public function rever_prova(Request $request)
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        $trim=0;
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
        Prova::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->delete();
        return redirect()->to('/dashboard/avaliacao_director'); 

    }
    public function add_tarefa(Request $request)
    {
        
       
        $tarefas=Tarefa::where('colaborador','=',$request->colaborador)->where('objectivo','=',$request->objectivo)->get();
        $exist=Tarefa::where('colaborador','=',$request->colaborador)->where('objectivo','=',$request->objectivo)->where('tarefa','=',$request->tarefa)->count();
       $peso=100/($tarefas->count() +1);

       if($exist <=0)
       {

        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimestre=$trimestre->id;
        }
        $request->validate([
            'tarefa' => ['required', 'max:255',],
        ]);

        $tarefa = Tarefa::create([
            'colaborador' => $request->colaborador,
            'objectivo' => $request->objectivo,
            'tarefa' => $request->tarefa,
            'trimestre' => $trimestre,
            'peso' => $peso,
            'execucao'=>0
            
        ]);
        foreach($tarefas as $tarefa)
        {
            Tarefa::where('id','=',$tarefa->id)->update(['peso'=>$peso]);
        }


       }

     
       

      

        return redirect()->to('/dashboard/director_colaboradores'); 

    }
    

    public function pdf(Request $request)
    {
        $direction=0;
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach($direccaos as $direccao)
        {
            $direction=$direccao->id;
        }
        $colaboradores=User::where('estado','!=','inativo')->where('id','=',$request->colaborador)->get();
        $trimestres=Trimestre::where('id','=',$request->trimestre)->get();
        $meus=Meu::where('colaborador','=',$request->colaborador)->get();
        $departamentos=Departamento::get();
        $resultados=Resultado::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $results=Resultado::where('trimestre','=',$request->trimestre)->OrderBy('media','DESC')->get();
        $nossos=Meu::where('direccao','=',$direction)->where('colaborador','!=',Auth::user()->id)->get();
        $objectos=Objecto::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $objectivos=Objectivo::get();
        $tarefas=Tarefa::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $aspectos=Aspecto::get();
		$respostas=Resposta::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
		
        
        
        
        
        
        $pdf = PDF::loadView('director.pages.pdf', [
            'colaboradores'=>$colaboradores,
            'trimestres'=>$trimestres,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
            'resultados'=>$resultados,
            'results'=>$results,
            'nossos'=>$nossos,
            'objectos'=>$objectos,
            'objectivos'=>$objectivos,
            'tarefas'=>$tarefas,
            'aspectos'=>$aspectos,
            'respostas'=>$respostas,
        ]);
  
        return $pdf->stream('rrrr.pdf');
    }

    public function relatorio(Request $request)
    {
        $direction=0;
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach($dirs as $dir)
        {
            $direction=$dir->id;
        }

        $colaboradores=User::where('estado','!=','inativo')->where('id','=',$request->colaborador)->get();
        $trimestres=Trimestre::where('id','=',$request->trimestre)->get();
        $meus=Meu::where('colaborador','=',$request->colaborador)->get();
        $departamentos=Departamento::get();
        $resultados=Resultado::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $results=Resultado::where('trimestre','=',$request->trimestre)->OrderBy('media','DESC')->get();
        $nossos=Meu::where('direccao','=',$direction)->where('colaborador','!=',Auth::user()->id)->get();
        $objectos=Objecto::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $objectivos=Objectivo::get();
        $tarefas=Tarefa::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
        $aspectos=Aspecto::get();
		$respostas=Resposta::where('trimestre','=',$request->trimestre)->where('colaborador','=',$request->colaborador)->get();
       
        return view('director.pages.relatorio',[
            'colaboradores'=>$colaboradores,
            'trimestres'=>$trimestres,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
            'resultados'=>$resultados,
            'results'=>$results,
            'nossos'=>$nossos,
            'objectos'=>$objectos,
            'objectivos'=>$objectivos,
            'tarefas'=>$tarefas,
            'aspectos'=>$aspectos,
            'respostas'=>$respostas,

        ]);
    }

    public function rever_avaliacao(Request $request)
    {
       

        		
		Resposta::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();
		Resultado::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();

        return redirect()->to('/dashboard/avaliacao_director'); 

    }

    public function solicitacao(Request $request)
    {
        $direccao=0;
    
     $anos=Ano::get();
     $year=0;
    
     if($request->ano == null)
     {
         foreach($anos as $ano)
         {
             if($ano->status == 'open')
             {
                 $year=$ano->ano;
             }
         }
 
     }
     else
 
     {
         $year=$request->ano;
     }
 
     $actuals=Ano::where('ano','=',$year)->get();
     $direccaos=Direccao::where('director','=', Auth::user()->id)->get();

     foreach($direccaos as $direccaoy)
     {
         $direccao=$direccaoy->id;
    
       
     }
     $todos = Meu::where('direccao', $direccao)->pluck('colaborador');

        $solicitacaos = Ferias::whereIn('colaborador', $todos)->where('ano',$year)->get();
    
     
     $colaboradoress=User::where('estado','!=','inativo')->get();
 
 
     
 
     return view('director.pages.solicitacao',[
        
         'anos'=>$anos,
         'actuals'=>$actuals,
         'todos'=>$todos,
         'solicitacaos'=>$solicitacaos,
         'colaboradoress'=> $colaboradoress,
     ]);
 
    }

    public function parecer(Request $request)
   {
    

    $solicitacao =Ferias::where('id', $request->solicitacao)->first();
    $colaborador = User::find($solicitacao->colaborador);
    $tecnico = $colaborador->name;
    $genero = $colaborador->genero;
    $tecnico_email = $colaborador->email;

    $ceo="suzana.antonio@multitel.co.ao";
  

    if ($solicitacao) {
    
   // $newProgress = $solicitacao->progress + $request->progress;
   $newProgress =75;

    
    if ($request->has('motivo') && $request->motivo === null) {
        $request->motivo = 'Nada A Ser Declarado';
    }
 
    $newMotivo = $solicitacao->motivo . '|' . $request->motivo;

   
    $solicitacao->update([
        'progress' => $newProgress,
        'status' => 'director',
        'motivo' => $newMotivo,
    ]);

   
     if($newProgress == 0)
    {

        $message=$tecnico. ' A Sua Solicitação Para Férias Foi Negada Pelo Seu Director';

    }
    else{
        /* mensagem para o Tecnico*/
        if($genero == 'femenino')
        {
            $message='Cara Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pelo Seu Director,Aprovação Em Curso Pela Direcção Geral';
        }
        else{
            $message='Caro Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pelo Seu Director,Aprovação Em Curso Pela Direcção Geral';
        }

        $mess=Auth::user()->name. ' Aprovou Pedido de Férias de '.$tecnico;
        $dado = [$mess];
        Mail::to($ceo)->send(new CorporateEmail($dado));
        
    }
    /* mensagem para o colaborador*/
    $dados = [$message];

    Mail::to($tecnico_email)->send(new CorporateEmail($dados));

    

    return redirect()->to('/dashboard/solicitacao_director')
                     ->with('success', 'Solicitation updated successfully.');
} else {
    return redirect()->to('/dashboard/solicitacao_director')
                     ->with('error', 'Solicitation not found.');
}

    
     


   }

   public function todos(Request $request)
   {
    $direccao=0;
    
     $anos=Ano::get();
     $year=0;
    
     if($request->ano == null)
     {
         foreach($anos as $ano)
         {
             if($ano->status == 'open')
             {
                 $year=$ano->ano;
             }
         }
 
     }
     else
 
     {
         $year=$request->ano;
     }
 
     $actuals=Ano::where('ano','=',$year)->get();
     $direccaos=Direccao::get();

    
     $todos = Meu::where('direccao', $direccao)->pluck('colaborador');

    $solicitacaos = Ferias::where('ano',$year)->get();
    
     
     $colaboradoress=User::where('estado','!=','inativo')->get();
 
 
     
 
     return view('director.pages.solicitacao_all',[
        
         'anos'=>$anos,
         'actuals'=>$actuals,
         'todos'=>$todos,
         'solicitacaos'=>$solicitacaos,
         'colaboradoress'=> $colaboradoress,
         'direccaos'=> $direccaos,
     ]);
   }

   public function geral(Request $request)
   {

    $solicitacao =Ferias::where('id', $request->solicitacao)->first();
    $colaborador = User::find($solicitacao->colaborador);
    $tecnico = $colaborador->name;
    $genero = $colaborador->genero;
    $tecnico_email=$colaborador->email;
    $rh='dch@multitel.co.ao';
    
    if ($solicitacao) {
    
    $newProgress = $solicitacao->progress + $request->progress;
    
    if ($request->has('motivo') && $request->motivo === null) {
        $request->motivo = 'Nada A Ser Declarado';
    }
 
    $newMotivo = $solicitacao->motivo . '|' . $request->motivo;

   
    $solicitacao->update([
        'progress' => $newProgress,
        'status' => 'geral',
        'motivo' => $newMotivo,
    ]);

    if($newProgress == 0)
    {

        $message=$tecnico. ' A Sua Solicitação Para Férias Foi Negada Pela Direcção Geral';

    }
    else{
        /* mensagem para o Tecnico*/
        if($genero == 'femenino')
        {
            $message='Cara Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pela Direcção Geral';
        }
        else{
            $message='Caro Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pela Direcção Geral';
        }

        $mess=Auth::user()->name. ' Aprovou Pedido de Férias de '.$tecnico;
        $dado = [$mess];
        Mail::to($rh)->send(new CorporateEmail($dado));
        
    }
    /* mensagem para o colaborador*/
    $dados = [$message];

    Mail::to($tecnico_email)->send(new CorporateEmail($dados));

    return redirect()->to('/dashboard/director_todos')
                     ->with('success', 'Solicitation updated successfully.');
} else {
    return redirect()->to('/dashboard/director_todos')
                     ->with('error', 'Solicitation not found.');
}

    
     


   }
   public function ferias(Request $request)
   {
       $anos=Ano::where('status','open')->first();
       $y=$anos->id;

       $colaboradores=User::where('estado','!=','inativo')->where('id','=',Auth::user()->id)->get();
       $ferias=Ferias::where('colaborador','=',Auth::user()->id)->get();
       $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',Auth::user()->id)->get();
       
       return view('director.pages.ferias',[
           'colaboradores'=>$colaboradores,
           'ferias'=>$ferias,
           'agendas'=>$agendas,
         

       ]);
   }
   public function solicita(Request $request)
    {
        
        $director = User::find(Auth::user()->id);
        $funcao=$director->funcao;
       
        
        if (!$director) {
            // Handle the case where the coordinator is not found
            
            dd('director não encontrado');
        }
        
        $email_d = $director->email;
        $ceo='suzana.antonio@multitel.co.ao';
       
       
       
      
       
        $ans=Ano::where('status','=','open')->get();
        foreach($ans as $an)
        {
            $y=$an->id;
        }
       
        $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',Auth::user()->id)->get();
        foreach($agendas as $agenda)
        {
            $left=$agenda->dias;
        }
        $dataActual = Carbon::now();
        $agora=$dataActual->format('Y-m-d');
        $trimestres=Trimestre::where('status','=','open')->get();
        $ano=0;
        $dataInicial =Carbon::parse($request->inicio);
        $dataFinal =Carbon::parse($request->fim);
                    
        $diasUteis = 0;
        while ($dataInicial->lte($dataFinal)) {
            if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                $diasUteis++;
                        }
             $dataInicial->addDay();
            }
            foreach($trimestres as $trimestre)
            {
                $ano=$trimestre->ano;
            }

            if($left >= $diasUteis)
            {
                if($request->inicio >= $agora)
        {
            if ($request->fim > $request->inicio)
            {
                if ($request->has('motivo') && $request->motivo === null) {
                    $request->motivo = 'Nada A Ser Declarado';
                }
             
               // Create a new Solicitacao record with provided data
               $progress=75;
               $status='geral';

               // Check if the same request already exists
            $exist = Ferias::where('colaborador', Auth::user()->id)
            ->where('ano', $ano)
            ->where('inicio', $request->inicio)
            ->where('fim', $request->fim)
            ->where('status', $status)
            ->where('motivo', $request->motivo)
            ->first();
            if (!$exist) {
                $feria=Ferias::create([
                    'colaborador' => Auth::user()->id,
                    'ano' => $ano,
                    'inicio' => $request->inicio,
                    'fim' => $request->fim,
                    'progress' => $progress,
                    'status' => $status,
                    'motivo' => $request->motivo
                ]);

                $message=Auth::user()->name. ' Solicita '.$diasUteis. ' Dias de Férias ';
          

            $dados = [
                $message,
              



                ];
               
            
            Mail::to($ceo)->send(new CorporateEmail($dados));

            }else{

                return back();

            }
              
           

           
    
            }
            

        }

            }


            
           

       

        return redirect()->to('/dashboard/ferias_director');
 
    }
    public function recibo(Request $request)
    {
        $anos=Ano::get();
        $year=0;
        


        if($request->ano == null)
        {
            foreach($anos as $ano)
            {
                if($ano->status == 'open')
                {
                    $year=$ano->ano;
                }
            }

        }
        else

        {
            $year=$request->ano;
        }

        $trimestres=Trimestre::where('ano','=',$year)->get();
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
        $colaboradores=User::where('estado','!=','inativo')->where('id',Auth::user()->id)->get();
        $recibos = Recibo::where('colaborador',Auth::user()->id)->get();
        $meses=Meses::get();
        return view('director.pages.recibos',[
            'colaboradores'=>$colaboradores,
            'anos'=>$anos,
            'recibos'=>$recibos,
            'meses'=>$meses


        ]); 
    }

    public function sign($filename)
{
    $signature = Signature::where('colaborador', Auth::user()->id)->first();
    $recibo = Recibo::where('recibo', $filename)->first();

    // Check if $recibo is null
    if (!$recibo) {
        // Handle the case where $recibo is null, for example, by returning an error message or redirecting
        return redirect()->back()->with('error', 'Recibo not found');
    }

    $sign = $signature->signature;
    $ano = $recibo->ano;
    $mes = $recibo->mes;
    $anos=Ano::where('id',$ano)->first();
    $year=$anos->ano;
    $mess=Meses::where('id',$mes)->first();
    $month=$mess->mes;
       
    // Load the original PDF
    $originalPdfPath = public_path('assets/images/users/' . $filename);

    // Create an instance of Fpdi using Tcpdf
    $pdf = new Fpdi();
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Add a page from the original PDF
    $pageCount = $pdf->setSourceFile($originalPdfPath);
    $templateId = $pdf->importPage(1);
    $pdf->AddPage();
    $pdf->useTemplate($templateId);

    // Load the user's signature image
    $signaturePath = public_path('assets/images/users/' . $sign);

    // Calculate the position and size for the image
    $newX = 120;    // Adjust this value for the X-coordinate
    $newY = 150;    // Adjust this value for the Y-coordinate
    $newWidth = 40;  // Adjust this value for the width
    $newHeight = 40;  // Adjust this value for the height

    // Add the signature image to the PDF
    $pdf->Image($signaturePath, $newX, $newY, $newWidth, $newHeight);

    // Generate a new PDF with the signature
    $newPdfFilename = 'Recibo_'.$month.'_'.$year.'_'.Auth::user()->name. time() . '.pdf'; // Change this to your desired filename
    $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
    $pdf->Output($signedPdfPath, 'F');

    // Replace the original file with the signed PDF
    if (file_exists($signedPdfPath)) {
        // Delete the original file
        unlink($originalPdfPath);
    }

    // Update the database record in the 'Recibo' model
    Recibo::where('colaborador', Auth::user()->id)
        ->where('recibo', $filename)
        ->update(['recibo' => $newPdfFilename, 'status' => 'assinado']);

        return redirect()->to('/dashboard/recibos/director');
}
public function preview($filename)
{
    $filePath = public_path('assets/images/users/' . $filename);
    
    if (file_exists($filePath)) {
        return response()->file($filePath, ['Content-Type' => 'application/pdf']);
    } else {
        abort(404, 'PDF not found');
    }
}
public function falta(Request $request)
{
   


$ano = Ano::where('status', 'open')->firstOrFail();

$user = Auth::user();

$faltas = Falta::where('colaborador', $user->id)
    ->where('ano', $ano->id)
    ->get();


$anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();

$meses = Meses::all();

return view('director.pages.faltas', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'faltas' => $faltas,
    'anexos' => $anexos,
]);

}

public function justificar(Request $request)
{
    $user = Auth::user();
    $tecnico = User::find($user->id);

    // Retrieve the uploaded files
    $files = $request->file('ficheiros');

    $anos = Ano::where('status', 'open')->first();
    $ano = $anos->id;

    $meses = Meses::where('status', 'current')->first();
    $m = $meses->id;


    $dch = 'dch@multitel.co.ao';
  

    $carbonInicio = Carbon::createFromFormat('Y-m-d\TH:i', $request->inicio);
    $carbonFim = Carbon::createFromFormat('Y-m-d\TH:i', $request->fim);
    $month_inicio = $carbonInicio->month;
    $month_fim = $carbonFim->month;

    if ($request->fim >= $request->inicio && $month_inicio == $month_fim && $month_inicio == $m) {
        $falta = Falta::create([
            'colaborador' => $user->id,
            'mes' => $m,
            'ano' => $ano,
            'inicio' => $request->inicio,
            'fim' => $request->fim,
            'motivo' => $request->motivo,
            'efeito' => $request->efeito,
            'progress' => 75,
            'status' => 'director',
        ]);

        if ($files) {
            foreach ($files as $file) {
                // Generate a unique file name
                $fileName = uniqid() . '_' . $file->getClientOriginalName();
                // Move the uploaded file to a directory within the storage/app/public directory
                $file->move(public_path('assets/images/users'), $fileName);


                Anexo::create([
                    'falta' => $falta->id,
                    'anexo' => $fileName,
                    'status' => 'director',
                ]);
            }
        }
        // Excluir sábados e domingos ao calcular a diferença de dias
        $inicio = Carbon::parse($request->inicio);
        $fim = Carbon::parse($request->fim);

        // Calcular o número de dias úteis (segunda a sexta-feira)
        $diffInDays = 0;
        for ($date = $inicio; $date <= $fim; $date->addDay()) {
            if (!$date->isWeekend()) { // Verifica se não é sábado ou domingo
                $diffInDays++;
            }
        }

        $diffInHours = $fim->diffInHours($inicio);

        $message = $user->name . ' Solicita Ausência de ' . $inicio . ' à ' . $fim .'('.$diffInDays.' dias e '.($diffInHours % 24).  ' horas) devido ao seguinte: ' . $request->motivo;
        $data = ['message' => $message]; // Data to be passed to the email view


        Mail::to($dch)->send(new FaltaEmail($data));
    }

    return redirect()->to('/dashboard/faltas/director');
}

public function falta_edit(Request $request)
{
   Falta::where('id',$request->falta)->update([
    'inicio'=>$request->inicio,
    'fim'=>$request->fim,
    'motivo'=>$request->motivo,
    'efeito'=>$request->efeito,
   ]);

    return redirect()->to('/dashboard/faltas/director');

}
public function anexo(Request $request)
{
    $files = $request->file('ficheiros'); // Retrieve the uploaded files
    if($files)
    {
        
    foreach ($files as $file) {
        // Generate a unique file name
        $fileName = uniqid() . '_' . $file->getClientOriginalName();
                // Move the uploaded file to a directory within the storage/app/public directory
                $file->move(public_path('assets/images/users'), $fileName);

        Anexo::create([
        'falta' => $request->falta,
        'anexo' => $fileName,
        'status'=>'director',
        ]);

    }

    }
    return redirect()->to('/dashboard/faltas/director');
}
public function falta_delete(Request $request)
{
    $falta = Falta::findOrFail($request->falta); // Using findOrFail to handle case when record is not found

   
    
    $anexos = Anexo::where('falta', $request->falta)->get();
    foreach($anexos as $anexo)
    {
        $filePath = storage_path('app/public/users/' . $anexo->anexo);

        // Check if the file exists before attempting to delete it!
        if (file_exists($filePath)) {
            // Delete the file
            unlink($filePath);
        } 
    }
    
    if ($anexos->isNotEmpty()) {
        Anexo::where('falta', $request->falta)->delete();
    }
    if ($falta->status === 'director') {
        $falta->delete();
    }
    
    return redirect()->to('/dashboard/faltas/director');
    
}

public function anexo_delete(Request $request)
{
   

    // Assuming you've imported the necessary classes at the top of your file
    
    $anexo = Anexo::find($request->anexo);
    
    if ($anexo) {
        $filePath = storage_path('app/public/users/' . $anexo->anexo);
        
        if (file_exists($filePath)) {
            // Delete the file
            unlink($filePath);
        }
    
        // Delete the record from the database
        $anexo->delete();
    
        return redirect()->to('/dashboard/faltas/director');
    } else {
        // Handle the case where the record with the given ID doesn't exist
        return redirect()->back()->with('error', 'Anexo not found');
    }
    
}

public function justificativos(Request $request)
{
    // Retrieve the director's direction
    $direction = Direccao::where('director', Auth::user()->id)->firstOrFail();

    // Retrieve departments under the director's direction
    $departamentos = Departamento::where('direccao', $direction->id)->get();

    // Retrieve available years
    $anos = Ano::get();

    // Determine the selected year (default to the first open year if not provided)
    if($request->ano)
    {
        $year=$request->ano;

    }
    else
    {
        foreach($anos as $ano)
        {
            if($ano->status == 'open')
            {
                $year=$ano->id;
            }
        }
    }
   

    // Retrieve the actual year
    $actuals = Ano::findOrFail($year);
    

    // Retrieve all collaborator IDs within the selected departments
    $todos = Meu::whereIn('departamento', $departamentos->pluck('id'))->pluck('colaborador');

    // Retrieve the faltas for the selected year and collaborators
    $faltas = Falta::whereIn('colaborador', $todos)->where('ano', $year)->get();

    // Retrieve all collaborators
    $colaboradoress = User::all();

    // Retrieve anexos associated with the faltas
    $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();

    return view('director.pages.justificativas', [
        'anos' => $anos,
        'actuals' => $actuals,
        'todos' => $todos,
        'faltas' => $faltas,
        'colaboradoress' => $colaboradoress,
        'anexos' => $anexos,
    ]);
}

public function visar(Request $request)
{
 $director=User::where('id',Auth::user()->id)->first();
 $faltas=Falta::where('id',$request->falta)->first();
 $tecnico=User::where('id',$faltas->colaborador)->first();
 $dch='dch@multitel.co.ao';


 if($faltas)
 {
     $faltas->update([
         'progress'=>$faltas->progress + 25,
         'status'=>'director',
     ]);
     $inicio = Carbon::parse($faltas->inicio);
     $fim = Carbon::parse($faltas->fim);
     $diffInHours = $fim->diffInHours($inicio);
     $diffInDays = $fim->diffInDays($inicio);

     $message = $director->name . ' Deu Seu Parecer A Ausência de '.$diffInDays.' dias e '.($diffInHours % 24).  ' horas do tecnico '.$tecnico->name.' de '.$inicio.' a '.$fim.' como motivo:'. $faltas->motivo;
     $data = ['message' => $message]; // Data to be passed to the email view
     Mail::to($dch)->send(new FaltaEmail($data));
 }

 return redirect()->to('/dashboard/justificativos/director');

}

public function preview_anexo($filename)
{
    $filePath = public_path('assets/images/users/' . $filename);

    if (file_exists($filePath)) {
        // Determine the file's extension
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        // Define an array of Content-Type mappings for different file extensions
        $contentTypes = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            // Add more mappings for other file types as needed
        ];

        // Set the Content-Type based on the file extension, or default to octet-stream
        $contentType = $contentTypes[$extension] ?? 'application/octet-stream';

        // Return the file with the appropriate Content-Type
        return response()->file($filePath, ['Content-Type' => $contentType]);
    } else {
        abort(404, 'File not found');
    }
}

public function guias(Request $request)
{
   


$ano = Ano::where('status', 'open')->firstOrFail();

$user = Auth::user();

$guias = Guia::where('colaborador', $user->id)
    ->where('ano', $ano->id)
    ->get();

$agregados=Agregado::where('colaborador',$user->id)->get();
$colaborador=User::where('id',$user->id)->first();



$meses = Meses::all();

return view('director.pages.guias', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
]);

}

public function baixa(Request $request)
{
    $colaboradores=User::where('estado','!=','inativo')->get();
    $departamentos=Departamento::get();
    $direccaos=Direccao::get();
    
    $ano = Ano::where('status', 'open')->firstOrFail();
    
    $user = Auth::user();
    
    $guias = Guia::where('ano', $ano->id)
        ->get();
    
    $agregados=Agregado::get();
    $colaborador=User::where('id',$user->id)->first();
    
    
    
    $meses = Meses::all();
    
    return view('director.pages.baixas', [
        'colaboradores' => [$user],
        'anos' => $ano,
        'meses' => $meses,
        'guias' => $guias,
        'agregados'=>$agregados,
        'colaborador'=>$colaborador,
        'colaboradores'=>$colaboradores,
        'departamentos'=>$departamentos,
        'direccaos'=>$direccaos,
    ]);
}
public function baixa_aprovados(Request $request)
{
    $colaboradores=User::where('estado','!=','inativo')->get();
$departamentos=Departamento::get();
$direccaos=Direccao::get();

$ano = Ano::where('status', 'open')->firstOrFail();

$user = Auth::user();

$guias = Guia::where('ano', $ano->id)
    ->get();

$agregados=Agregado::get();
$colaborador=User::where('id',$user->id)->first();



$meses = Meses::all();

return view('director.pages.baixa_aprovadas', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
    'colaboradores'=>$colaboradores,
    'departamentos'=>$departamentos,
    'direccaos'=>$direccaos,
]);

}



public function baixa_assinado(Request $request)
{
    $dch = 'dch@multitel.co.ao';
  
    $current=User::where('id',Auth::user()->id)->first();
    // Retrieve the guia data
    $guia = Guia::where('id', $request->guia)->first();
    $colaborador=User::where('id',$guia->colaborador)->first()->name;
    if($guia->colaborador == $guia->beneficiario)
    {
        $message = "{$current->name} Assinou solicitação de Baixa Médica para consulta de {$guia->consulta} de {$colaborador} para o dia {$guia->marcacao}";
      
        

    }
    else
    {
        $beneficiario=Agregado::where('id',$guia->beneficiario)->first();
        $message = "{$current->name} Assinou solicitação de Baixa Médica para consulta de {$guia->consulta} de {$beneficiario->agregado} {$beneficiario->grau} de {$colaborador} para o dia {$guia->marcacao}";
      

    }
    
    $signature = Signature::where('colaborador', Auth::user()->id)->first();
    // Check if $recibo is null
    if (!$guia) {
        // Handle the case where $recibo is null, for example, by returning an error message or redirecting
        return redirect()->back()->with('error', 'Recibo not found');
    }
    $sign = $signature->signature;
     // Load the original PDF
    $originalPdfPath = public_path('assets/images/users/' . $guia->anexo);
    // Create an instance of Fpdi using Tcpdf
    $pdf = new Fpdi();
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Add a page from the original PDF
    $pageCount = $pdf->setSourceFile($originalPdfPath);
    $templateId = $pdf->importPage(1);
    $pdf->AddPage();
    $pdf->useTemplate($templateId);

    // Load the user's signature image
    $signaturePath = public_path('assets/images/users/' . $sign);
    // Calculate the position and size for the image
    $newX = 90;    // Adjust this value for the X-coordinate
    $newY = 140;    // Adjust this value for the Y-coordinate
    $newWidth = 40;  // Adjust this value for the width
    $newHeight = 40;  // Adjust this value for the height
    // Add the signature image to the PDF
    $pdf->Image($signaturePath, $newX, $newY, $newWidth, $newHeight);
    // Generate a new PDF with the signature
    $newPdfFilename = 'guia_assinado_'.$guia->colaborador. time() . '.pdf'; // Change this to your desired filename
    $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
    $pdf->Output($signedPdfPath, 'F');
    // Replace the original file with the signed PDF
    if (file_exists($signedPdfPath)) {
        // Delete the original file
        unlink($originalPdfPath);
    }
     // Update the database record in the 'Recibo' model
    
     $guia->update(['anexo'=>$newPdfFilename,'progress'=>$guia->progress+25]);

            
        $data = ['message' => $message]; // Data to be passed to the email view
    
           Mail::to($dch)->send(new GuiaEmail($data));

     return back();


}

public function processos_direccao()
{
    $direccao=Direccao::where('director',Auth::user()->id)->first();
    $colaboradores=User::where('estado','!=','inativo')->get();
    $processos=Processo::where('direccao',$direccao->id)->get();
    return view('director.pages.processos_internos', [
        'processos'=>$processos,
        'colaboradores'=>$colaboradores
    ]);
}

public function processos_peloro()
{
    $colaboradores=User::where('estado','!=','inativo')->get();
    $processos = Processo::where('aprovacao', Auth::user()->funcao)
    ->orWhere('aprovacao', Auth::user()->id)
    ->get();
    return view('director.pages.processos_pelorio', [
        'processos'=>$processos,
        'colaboradores'=>$colaboradores
    ]);
}



public function processos_elaborar(Request $request)
{
    $qualidade = 'manuel.dala@multitel.co.ao';
    $processo = Processo::where('id', $request->processo)->first();
    $director = User::where('id', Auth::user()->id)->first();
    $signature = Signature::where('colaborador', Auth::user()->id)->first();
    $sign = $signature->signature;
    $direccao = Direccao::where('director', Auth::user()->id)->first();
    $funcao = $direccao->direccao;

    // Check the length of $funcao and break it into multiple lines if it's too long
    
    // Get the current date and time
    $now = Carbon::now();
    $dataActual = $now->format('d/m/Y');
    
    // Load the original PDF
    $originalPdfPath = public_path('assets/images/users/' . $processo->anexo);
    
    // Load the user's signature image
    $signaturePath = public_path('assets/images/users/' . $sign);
    
    // Create a new PDF instance
    $pdf = new Fpdi();
    
    // Get the total number of pages in the original PDF
    $pageCount = $pdf->setSourceFile($originalPdfPath);
    
    // Loop through all pages of the original PDF
    for ($page = 1; $page <= $pageCount; $page++) {
        $templateId = $pdf->importPage($page);
        
        // Determine the original page's orientation (portrait or landscape)
        $size = $pdf->getTemplateSize($templateId);
        $width = $size['width'];
        $height = $size['height'];
        
        // Increase the width to avoid cutting content
        $pageWidth = $width + 5; // Increase the width by 5 units (adjust as needed)
        
        // Add a page with the original page's orientation and increased width
        $pdf->AddPage(($width > $height) ? 'L' : 'P', [$pageWidth, $height]);
        $pdf->useTemplate($templateId);
        
        // Add the signature image only to the second page
        if ($page === 2) {
            $signatureWidth = 40; // Reduce the width to make the signature smaller
            $signatureHeight = 24; // Reduce the height to maintain aspect ratio
            $newX = 100;
            $newY = 105;
            
            // Add the smaller signature image to the second page
            $pdf->Image($signaturePath, $newX, $newY, $signatureWidth, $signatureHeight);

            // Add the $funcao and $dataActual variables to the second page
            $pdf->SetXY(70, 100); // Adjust the X and Y coordinates for the desired position
            $pdf->Cell(100, 10, $funcao, 0, 0, 'C');
            $pdf->SetXY(60, 125); // Adjust the X and Y coordinates for the desired position
            $pdf->Cell(100, 10, $dataActual, 0, 0, 'C');
        }
    }
    
    // Generate a new PDF with the signatures
    $newPdfFilename = 'processo_elab' . time() . '.pdf';
    $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
    $pdf->Output($signedPdfPath, 'F');
    
    // Replace the original file with the signed PDF
    if (file_exists($signedPdfPath)) {
        // Delete the original file
        unlink($originalPdfPath);
    }
    
    $processo->update(['elaboracao' => Auth::user()->id, 'progress' => $processo->progress + 25, 'anexo' => $newPdfFilename]);
    
    $message = "{$director->name} Assinou o Processo referente  {$processo->titulo}";
    $data = ['message' => $message]; // Data to be passed to the email view
    Mail::to($qualidade)->send(new ProcessoEmail($data));
    
    return back();
}
public function processos_peloro_aprovar(Request $request)
{
    $qualidade = 'manuel.dala@multitel.co.ao';
    $processo = Processo::where('id', $request->processo)->first();
    $signature = Signature::where('colaborador', Auth::user()->id)->first();
    $sign = $signature->signature;
   $funcao = $processo->aprovacao;

    // Check the length of $funcao and break it into multiple lines if it's too long
    
    // Get the current date and time
    $now = Carbon::now();
    $dataActual = $now->format('d/m/Y');
    
    // Load the original PDF
    $originalPdfPath = public_path('assets/images/users/' . $processo->anexo);
    
    // Load the user's signature image
    $signaturePath = public_path('assets/images/users/' . $sign);
    
    // Create a new PDF instance
    $pdf = new Fpdi();
    
    // Get the total number of pages in the original PDF
    $pageCount = $pdf->setSourceFile($originalPdfPath);
    
    // Loop through all pages of the original PDF
    for ($page = 1; $page <= $pageCount; $page++) {
        $templateId = $pdf->importPage($page);
        
        // Determine the original page's orientation (portrait or landscape)
        $size = $pdf->getTemplateSize($templateId);
        $width = $size['width'];
        $height = $size['height'];
        
        // Increase the width to avoid cutting content
        $pageWidth = $width + 5; // Increase the width by 5 units (adjust as needed)
        
        // Add a page with the original page's orientation and increased width
        $pdf->AddPage(($width > $height) ? 'L' : 'P', [$pageWidth, $height]);
        $pdf->useTemplate($templateId);
        
        // Add the signature image only to the second page
        if ($page === 2) {
            $signatureWidth = 40; // Reduce the width to make the signature smaller
            $signatureHeight = 24; // Reduce the height to maintain aspect ratio
            $newX = 250;
            $newY = 105;
            
            // Add the smaller signature image to the second page
            $pdf->Image($signaturePath, $newX, $newY, $signatureWidth, $signatureHeight);

            // Add the $funcao and $dataActual variables to the second page
            $pdf->SetXY(220, 100); // Adjust the X and Y coordinates for the desired position
            $pdf->Cell(100, 10, $funcao, 0, 0, 'C');
            $pdf->SetXY(220, 125); // Adjust the X and Y coordinates for the desired position
            $pdf->Cell(100, 10, $dataActual, 0, 0, 'C');
        }
    }
    
    // Generate a new PDF with the signatures
    $newPdfFilename = 'processo_aprovado' . time() . '.pdf';
    $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
    $pdf->Output($signedPdfPath, 'F');
    
    // Replace the original file with the signed PDF
    if (file_exists($signedPdfPath)) {
        // Delete the original file
        unlink($originalPdfPath);
    }
    
    $processo->update(['aprovacao' => Auth::user()->id, 'progress' => $processo->progress + 25, 'anexo' => $newPdfFilename]);
    
    $message = "{$funcao} Assinou o Processo referente  {$processo->titulo}";
    $data = ['message' => $message]; // Data to be passed to the email view
    Mail::to($qualidade)->send(new ProcessoEmail($data));
    
    return back();
}
/////////////////////////// solicitações de transporte
public function pedidos($month)
{

    $viaturas=Viatura::where('status','open')->get();
    $ano=Ano::where('status','open')->first();
    $meses=Meses::get();
    $actual = Meses::where('mes', $month)->first();
    $direccao=Direccao::where('director',Auth::user()->id)->first();
    $pedidos = Pedido::where('mes', $actual->id)
    ->where('ano', $ano->id)
    ->whereIn('direccao', [$direccao->id])
    ->get();
    $colaboradores=User::where('estado','!=','inativo')->get();
    $etinerarios=Etinerario::get();
    $passageiros=Passageiro::get();
    $departamentos=Departamento::get();

        return response()
    ->view('director.pages.pedidos', [
        'viaturas' => $viaturas,
        'pedidos'=>$pedidos,
        'meses'=>$meses,
        'colaboradores'=>$colaboradores,
        'etinerarios'=>$etinerarios,
        'passageiros'=>$passageiros,
        'actual'=>$actual,
        'departamentos'=>$departamentos,
      
    ])
    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
    ->header('Pragma', 'no-cache');

 

  
}
public function transporteAction(Request $request)
{
    try {
        $pedido = Pedido::findOrFail($request->pedido);
        $motivo='';
        $email='';
        $user=User::where('id',$pedido->solicitante)->first();

        $progress = ($request->approvalStatus === 'recusar') ? 0 : 50;

        if($progress == 0)
        {
            $motivo=$request->motivo;
        }
        else
        {
            $motivo='open';
        }

        $updateData = [
            'progress'   => $progress,
            'status'     =>$motivo,
        ];

        $pedido->update($updateData);

        if($progress == 50)
        {
            $message = Auth::user()->name . " Solicita aprovação para O Pedido de Transporte de {$user->name}";
            $email='departamento_adminstrativo@multitel.co.ao';
        }
        else
        {
            $message = Auth::user()->name . " Rejeitou seu pedido de Transporte Pelo seguinte:{$request->motivo}";
            $email=$user->email;

        }
        $data = ['message' => $message];
       // $email='manueljosedala@hotmail.com';
        
        
    
        // Send the email to the user with the new secret code
        Mail::to($email)->send(new TransporteEmail($data));

        

        

        return back()->with('success', 'Pedido updated successfully.');
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $exception) {
        return back()->with('error', 'Pedido not found.');
    } catch (\Exception $exception) {
        return back()->with('error', 'An error occurred while updating the pedido.');
    }
}

public function meritos($month)
{
    try {
     
    $ano=Ano::where('status','open')->first();
    $meses=Meses::get();
    $actual = Meses::where('mes', $month)->first();
    if(Auth::user()->funcao == 'CTO' || Auth::user()->funcao == 'CEO')
    {
        $direccao=Direccao::get();
        $departamentos = Departamento::get();

    }
    else
    {
        $direccao=Direccao::where('director',Auth::user()->id)->first();
        $departamentos = Departamento::whereIn('direccao', [$direccao->id])->get();

    }
   
    if(Auth::user()->funcao == 'CTO')
    {

        $peticaos = Peticao::where('mes', $actual->id)
        ->where('ano', $ano->id)
        ->where('area','tecnica')
        ->where('progress','!=',10)
         ->where('progress','!=',30)
        ->get();

    }
    elseif(Auth::user()->funcao == 'CEO')
    {
        $peticaos = Peticao::where('mes', $actual->id)
    ->where('ano', $ano->id)
    ->where('progress','!=',10)
    ->where('progress','!=',30)
    ->get();

    }
    else
    {
        $peticaos = Peticao::where('mes', $actual->id)
    ->where('ano', $ano->id)
    ->whereIn('direccao', [$direccao->id])
    ->get();

    }
    
    $colaboradores=User::where('estado','!=','inativo')->get();
    
        $peticaoIds = $peticaos->pluck('id')->toArray();
        $demandas = Demanda::whereIn('peticao', $peticaoIds)->get();

        $demandaIds = $demandas->pluck('id')->toArray();
        $similares = Similare::whereIn('demanda', $demandaIds)->get();

        if (Auth::user()->hasRole('director') && Auth::user()->estado != 'inativo') {
            if(Auth::user()->funcao == 'CTO')
            {
                return response()->view('director.pages.meritos_cto', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'actual' => $actual,
                    'departamentos' => $departamentos,
                    'peticaos' => $peticaos,
                    'demandas' => $demandas,
                    'similares' => $similares,
                ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                    ->header('Pragma', 'no-cache');

            }
            elseif(Auth::user()->funcao == 'CEO')
            {
                return response()->view('director.pages.meritos_ceo', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'actual' => $actual,
                    'departamentos' => $departamentos,
                    'peticaos' => $peticaos,
                    'demandas' => $demandas,
                    'similares' => $similares,
                ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                    ->header('Pragma', 'no-cache');

            }
            else
            {
                return response()->view('director.pages.meritos', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'actual' => $actual,
                    'departamentos' => $departamentos,
                    'peticaos' => $peticaos,
                    'demandas' => $demandas,
                    'similares' => $similares,
                ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                    ->header('Pragma', 'no-cache');

            }
            
        }
    } catch (\Exception $e) {
        // Log or handle the exception
        // For example: Log::error($e->getMessage());
        // Or: return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function merito_action(Request $request)
{
    $peticao=Peticao::where('id',$request->peticao)->first();
    $peticao->update(['actual'=>'director','data_up'=>$peticao->updated_at]);
    $colaborador=User::where('id',Auth::user()->id)->first();
    $tecnico=User::where('id',$peticao->solicitante)->first();
    if($request->opt== 'aprovar')
    {
        $peticao->update(['progress'=>$peticao->progress + 20,'director'=>$peticao->updated_at]);

        ///// mensagem para logistica ////////////
        $message="Director {$colaborador->name} solicita aprovação do pedido de compra :{$peticao->descricao}";
      
    

        $data = ['message' => $message]; // Data to be passed to the email view
    
        Mail::to($colaborador->email)->send(new MeritoMail($data));

        //////// mensagem para o tecnico ////////////
        $message="Director {$colaborador->name}  aprovou seu  do pedido de compra :{$peticao->descricao}";
      
    

        $data = ['message' => $message]; // Data to be passed to the email view
    
        Mail::to($tecnico->email)->send(new MeritoMail($data));
    }
    else
    {
        $peticao->update(['progress'=>0]);
        //////////// mensagem para o tecnico //////////////
        $message="Director {$colaborador->name}  Rejeitou seu  do pedido de compra :{$peticao->descricao}";
      
    

        $data = ['message' => $message]; // Data to be passed to the email view
    
        Mail::to($tecnico->email)->send(new MeritoMail($data));
    }
   

    return back();

}

public function pelorio_action(Request $request)
{
    $peticao = Peticao::find($request->peticao);
    $tecnico=User::where('id',$peticao->solicitante)->first();

    if (!$peticao) {
        // Handle case where Peticao with the given ID is not found
        return back()->withErrors(['error' => 'Peticao not found']);
    }

    $userFuncao = Auth::user()->funcao;

    if ($userFuncao == 'CTO' || $userFuncao == 'CEO') {
        $peticao->update([
            'actual'   => strtolower($userFuncao),
            'data_up'  => $peticao->updated_at,
            'progress' => ($request->opt == 'aprovar') ? $peticao->progress + 10 : 0,
        ]);
        if($userFuncao == 'CTO')
        {
            $peticao->update(['cto'=>$peticao->updated_at]);
        }else{
            $peticao->update(['ceo'=>$peticao->updated_at]);

        }

        $message="{$userFuncao}  Deu Um Parecer ao seu  do pedido de compra :{$peticao->descricao}";
      
    

        $data = ['message' => $message]; // Data to be passed to the email view
    
        Mail::to($tecnico->email)->send(new MeritoMail($data));
    }

    return back();
}

public function director_tasks()
{
    $trimestres=Trimestre::where('status','=','open')->get();
    $evidencias=Evidencia::get();
   
    foreach($trimestres as $trimestre)
    {
        $objectivos=Objectivo::where('trimestre','=',$trimestre->id)->get();
        $trimestre=$trimestre->id;
        
    }
    $provas=Prova::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();
    $objectos=Objecto::where('colaborador','=',Auth::user()->id)->where('trimestre','=',$trimestre)->get();

    $colaboradores=User::where('estado','!=','inativo')->where('id','=',Auth::user()->id)->get();
    $meus=Meu::where('colaborador','=',Auth::user()->id)->get();
    $tarefas=Tarefa::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();
    $solicitacaos=Solicitacao::where('colaborador','=',Auth::user()->id)->get();
    return view('director.pages.director_task',[
        'colaboradores'=> $colaboradores,
        'meus'=>$meus,
        'tarefas'=>$tarefas,
        'objectivos'=>$objectivos,
        'objectos'=>$objectos,
        'evidencias'=>$evidencias,
        'provas'=>$provas,
        'solicitacaos'=>$solicitacaos,
    ]);
}

public function enviar_prova_director(Request $request)
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trim)
        {
         $trimestre=$trim->id;
        }
       $objectos=Objecto::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestre)->get();
       $tarefas=Tarefa::where('trimestre','=',$trimestre)->where('colaborador','=',$request->colaborador)->get();
       $somatorio=0;
       $all=0;
       $resultado=0;
       $final=0;
       foreach($objectos as $objecto)
       {
        foreach($tarefas as $tarefa)
        {
           if ($tarefa->objectivo == $objecto->objectivo)
           {
            
           
            $somatorio=$tarefa->execucao + $somatorio;
            $all=$all +1;
            
           }
          
          
           
        }
        
        // ate aqui tens o somatorio dos niveis de execucao//

        
        if($all > 0)
        {
            $resultado=$somatorio/$all;
        }
        Objecto::where('id','=',$objecto->id)->update([

            'nota'=>$resultado,

        ]);
        $somatorio=0;
        $all=0;
        $resultado=0;
     
       
       }

       $updates=Objecto::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestre)->get();

       
      
       $final=$updates->sum('nota')/$updates->count();      
       Prova::create([
        'colaborador' => $request->colaborador,
        'trimestre' => $trimestre,
        'status'=>'tecnico',
        'nota'=>$final,
    ]);

       return back();
      
    }
    public function add_tarefa_mine(Request $request)
    {
       
        $tarefas=Tarefa::where('colaborador','=',Auth::user()->id)->where('objectivo','=',$request->objectivo)->get();
        $exist=Tarefa::where('colaborador','=',Auth::user()->id)->where('objectivo','=',$request->objectivo)->where('tarefa','=',$request->tarefa)->count();
       $peso=100/($tarefas->count() +1);

       if($exist <=0)
       {

        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimestre=$trimestre->id;
        }
        $request->validate([
            'tarefa' => ['required', 'max:255',],
        ]);

        $tarefa = Tarefa::create([
            'colaborador' => Auth::user()->id,
            'objectivo' => $request->objectivo,
            'tarefa' => $request->tarefa,
            'trimestre' => $trimestre,
            'peso' => $peso,
            'execucao'=>0
            
        ]);
        foreach($tarefas as $tarefa)
        {
            Tarefa::where('id','=',$tarefa->id)->update(['peso'=>$peso]);
        }

       }


        

        return back();
        
    }

    public function delete_evidencia_director(Request $request)
    {
        Evidencia::where('id','=',$request->evidencia)->delete();
        return back();
    }

    public function update_tarefa_dir(Request $request)
    {
        if($request->avatar == null)
        {
            $request->validate([
                'tarefa' => ['required', 'max:255', 'min:5'],
            ]);

            Tarefa::where('id','=',$request->task)->update([
                'tarefa'=>$request->tarefa,
                'execucao'=>$request->execucao
            ]);
        }
        else
        {
            $request->validate([
                'tarefa' => ['required', 'max:255', 'min:5'],
            ]);

            Tarefa::where('id','=',$request->task)->update([
                'tarefa'=>$request->tarefa,
                'execucao'=>$request->execucao
            ]);
            $avatar = time() . '_' . $request->file('avatar')->getClientOriginalName();
            $request->file('avatar')->move(public_path('assets/images/users'), $avatar);


        Evidencia::create([
            'tarefa' => $request->task,
            'avatar' => $avatar,
            'descricao'=>$request->descricao,
        ]);
        }

        return back();
    }

    public function delete_tarefa_dir(Request $request)
    {
        $evidencias=Evidencia::where('tarefa','=',$request->tarefa)->get();
        if ($evidencias->count() > 0)
        {
            foreach($evidencias as $evidencia)
            {

                if ($evidencia->tarefa == $request->tarefa)
                {
                    Evidencia::where('tarefa','=',$request->tarefa)->delete();
                }



            }

            Tarefa::where('id','=',$request->tarefa)->delete();
            

        }
        else
        {
            Tarefa::where('id','=',$request->tarefa)->delete();

        }

        return back();
        
    }

    public function director_avaliacao(Request $request)
    {
        $anos=Ano::get();
        $year=0;
        $trim=0;
        $direction=0;
        $direccaos=Direccao::where('director','=',Auth::user()->id)->get();
        foreach ($direccaos as $direccao)
        {
            $direction=$direccao->id;
        }


        if($request->ano == null)
        {
            foreach($anos as $ano)
            {
                if($ano->status == 'open')
                {
                    $year=$ano->ano;
                }
            }

        }
        else

        {
            $year=$request->ano;
        }

        $trimestres=Trimestre::where('ano','=',$year)->get();
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
       
        $colaboradores=User::where('estado','!=','inativo')->where('id',Auth::user()->id)->get();
        $tarefas=Tarefa::where('colaborador',Auth::user()->id)->get();
        $objectivos=Objectivo::get();
        $objectos=Objecto::get();
        $resultados=Resultado::get();
        $results=Resultado::where('trimestre','=',$trim)->get();
        $provas=Prova::get();
        $results=Resultado::where('trimestre','=',$trim)->get();
        $actuals=Ano::where('ano','=',$year)->get();
        $feedbacks=Feedback::where('colaborador','=',Auth::user()->id)->get();
        $solicitacaos=Solicitacao::where('colaborador','=',Auth::user()->id)->get();
        return view('director.pages.director_avaliacao',[
          
            'colaboradores'=>$colaboradores,
            'tarefas'=>$tarefas,
            'trimestres'=>$trimestres,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'provas'=>$provas,
            'resultados'=>$resultados,
            'results'=>$results,
            'direccaos'=>$direccaos,
            'anos'=>$anos,
            'actuals'=>$actuals,
            'feedbacks'=>$feedbacks,
            'solicitacaos'=>$solicitacaos,

        ]);
    }


    public function kpi()
{
    $trimestre = Trimestre::where('status', 'open')->first();
    $meses = Meses::all();
    $anos = Ano::get();
    $actuals = Ano::where('ano', '=', $trimestre->ano)->get();
    $direccao = Direccao::where('director',Auth::user()->id)->first();
    $departamentos = Departamento::where('direccao',$direccao->id)->get();
    $indicadores = Indicador::where('ano', $trimestre->ano)->where('direccao',$direccao->id)->get();
    $indics = Indicador::where('ano', $trimestre->ano)->where('direccao',$direccao->id)->pluck('id');
    $indices = Indice::whereIn('indicador', $indics)->get();
    $kpis = Kpi::get();

    foreach ($kpis as $kpi) {
        $total = $indices->where('data', $kpi->data)->count();
        $realizados = $indices->where('data', $kpi->data)->where('realizado', '!=', '-1')->count();
        $kpi->percentual_conclusao = $total > 0 ? ($realizados / $total) * 100 : 0;
    }

    return view('director.pages.kpi', [
        'anos' => $anos,
        'meses' => $meses,
        'actuals' => $actuals,
        'departamentos' => $departamentos,
        'direccao' => $direccao,
        'indicadores' => $indicadores,
        'indices' => $indices,
        'kpis' => $kpis
    ]);
}



}
