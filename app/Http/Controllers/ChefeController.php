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
use App\Models\Evidencia;
use App\Models\Prova;
use App\Models\Ano;
use App\Models\Resultado;
use App\Models\Resposta;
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
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use PDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\CorporateEmail;
use App\Mail\FaltaEmail;
use setasign\Fpdi\Tcpdf\Fpdi;
use Illuminate\Support\Facades\Storage;


class ChefeController extends Controller
{
    //
   //
   public function tarefas_chefe()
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

       $colaboradores=User::where('id','=',Auth::user()->id)->get();
       $meus=Meu::where('colaborador','=',Auth::user()->id)->get();
       $tarefas=Tarefa::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();
       return view('chefe.pages.chefe_tarefas',[
           'colaboradores'=> $colaboradores,
           'meus'=>$meus,
           'tarefas'=>$tarefas,
           'objectivos'=>$objectivos,
           'objectos'=>$objectos,
           'evidencias'=>$evidencias,
           'provas'=>$provas
       ]);
   }

   public function add_tarefa_chefe(Request $request)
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


       

       return redirect()->to('/dashboard/tarefas_chefe');
       
   }
    public function ajustar_tarefa_chefe(Request $request)
    {
        if($request->opt == 'ajustar')
        {
            dd('ajustando manualment');
        }
        else
        {
            $i=0;
            $size=count($request->tarefa);
            $peso=100/$size;
            
            $diferencial=100%$size;
          
            if ($diferencial == 1)
            {
                $peso=1;
            }
           

            for($i=0; $i < $size; $i ++)
            {
                
                $tarefa[$i] = Tarefa::where('id','=',$request->tarefa[$i])->update([
                    'peso'=>$peso,
                ]);
                
    
            }
        }

        return redirect()->to('/dashboard/tarefas_chefe');
    }

    public function update_tarefa_chefe(Request $request)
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
            'descricao'=>$request->desc,
        ]);
        }

        return redirect()->to('/dashboard/tarefas_chefe');
    }
    public function delete_evidencia_chefe(Request $request)
    {
        Evidencia::where('id','=',$request->evidencia)->delete();
        return redirect()->to('/dashboard/tarefas_chefe');
    }

   
    public function delete_tarefa_chefe(Request $request)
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

        return redirect()->to('/dashboard/tarefas_chefe');
        
    }

    ////////////////////////
    public function avaliacao(Request $request)
    {
        $anos=Ano::get();
        $year=0;
        $trim=0;
        $departament=[];
        $i=0;
        $departamentos=Departamento::where('chefe','=',Auth::user()->id)->get();
        foreach($departamentos as $departamento)
        {
            $departament[$i]=$departamento->id;
            $i++;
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
        $colabs = User::where('estado', '!=', 'inativo')
        ->orderBy('name') // Order by name
        ->get();

    $colabIds = $colabs->pluck('id');
    $meus=Meu::whereIn('departamento',$departament)
    ->where('colaborador','!=',Auth::user()->id)
    ->whereIn('colaborador', $colabIds)
    ->join('users', 'meus.colaborador', '=', 'users.id') // Join users table
    ->orderBy('users.name') // Order by name
    ->get();

         $colaboradores=User::where('estado','!=','inativo')->get();
        $tarefas=Tarefa::get();
        $objectivos=Objectivo::where('trimestre','=',$trim)->get();
        $objectos=Objecto::get();
        $resultados=Resultado::get();
        $results=Resultado::where('trimestre','=',$trim)->get();
        $provas=Prova::get();
        $results=Resultado::where('trimestre','=',$trim)->get();
        $actuals=Ano::where('ano','=',$year)->get();
        $feedbacks=Feedback::get();
        return view('chefe.pages.avaliacao',[
            'meus'=>$meus,
            'colaboradores'=>$colaboradores,
            'tarefas'=>$tarefas,
            'trimestres'=>$trimestres,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'provas'=>$provas,
            'resultados'=>$resultados,
            'results'=>$results,
            'anos'=>$anos,
            'actuals'=>$actuals,
            'feedbacks'=>$feedbacks,

        ]);
    }

    /////////////////////////////////
    public function revisao(Request $request)
    {
        $trimestret=0;
        $evidencias=Evidencia::get();
        $aspectos=Aspecto::get();
        $objectivos=Objectivo::get();
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {

            $trimestret=$trimestre->id;

        }
        $colaboradores=User::where('id','=',$request->colaborador)->get();
        $objectos=Objecto::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();
        $tarefas=Tarefa::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestret)->get();
        return view('chefe.pages.revisao',[
            'colaboradores'=>$colaboradores,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
            'evidencias'=>$evidencias,
            'objectivos'=>$objectivos,
            'aspectos'=>$aspectos
           
        ]); 

    }
    public function avaliar_chefe(Request $request)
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
            'obs'=>'coordenador'
            
            
        ]);
        
        return redirect()->to('/dashboard/avaliacao_chefe');   
        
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
        $colaboradores=User::where('id','=',$request->colaborador)->get();
        $objectos=Objecto::where('trimestre','=',$trimestret)->where('colaborador','=',$request->colaborador)->get();
        $tarefas=Tarefa::where('colaborador','=',$request->colaborador)->where('trimestre','=',$trimestret)->get();
        return view('chefe.pages.revisao',[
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
    public function enviar_prova_chefe(Request $request)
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

       return redirect()->to('/dashboard/tarefas_chefe');
      
    }
    public function feedback(Request $request)
    {
      
      Feedback::create([
            'colaborador' => Auth::user()->id,
            'trimestre' => $request->trimestre,
            'feedback' => $request->feedback,
            'motivo'=>$request->motivo,
            'status'=>50,
                
            
        ]);

        return redirect()->to('/dashboard/avaliacao_chefe');  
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

return view('chefe.pages.guias', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
]);

}
public function ferias(Request $request)
{
    $anos=Ano::where('status','open')->first();
    $y=$anos->id;

    $colaboradores=User::where('estado','!=','inativo')->where('id','=',Auth::user()->id)->get();
    $ferias=Ferias::where('colaborador','=',Auth::user()->id)->get();
    $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',Auth::user()->id)->get();
    
    return view('chefe.pages.ferias',[
        'colaboradores'=>$colaboradores,
        'ferias'=>$ferias,
        'agendas'=>$agendas,
      

    ]);
}
 public function solicita(Request $request)
 {
     $meus = Meu::where('colaborador', Auth::user()->id)->get();

     if ($meus->isEmpty()) {
         // Handle the case where no records are found
         dd('colaborador não encontrado');
         // For example: return an error message or perform a redirect
     }
     
     $dir = $meus->first()->direccao;
     $direccao = Direccao::find($dir);
     
     if (!$direccao) {
         // Handle the case where the related department is not found
         dd('direccao não encontrada');
     }
     
     $directo = $direccao->director;
     $director = User::find($directo);
     
     if (!$director) {
         // Handle the case where the coordinator is not found
         
         dd('director não encontrado');
     }
     
     $email_d = $director->email;
    
   
    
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

             // Check if the same request already exists
         $exist = Ferias::where('colaborador', Auth::user()->id)
             ->where('ano', $ano)
             ->where('inicio', $request->inicio)
             ->where('fim', $request->fim)
             ->where('status', 'tecnico')
             ->where('motivo', $request->motivo)
             ->first();
          
            // Create a new Solicitacao record with provided data
            if (!$exist) {

             Ferias::create([
                 'colaborador' => Auth::user()->id,
                 'ano' => $ano,
                 'inicio' => $request->inicio,
                 'fim' => $request->fim,
                 'progress' => 50,
                 'status' => 'coordenador',
                 'motivo' => $request->motivo
             ]);

             $message=Auth::user()->name. ' Solicita '.$diasUteis. ' Dias de Férias ';
       

             $dados = [
                 $message,
               
    
    
    
                 ];
               
    
             Mail::to($email_d)->send(new CorporateEmail($dados));

            }
            else {
             return back();
         }
         

         }
         

     }

         }


         
       

    

     return back();

 }
 public function chefe_avaliacao(Request $request)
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
     $meus=Meu::where('colaborador','=',Auth::user()->id)->get();
     $colaboradores=User::where('estado','!=','inativo')->get();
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
     return view('chefe.pages.chefe_avaliacao',[
         'meus'=>$meus,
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
 public function solicitacao(Request $request)
{
    // Retrieve departments where the current user is the chief
    $departamentos = Departamento::where('chefe', Auth::user()->id)->pluck('id')->toArray();
    
    // Retrieve the open year
    $ano = Ano::where('status', 'open')->first();

    // Ensure $ano is not null before accessing its properties
    if ($ano) {
        $year = $ano->ano;

        // Retrieve the IDs of users in departments managed by the current user but exclude the current user
        $todos = Meu::whereIn('departamento', $departamentos)
                     ->where('colaborador', '!=', Auth::user()->id)
                     ->pluck('colaborador');

        // Retrieve vacation requests for users in the retrieved departments for the given year
        $solicitacaos = Ferias::whereIn('colaborador', $todos)
                              ->where('ano', $year)
                              ->get();

        // Retrieve all users
        $colaboradoress = User::get();

        // Return the view with the necessary data
        return view('chefe.pages.solicitacao', [
            'anos' => $ano,
            'todos' => $todos,
            'solicitacaos' => $solicitacaos,
            'colaboradoress' => $colaboradoress,
        ]);
    } else {
        // Handle the case where no open year is found
        // You might want to redirect the user or display an error message
        return redirect()->back()->with('error', 'No open year found.');
    }
}
public function parecer(Request $request)
   {
    $meus = Meu::where('colaborador', Auth::user()->id)->get();

        if ($meus->isEmpty()) {
            // Handle the case where no records are found
            dd('colaborador não encontrado');
            // For example: return an error message or perform a redirect
        }
        
        $dir = $meus->first()->direccao;
        $direcao = Direccao::find($dir);
        
        if (!$direcao) {
            // Handle the case where the related department is not found
            dd('direccao não encontrada');
        }
        
        $direciona = $direcao->director;
        $director = User::find($direciona);
        
        if (!$director) {
            // Handle the case where the coordinator is not found
            
            dd('director não encontrado');
        }
        
        $email_d = $director->email;
    
    

    $solicitacao =Ferias::where('id', $request->solicitacao)->first();
    $colaborador = User::find($solicitacao->colaborador);
    $tecnico = $colaborador->name;
    $genero = $colaborador->genero;
    $tecnico_email = $colaborador->email;

   
    if ($solicitacao) {
    
    $newProgress = $solicitacao->progress + $request->progress;
   
    
    if ($request->has('motivo') && $request->motivo === null) {
        $request->motivo = 'Nada A Ser Declarado';
    }
 
    $newMotivo = $solicitacao->motivo . '|' . $request->motivo;

   
    $solicitacao->update([
        'progress' => $newProgress,
        'status' => 'coordenador',
        'motivo' => $newMotivo,
    ]);

    if($newProgress == 0)
    {

        $message=$tecnico. ' A Sua Solicitação Para Férias Foi Negada Pelo Seu Coordenadr';

    }
    else{
        /* mensagem para o DIretor*/
        if($genero == 'femenino')
        {
            $message='Cara Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pelo Seu Chefe de Departamento,Aprovação Em Curso Pelo Seu Director';
        }
        else{
            $message='Caro Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Aprovada Pelo Seu Chefe de departamento,Aprovação Em Curso Pelo Seu Director';
        }

        $mess=Auth::user()->name. ' Aprovou Pedido de Férias de '.$tecnico;
        $dado = [$mess];
        Mail::to($email_d)->send(new CorporateEmail($dado));
        
    }
    /* mensagem para o colaborador*/
    $dados = [$message];

    Mail::to($tecnico_email)->send(new CorporateEmail($dados));



    return redirect()->to('/dashboard/chefe_solicitacao')
                     ->with('success', 'Solicitation updated successfully.');
} else {
    return redirect()->to('/dashboard/chefe_solicitacao')
                     ->with('error', 'Solicitation not found.');
}

    
     


   }

   //////////////////////////////////////////////////////////////
    /* Adicionado por Provera Samuel */
    public function falta(Request $request)
    {
       
    
    
    $ano = Ano::where('status', 'open')->firstOrFail();
    
    $user = Auth::user();
    
    $faltas = Falta::where('colaborador', $user->id)
        ->where('ano', $ano->id)
        ->get();
    
    
    $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();
    
    $meses = Meses::all();
    
    return view('chefe.pages.faltas', [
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

    $meus = Meu::where('colaborador', $user->id)->get();
    $departamento = Departamento::find($meus->first()->departamento);
    ////////////////////// own chefe ///////////////////
    $chefe = User::find($departamento->chefe);
    $chefe_email = $chefe->email;

    $direccao = Direccao::find($departamento->direccao);
    $director = User::find($direccao->director);
    $director_email = $director->email;
    $dch = 'dch@multitel.co.ao';

    $carbonInicio = Carbon::createFromFormat('Y-m-d\TH:i', $request->inicio);
    $carbonFim = Carbon::createFromFormat('Y-m-d\TH:i', $request->fim);
    $month_inicio = $carbonInicio->month;
    $month_fim = $carbonFim->month;

    if ($request->fim >= $request->inicio || $month_inicio == $month_fim || $month_inicio == $m) {
        $falta = Falta::create([
            'colaborador' => $user->id,
            'mes' => $m,
            'ano' => $ano,
            'inicio' => $request->inicio,
            'fim' => $request->fim,
            'motivo' => $request->motivo,
            'efeito' => $request->efeito,
            'progress' => 50,
            'status' => 'chefe',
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
                    'status' => 'chefe',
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


      Mail::to($director_email)->send(new FaltaEmail($data));
        Mail::to($dch)->send(new FaltaEmail($data));
    }

    return redirect()->to('/dashboard/faltas/chefe');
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
    if ($falta->status === 'chefe') {
        $falta->delete();
    }
    
    return redirect()->to('/dashboard/faltas/chefe');
    
}
public function falta_edit(Request $request)
{
   Falta::where('id',$request->falta)->update([
    'inicio'=>$request->inicio,
    'fim'=>$request->fim,
    'motivo'=>$request->motivo,
    'efeito'=>$request->efeito,
   ]);

    return redirect()->to('/dashboard/faltas/chefe');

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
        'status'=>'chefe',
        ]);

    }

    }
    return redirect()->to('/dashboard/faltas/chefe');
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
    
        return redirect()->to('/dashboard/faltas/chefe');
    } else {
        // Handle the case where the record with the given ID doesn't exist
        return redirect()->back()->with('error', 'Anexo not found');
    }
    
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




    /* terminou aqui */

  

 
}
