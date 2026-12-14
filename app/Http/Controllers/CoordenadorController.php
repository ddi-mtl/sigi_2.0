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
use App\Models\Resposta;
use App\Models\Resultado;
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
use App\Models\Sala;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Mail;
use App\Mail\CorporateEmail;
use App\Mail\FaltaEmail;
use App\Mail\GuiaEmail;
use App\Mail\ClinicaEmail;
use App\Mail\ProcessoEmail;
use Carbon\Carbon;
use setasign\Fpdi\Tcpdf\Fpdi;
use PDF;
use Illuminate\Support\Facades\Storage;



class CoordenadorController extends Controller
{
    //
    public function tarefas_coordenador()
    {
        $depart=0;
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($departamentos as $departamento)
        {
            $depart=$departamento->id;
        }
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
        $todos=Meu::where('departamento','=',$depart)->get('colaborador');
        $solicitacaos=Ferias::whereIn('colaborador',$todos)->get();
        $colaboradoress=User::get();
        $tarefas=Tarefa::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();
        return view('coordenador.pages.coordenador_tarefas',[
            'colaboradores'=> $colaboradores,
            'meus'=>$meus,
            'tarefas'=>$tarefas,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'evidencias'=>$evidencias,
            'provas'=>$provas,
            'todos'=>$todos,
            'solicitacaos'=>$solicitacaos,
            'colaboradoress'=> $colaboradoress,
        ]);
    }

    public function add_tarefa_coordenador(Request $request)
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


        

        return redirect()->to('/dashboard/tarefas_coordenador');
        
    }

    public function ajustar_tarefa_coordenador(Request $request)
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

        return redirect()->to('/dashboard/tarefas_coordenador');
    }

    public function update_tarefa_coordenador(Request $request)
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

        return redirect()->to('/dashboard/tarefas_coordenador');
    }

    public function delete_evidencia_coordenador(Request $request)
    {
        Evidencia::where('id','=',$request->evidencia)->delete();
        return redirect()->to('/dashboard/tarefas_coordenador');
    }

    public function enviar_prova_coordenador(Request $request)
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

       return redirect()->to('/dashboard/tarefas_coordenador');
      
    }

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
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->get();
        $trimestres=Trimestre::where('ano','=',$year)->get();
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
       
        
        foreach($departamentos as $departamento)
        {
            $departament=$departamento->id;
        }
        $meus=Meu::where('departamento','=',$departament)->where('colaborador','!=',Auth::user()->id)->where('colaborador','!=',49)->where('colaborador','!=',126)->get();
        $colaboradores=User::where('estado','!=','inativo')->get();
        $tarefas=Tarefa::get();
        $objectivos=Objectivo::where('trimestre','=',$trim)->get();
        $objectos=Objecto::get();
        $feedbacks=Feedback::get();
        $resultados=Resultado::where('departamento','=',$departament)->get();
        $provas=Prova::get();
        $actuals=Ano::where('ano','=',$year)->get();
        $todos=Meu::where('departamento','=',$departament)->get('colaborador');
        $solicitacaos=Ferias::whereIn('colaborador',$todos)->get();
        $colaboradoress=User::get();

        return view('coordenador.pages.avaliacao',[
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
            'solicitacaos'=>$solicitacaos,
            'colaboradoress'=> $colaboradoress,
        ]);
    }

    public function revisao(Request $request)
    {
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($departamentos as $departamento)
        {
            $depart=$departamento->id;
        }
        $trimestret=0;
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
        $todos=Meu::where('departamento','=',$depart)->get('colaborador');
        $solicitacaos=Ferias::whereIn('colaborador',$todos)->get();
        $colaboradoress=User::get();
        return view('coordenador.pages.revisao',[
            'colaboradores'=>$colaboradores,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
            'evidencias'=>$evidencias,
            'objectivos'=>$objectivos,
            'aspectos'=>$aspectos,
            'todos'=>$todos,
            'solicitacaos'=>$solicitacaos,
            'colaboradoress'=> $colaboradoress,
           
        ]); 

    }

    public function task_update(Request $request)
    {
        
        Tarefa::where('id','=',$request->tarefa)->update(['execucao'=>$request->execucao]);
        $tarefas=Tarefa::where('objectivo','=',$request->objectivo)->where('colaborador','=',$request->colaborador)->get();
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
        $depart=0;
        $departamentost=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($departamentost as $departamentot)
        {
            $depart=$departamentot->id;
        }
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
        $todos=Meu::where('departamento','=',$depart)->get('colaborador');
        $solicitacaos=Ferias::whereIn('colaborador',$todos)->get();
        $colaboradoress=User::get();
        return view('coordenador.pages.revisao',[
            'colaboradores'=>$colaboradores,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
            'evidencias'=>$evidencias,
            'objectivos'=>$objectivos,
            'aspectos'=>$aspectos,
            'meus'=>$meus,
            'departamentos'=>$departamentos,
            'todos'=>$todos,
            'solicitacaos'=>$solicitacaos,
            'colaboradoress'=> $colaboradoress,
           
        ]);
       
        
    }

    public function avaliar_coordenador(Request $request)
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
       
         // Check if a record already exists with the given colaborador, trimestre, and departamento
    $existingResult = Resultado::where('colaborador', $request->colaborador)
    ->where('trimestre', $trimestre->id)
    ->where('departamento', $departamento)
    ->first();
       

        if ($existingResult) {
            return redirect()->to('/dashboard/avaliacao_coordenador');

        }
        else{
            Resultado::create([
                'colaborador' => $request->colaborador,
                'trimestre' => $trimestret,
                'departamento' => $departamento,
                'comportamento' => $comportamento,
                'objectivos' => $objectivos,
                'media'=>$media,
                'obs'=>'coordenador'   
            ]);
            return redirect()->to('/dashboard/avaliacao_coordenador');

        }

        
        
         
        
    }

    public function envio_coordenador(Request $request)
    {
        $size=count($request->resultado);
        for($i=0; $i < $size; $i ++)
        {
            $resultado[$i] = Resultado::where('id','=',$request->resultado[$i])->update([
                'obs'=>'director',
            ]);
        }

        return redirect()->to('/dashboard/avaliacao_coordenador'); 
    }

    public function delete_tarefa_coordenador(Request $request)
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

        return redirect()->to('/dashboard/tarefas_coordenador');
        
    }

    public function meu_resultado(Request $request)
    {
        $depart=0;
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($departamentos as $departamento)
        {
            $depart=$departamento->id;
        }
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
        $todos=Meu::where('departamento','=',$depart)->get('colaborador');
        $solicitacaos=Ferias::whereIn('colaborador',$todos)->get();
        $colaboradoress=User::get();
        return view('coordenador.pages.resultados',[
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
            'todos'=>$todos,
            'solicitacaos'=>$solicitacaos,
            'colaboradoress'=> $colaboradoress,

        ]);
    }

    public function relatorio(Request $request)
    {
        $direction=0;
        $depps=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($depps as $departamentoo)
        {
            $direction=$departamentoo->direccao;
        }

       $direccaos=Direccao::where('id','=',$direction)->get();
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
       
        return view('coordenador.pages.relatorio',[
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
    public function rever_prova(Request $request)
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        $trim=0;
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
        Prova::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->delete();
        return redirect()->to('/dashboard/avaliacao_coordenador'); 

    }

    public function rever_avaliacao(Request $request)
    {
       

        		
		Resposta::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();
		Resultado::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();

        return redirect()->to('/dashboard/avaliacao_coordenador'); 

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

        return redirect()->to('/dashboard/avaliacao_coordenador');
    }
   public function solicitacao()
   {
    $depart=0;
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->first();
       
            $depart=$departamentos->id;
      
    $anos=Ano::where('status','open')->first();
    $year=$anos->ano;
   

    $todos = Meu::where('departamento', '=', $depart)->where('colaborador','!=',Auth::user()->id)->pluck('colaborador'); // Pluck the 'id' column
    $solicitacaos = Ferias::whereIn('colaborador', $todos)->where('ano',$year)->get();
    $colaboradoress=User::get(); 

    return view('coordenador.pages.solicitacao',[
       
        'anos'=>$anos,
        'todos'=>$todos,
        'solicitacaos'=>$solicitacaos,
        'colaboradoress'=> $colaboradoress,
    ]);

   }

   
   public function ferias(Request $request)
   {
       $anos=Ano::where('status','open')->first();
       $y=$anos->id;

       $colaboradores=User::where('estado','!=','inativo')->where('id','=',Auth::user()->id)->get();
       $ferias=Ferias::where('colaborador','=',Auth::user()->id)->get();
       $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',Auth::user()->id)->get();
       
       return view('coordenador.pages.ferias',[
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


            
           

       

        return redirect()->to('/dashboard/ferias_coordenador');
 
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
        return view('coordenador.pages.recibos',[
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

        return redirect()->to('/dashboard/recibos/coordenador');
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

return view('coordenador.pages.faltas', [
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
    $coordenador = User::find($departamento->coordenador);
    $coordenador_email = $coordenador->email;

    $direccao = Direccao::find($departamento->direccao);
    $director = User::find($direccao->director);
    $director_email = $director->email;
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
            'progress' => 50,
            'status' => 'coordenador',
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
                    'status' => 'coordenador',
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

    return redirect()->to('/dashboard/faltas/coordenador');
}

public function falta_edit(Request $request)
{
   Falta::where('id',$request->falta)->update([
    'inicio'=>$request->inicio,
    'fim'=>$request->fim,
    'motivo'=>$request->motivo,
    'efeito'=>$request->efeito,
   ]);

    return redirect()->to('/dashboard/faltas/coordenador');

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
        'status'=>'coordenador',
        ]);

    }

    }
    return redirect()->to('/dashboard/faltas/coordenador');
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
    if ($falta->status === 'coordenador') {
        $falta->delete();
    }
    
    return redirect()->to('/dashboard/faltas/coordenador');
    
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
    
        return redirect()->to('/dashboard/faltas/coordenador');
    } else {
        // Handle the case where the record with the given ID doesn't exist
        return redirect()->back()->with('error', 'Anexo not found');
    }
    
}


public function justificativos(Request $request)
   {
    $depart=0;
        $departamentos=Departamento::where('coordenador','=',Auth::user()->id)->get();
        foreach($departamentos as $departamento)
        {
            $depart=$departamento->id;
        }
    $anos=Ano::get();

    if($request->ano == null)
    {
        foreach($anos as $ano)
        {
            if($ano->status == 'open')
            {
                $year=$ano->id;

            }
        }

    }
    else

    {
        $year=$request->ano;
   
    }

    $actuals=Ano::where('id','=',$year)->get();
    $todos = Meu::where('departamento', '=', $depart)->where('colaborador','!=',Auth::user()->id)->pluck('colaborador'); // Pluck the 'id' column
    $faltas= Falta::whereIn('colaborador', $todos)->where('ano',$year)->get();
    $colaboradoress=User::get();
    $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();


    

    return view('coordenador.pages.justificativas',[
       
        'anos'=>$anos,
        'actuals'=>$actuals,
        'todos'=>$todos,
        'faltas'=>$faltas,
        'colaboradoress'=> $colaboradoress,
        'anexos'=>$anexos,
    ]);

   }

   public function visar(Request $request)
   {
    $coordenador=User::where('id',Auth::user()->id)->first();
    $faltas=Falta::where('id',$request->falta)->first();
    $tecnico=User::where('id',$faltas->colaborador)->first();
    $dch='dch@multitel.co.ao';
 

    if($faltas)
    {
        $faltas->update([
            'progress'=>$faltas->progress + 25,
            'status'=>'coordenador',
        ]);
        $inicio = Carbon::parse($faltas->inicio);
        $fim = Carbon::parse($faltas->fim);
        $diffInHours = $fim->diffInHours($inicio);
        $diffInDays = $fim->diffInDays($inicio);

        $message = $coordenador->name . ' Deu Seu Parecer A Ausência de '.$diffInDays.' dias e '.($diffInHours % 24).  ' horas do tecnico '.$tecnico->name.' de '.$inicio.' a '.$fim.' como motivo:'. $faltas->motivo;
        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($dch)->send(new FaltaEmail($data));
    }

    return redirect()->to('/dashboard/justificativos/coordenador');

   }

   public function preview_justificativo($filename)
   {
       $filePath = public_path('assets/images/users/' . $filename);
       
   
       if (file_exists($filePath)) {
           // Determine the file's extension
           $extension = pathinfo($filePath, PATHINFO_EXTENSION);
          
   
           // Debugging: Check the extension
           // dd($extension);
   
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

return view('coordenador.pages.guias', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
]);

}

public function assinaturas(Request $request)
{
  
    $colaboradores = User::where('estado', 'activo')
        ->orderBy('name')
        ->with('department') // Eager load the department relationship
        ->get();
    
    $assinaturas = Signature::whereIn('colaborador', $colaboradores->pluck('id'))->get();

      
        $apenas = User::where('estado', 'activo')
        ->where('name', '<>', 'Recursos Humanos')
        ->orderBy('name')
        ->whereNotIn('id', $assinaturas->pluck('colaborador')->toArray())
        ->get();

    return view('coordenador.pages.assinaturas', [
        'colaboradores' => $colaboradores,
        'assinaturas' => $assinaturas,
        'apenas'=>$apenas
    ]);

}

public function add_signature(Request $request)
{
    $signatures=Signature::get();
    foreach($signatures as $signn)
    {
        $extensao=$signn->extensao;
    }
   // Generate a unique name for the PDF file
   $sign = 'sig_'. time() . '_' . $request->file('sign')->getClientOriginalName();

   // Move the uploaded PDF to the desired storage location
   $request->file('sign')->move(public_path('assets/images/users'), $sign);

   // Update or create the Recibo record
   $signData = [
       'colaborador' => $request->colaborador,
       'signature' => $sign,
       'extensao' => $extensao +1,
   ];

       Signature::create($signData);

       return back();
}

public function edit_signature(Request $request)
{
    $signature=Signature::where('id',$request->signature)->first();

    if($signature)
    {
        $signedPdfPath = public_path('assets/images/users/' . $signature->signature); // Change the filename as needed
        if (file_exists($signedPdfPath)) {
            // Delete the original file
            unlink($signedPdfPath);
        }
        $sign = 'sig_'. time() . '_' . $request->file('sign')->getClientOriginalName();

        // Move the uploaded PDF to the desired storage location
        $request->file('sign')->move(public_path('assets/images/users'), $sign);

        $signature->update(['signature'=>$sign]);


    }

    return back();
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
    
     
     $colaboradoress=User::get();
 
 
     
 
     return view('coordenador.pages.solicitacao_all',[
        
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

    return redirect()->to('/dashboard/apoio_todos')
                     ->with('success', 'Solicitation updated successfully.');
} else {
    return redirect()->to('/dashboard/apoio_todos')
                     ->with('error', 'Solicitation not found.');
}

    
     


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
       
       return view('coordenador.pages.baixas', [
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
   
   return view('coordenador.pages.baixa_aprovadas', [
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
      // $ceo='kussi.bernardo@multitel.co.ao';
       $apoio_email='suzana.antonio@multitel.co.ao';

     
       $current=User::where('funcao','CEO')->first();
       // Retrieve the guia data
       $guia = Guia::where('id', $request->guia)->first();
       $colaborador=User::where('id',$guia->colaborador)->first();
       $email_tecnico=$colaborador->email;
       if($guia->colaborador == $guia->beneficiario)
       {
           $message = "{$current->name} Director Geral da Multitel Empresa de Telecomunicações e Serviços, Autoriza consulta de {$guia->consulta} de {$colaborador->name} colaborador da Multitel, para o dia {$guia->marcacao}";
           $messag = "A Sua  Baixa Médica Referente à consulta de {$guia->consulta} na data: {$guia->marcacao} foi Aprovado e enviado a {$guia->entidade},por favor comparecer na data Marcada";
          
           $messa = "Aprovaste uma guia Médica de consulta de {$guia->consulta} no dia " . date('Y-m-d') . " do/a colaborador/a {$colaborador->name}";

   
       }
       else
       {
           $beneficiario=Agregado::where('id',$guia->beneficiario)->first();
           $message = "{$current->name} Director Geral da Multitel Empresa de Telecomunicações e Serviços, Autoriza consulta de {$guia->consulta} de {$beneficiario->agregado} {$beneficiario->grau} de {$colaborador->name} colaborador da Multitel, para o dia {$guia->marcacao}";
           $messag = "A Sua  Baixa Médica Referente à consulta de {$guia->consulta} para Seu/Sua {$beneficiario->grau}, {$beneficiario->agregado} na data: {$guia->marcacao} foi Aprovado e enviado a {$guia->entidade},por favor comparecer na data Marcada";
      
           $messa = "Aprovaste uma guia Médica de consulta de {$guia->consulta} no dia " . date('Y-m-d') . " do/a colaborador/a {$colaborador->name} para o seu {$beneficiario->grau} {$beneficiario->agregado} ";

   
       }
       
       $signature = Signature::where('colaborador', $current->id)->first();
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
       
        $guia->update(['anexo'=>$newPdfFilename,'progress'=>$guia->progress+50]);
        $pdfPath = public_path('assets/images/users/' . $guia->anexo);
   
        
        
           $data = ['message' => $message]; // Data to be passed to the email view
           $dat = ['message' => $messag];
           $da = ['message' => $messa];
           Mail::to($email_tecnico)->send(new ClinicaEmail($dat, $pdfPath));
           Mail::to($guia->email)->send(new ClinicaEmail($data, $pdfPath));
           Mail::to($dch)->send(new GuiaEmail($data));
           Mail::to($apoio_email)->send(new GuiaEmail($da));
           //Mail::to($ceo)->send(new GuiaEmail($data));
   
        return back();
   
   
   }
   public function ferias_director(Request $request)
{

    $anos=Ano::where('status','open')->get();

    $direccaos=Direccao::get();
    $todos = Meu::get();
    $solicitacaos = Ferias::where('status', 'geral')
    ->orWhere('status', 'apoio')
    ->get();
   
    
    $colaboradoress=User::where('estado','!=','inativo')->get();
    $colaboradores=User::where('estado','!=','inativo')->get();
    $departamentos=Departamento::get();


            return view('coordenador.pages.ferias_director',[
       
                'anos'=>$anos,
                'todos'=>$todos,
                'solicitacaos'=>$solicitacaos,
                'colaboradoress'=> $colaboradoress,
                'colaboradores'=>$colaboradores,
                'direccaos'=> $direccaos,
                'departamentos'=>$departamentos,
            ]);

      


    
}
public function apoio_parecer(Request $request)
{
   
    $solicitacao =Ferias::where('id', $request->solicitacao)->first();
    $colaborador = User::find($solicitacao->colaborador);
    $tecnico = $colaborador->name;
    $genero = $colaborador->genero;
    $tecnico_email = $colaborador->email;
    $ans=Ano::where('status','=','open')->get();
    foreach($ans as $an)
    {
        $y=$an->id;
    }
    $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',$colaborador->id)->first();
     $left=$agendas->dias;
    
    $dataInicial =Carbon::parse($solicitacao->inicio);
    $dataFinal =Carbon::parse($solicitacao->fim);
                
    $diasUteis = 0;
    while ($dataInicial->lte($dataFinal)) {
        if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
            $diasUteis++;
                    }
         $dataInicial->addDay();
        }
        
        $left= $left - $diasUteis;
       

        if ($solicitacao) {

            $newProgress = $solicitacao->progress + 25;
            
            $solicitacao->update([
                'progress' => $newProgress,
                'status' => 'apoio',
               
            ]);
            $agendas->update([
                'dias' => $left,  
            ]);
        }

         /* mensagem para o Tecnico*/
    if($genero == 'femenino')
    {
        $message='Cara Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Finalmente Autorizada';
    }
    else{
        $message='Caro Colega '.$tecnico. ' A Sua Solicitação Para Férias Foi Finalmente Autorizada';
    }

    
   

/* mensagem para o colaborador*/
$dados = [$message];

Mail::to($tecnico_email)->send(new CorporateEmail($dados));



return back();

}

public function ferias_extra(Request $request)
{

    $anos=Ano::where('status','open')->get();

    $direccaos=Direccao::get();
    $todos = Meu::get();
    $direccaoId = 4; // Replace this with the actual direccao ID you want to filter by.

    $users = User::join('meus', 'users.id', '=', 'meus.colaborador')
        ->join('departamentos', 'meus.departamento', '=', 'departamentos.id')
        ->where('departamentos.direccao', '=', $direccaoId)
        ->select('users.id') // Select only the user IDs.
        ->get();

    // Extract user IDs from the $users collection.
    $userIds = $users->pluck('id')->toArray();

    // Now, retrieve Ferias records for users with matching user IDs.
    $solicitacaos = Ferias::whereIn('colaborador', $userIds)->get();

    // $solicitacaos now contains the filtered Ferias records.

    

    // $ferias now contains the filtered ferias records.
   
    
    $colaboradoress=User::where('estado','!=','inativo')->get();
    $colaboradores=User::where('estado','!=','inativo')->get();
    $departamentos=Departamento::get();


            return view('coordenador.pages.ferias_extra',[
       
                'anos'=>$anos,
                'todos'=>$todos,
                'solicitacaos'=>$solicitacaos,
                'colaboradoress'=> $colaboradoress,
                'colaboradores'=>$colaboradores,
                'direccaos'=> $direccaos,
                'departamentos'=>$departamentos,
            ]);

      


    
}

public function parecer_extra(Request $request)
   {
    

    $solicitacao =Ferias::where('id', $request->solicitacao)->first();
    $colaborador = User::find($solicitacao->colaborador);
    $tecnico = $colaborador->name;
    $genero = $colaborador->genero;
    $tecnico_email = $colaborador->email;
    $directs=Direccao::get();
    $director=0;
    foreach($directs as $direct)
    {
        if($direct->director == $colaborador->id)
        {
            $director=1;
        }
    }

    $ceo="suzana.antonio@multitel.co.ao";
  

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

        $message=$tecnico. ' A Sua Solicitação Para Férias Foi Negada Pelo Seu Director';

    }
    else{
        if(Auth::user()->id == $colaborador->name || $director > 0)
        {
            $solicitacao->update([
                'progress' => 50,
                'status' => 'coordenador',
                'motivo' => $newMotivo,
            ]);
        }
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

    

    return back();
} else {
   return back();
}

    
     


   }

   public function guias_novas(Request $request)
   {
      
   $colaboradores=User::where('estado','!=','inativo')->get();
   $departamentos=Departamento::get();
   $direccaos=Direccao::get();
   
   $ano = Ano::where('status', 'open')->firstOrFail();
   
   $user = Auth::user();
   
   $guias = Guia::where('ano', $ano->id)->where('progress','>=',50)
       ->get();
   
   $agregados=Agregado::get();
   $colaborador=User::where('id',$user->id)->first();
   $meses = Meses::all();

       return view('coordenador.pages.guias_novas_apoio', [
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

   public function guias_aprovadas(Request $request)

   {
      
   $colaboradores=User::where('estado','!=','inativo')->get();
   $departamentos=Departamento::get();
   $direccaos=Direccao::get();
   
   $ano = Ano::where('status', 'open')->firstOrFail();
   
   $user = Auth::user();
   
   $guias = Guia::where('ano', $ano->id)->get();
   
   $agregados=Agregado::get();
   $colaborador=User::where('id',$user->id)->first();
    
   $meses = Meses::all();

       return view('coordenador.pages.guias_aprovadas_apoio', [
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

   public function elaborar_pedido_apoio(Request $request)
{
    $colaborador = User::where('id', $request->colaborador)->first();
    $message = ''; // Initialize the message variable
    $guia = Guia::where('id', $request->guia)->first();

    // Delete the existing PDF file if it exists
    if (!empty($guia->anexo)) {
        Storage::delete('public/assets/images/users/' . $guia->anexo);
    }

    $guia->update([
        'marcacao' => $request->marcacao,
        'entidade' => $request->entidade,
        'email' => $request->email,
        'localizacao' => $request->localizacao,
        'credencial' => $request->credencial,
        'solicitacao' => $request->solicitacao,
    ]);

    // Generate the PDF
    $pdf = PDF::loadView('pdf.guia', ['guia' => $guia]);

    // Generate a unique filename for the PDF, for example, using a timestamp
    $filename = 'guia_' . time() . '.pdf';

    // Save the PDF to the "assets/images/user" directory
    $pdf->save(public_path('assets/images/users/' . $filename));
    $guia->update(['anexo' => $filename]);

    return back();
}

public function documentos()
{
    $directs=Direccao::pluck('director');
    $colaboradores=User::where('estado','!=','inativo')->get();
    $directores=User::whereIn('id',$directs)->where('estado','!=','null')->get();
    $processos=Processo::where('progress','>=',90)->get();
    $direccaos=Direccao::get();
  
            return view('coordenador.pages.documentos',[
                'directores'=>$directores,
                'processos'=>$processos,
                'colaboradores'=>$colaboradores,
                'direccaos'=>$direccaos,
    
            ]);

    
       
}

public function publicar(Request $request)
{
    if($request->documento == 'processo')
    {
        $comunidade=$request->comunidade;
        $processo=Processo::where('id',$request->processo)->first();
        $total=100-$processo->progress;
        $processo->update(['progress'=>$processo->progress+$total]);
        $message = $request->mensagem;
        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($comunidade)->send(new ProcessoEmail($data));
        
    }
    return back();
}

public function apoio_objectivos(Request $request)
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
		$my=Meu::where('colaborador',Auth::user()->id)->first();
       
        $direccaos=Direccao::where('id',$my->direccao)->get();
        $colaboradores=User::where('estado','!=','inativo')->get();
        $estrategias=Estrategia::orderBy('estrategia', 'asc')->get();
        
        foreach($direccaos as $direccao)
        {
            $direccao=$direccao->id;
        }
        $objectivos=Objectivo::where('direccao','=',$direccao)->orderBy('objectivo', 'asc')->get();
        $departamentos=Departamento::where('direccao','=',$direccao)->get();
        $meus=Meu::where('direccao','=',$direccao)->get();
        $tarefas=Tarefa::get();
        $actuals=Ano::where('ano','=',$year)->get();
        
        return view('coordenador.pages.coordenador_objectivos',[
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
    public function add_objectivo(Request $request)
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
                return redirect()->to('/dashboard/apoio_objectivoss');  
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
           return redirect()->to('/dashboard/apoio_objectivoss'); 

      
       
        
    }

         /*passando objectivo de um trimestre para outro*/
         public function transferir_objectivo(Request $request)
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
             return redirect()->to('/dashboard/apoio_objectivoss'); 
     
             
            
            
     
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

        return redirect()->to('/dashboard/apoio_objectivoss');  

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
        return view('coordenador.pages.detail_objectivo',[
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
        return redirect()->to('/dashboard/apoio_objectivoss');
        
    }
    public function delete_objecto(Request $request)
    {
        Objecto::where('id','=',$request->objectivo)->delete();
        return redirect()->to('/dashboard/apoio_objectivoss');  
    }
    //// apoio objectivs ///////////////
    public function apoio_objectivoss(Request $request)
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
        $dir=Departamento::where('coordenador',Auth::user()->id)->pluck('direccao');
       
        $direccaos=Direccao::where('id',$dir)->get();
        $colaboradores=User::where('estado','!=','inativo')->get();
        $estrategias=Estrategia::where('status','open')->orderBy('estrategia', 'asc')->get();
        
        foreach($direccaos as $direccao)
        {
            $direccao=$direccao->id;
        }
        $objectivos=Objectivo::where('direccao','=',$direccao)->orderBy('objectivo', 'asc')->get();
        $departamentos=Departamento::where('direccao','=',$direccao)->get();
        $meus=Meu::where('direccao','=',$direccao)->get();
        $tarefas=Tarefa::get();
        $actuals=Ano::where('ano','=',$year)->get();
        
        return view('coordenador.pages.apoio_objectivos',[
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
    public function add_objectivo_apoio(Request $request)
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
                return redirect()->to('/dashboard/apoio_objectivoss');  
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
           return redirect()->to('/dashboard/apoio_objectivoss'); 

      
       
        
    }

    public function update_objectivo_apoio(Request $request)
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

        return redirect()->to('/dashboard/apoio_objectivoss');  

    }

    public function detail_objectivo_apoio(Request $request)
    {
        $colaboradores=User::where('estado','!=','inativo')->get();
        $departamentos=Departamento::get();
        $direccaos=Direccao::get();
        $objectos=Objecto::where('objectivo','=',$request->objectivo)->get();
        $meus=Meu::get();
        $objectivos=Objectivo::where('id','=',$request->objectivo)->get();
        $tarefas=Tarefa::where('objectivo','=',$request->objectivo)->get();
        return view('coordenador.pages.detail_objectivo_apoio',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamentos,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'tarefas'=>$tarefas,
        ]);
    }

    public function grep_colaborador_ap(Request $request)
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


        return redirect()->to('/dashboard/apoio_objectivoss');  
        
    }
    public function delete_objecto_ap(Request $request)
    {
        Objecto::where('id','=',$request->objectivo)->delete();
        return redirect()->to('/dashboard/apoio_objectivoss');  
    }

     /*passando objectivo de um trimestre para outro*/
     public function transferir_objectivo_ap(Request $request)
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
         return redirect()->to('/dashboard/apoio_objectivoss'); 
 
         
        
        
 
     }


     public function avaliacao_ap(Request $request)
    {
        $anos=Ano::get();
        $year=0;
        $trim=0;
        $direction=0;
        $direccaos=Direccao::where('sigla','=','DCG')->get();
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
        $colabs = User::where('estado', '!=', 'inativo')
        ->orderBy('name') // Order by name
        ->get();

        if (Auth::user()->funcao == 'CTO') {
            $directs = Direccao::where('sigla', 'DOT')->get();
        } else {
            $directs = Direccao::where('sigla', '!=', 'DOT')->get();
        }
       
        
        // Check if $directs is not empty before proceeding
        if ($directs->isNotEmpty()) {
            $directIds = $directs->pluck('director');
            $directores = User::where('estado', '!=', 'inativo')->whereIn('id', $directIds)->get();
        } else {
            // Handle the case where $directs is empty (no matching records)
            $directores = collect(); // or any other appropriate handling
        }
        

    $colabIds = $colabs->pluck('id');
    /////////////////////
    $meus = Meu::where('colaborador', '!=', Auth::user()->id)
    ->where('direccao',$direction)
    ->where('colaborador','!=',Auth::user()->id)
    ->whereIn('colaborador', $colabIds)
    ->join('users', 'meus.colaborador', '=', 'users.id') // Join users table
    ->orderBy('users.name') // Order by name
    ->get();
    ////////////////////////
   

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
        return view('coordenador.pages.avaliacao_ap',[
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
            'directores'=>$directores

        ]);
    }
    public function revisao_ap(Request $request)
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
        return view('coordenador.pages.revisao_ap',[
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
    public function task_update_ap(Request $request)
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
        return view('coordenador.pages.revisao_ap',[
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

    public function rever_prova_ap(Request $request)
    {
        $trimestres=Trimestre::where('status','=','open')->get();
        $trim=0;
        foreach($trimestres as $trimestre)
        {
            $trim=$trimestre->id;
        }
        Prova::where('trimestre','=',$trim)->where('colaborador','=',$request->colaborador)->delete();
        return redirect()->to('/dashboard/avaliacao_apoio'); 

    }

    public function avaliar_apoio(Request $request)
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
        
        return redirect()->to('/dashboard/avaliacao_apoio');   
        
    }

    public function rever_avaliacao_apoio(Request $request)
    {
       

        		
		Resposta::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();
		Resultado::where('colaborador','=',$request->colaborador)->where('trimestre','=',$request->trimestre)->delete();

        return redirect()->to('/dashboard/avaliacao_apoio'); 

    }
    /////////////////////////// GGA tarefas e visualizar colaboradores /////////////////////////
    public function gga_colaboradores()
    {
        $trim=0;
        $trimestres=Trimestre::where('status','=','open')->first();
		$trim=$trimestres->id;
        $direccaos=Direccao::where('sigla','=','DCG')->first();
		$colabs = User::where('estado', '!=', 'inativo')
        ->orderBy('name') // Order by name
        ->get();
        $ids_diretores_extra = User::whereIn('email', ['edna.dias@multitel.co.ao', 'afonso.vita@multitel.co.ao'])
    ->pluck('id')
    ->toArray();

		$colabIds = $colabs->pluck('id');
		$meus = Meu::where('colaborador', '!=', Auth::user()->id)
    ->where('direccao', $direccaos->id)
    ->where(function ($query) use ($colabIds, $ids_diretores_extra) {
        $query->whereIn('colaborador', $colabIds)
              ->where('funcao', 'director')
              ->orWhereIn('colaborador', $ids_diretores_extra);
    })
    ->join('users', 'meus.colaborador', '=', 'users.id')
    ->orderBy('users.name')
    ->get();

		
		
		///////////////////////////

        $colaboradores = User::orderBy('name')->where('estado','!=','inativo')->get();
        $tasks=0;
        
        $departamentos=Departamento::where('direccao','=',$direccaos->id)->get();
        $objectos=Objecto::where('trimestre','=',$trim)->get();
        
        $tarefas=Tarefa::where('trimestre','=',$trim)->get();
        $objectivos=Objectivo::get();
        
        foreach($meus as $meu)
        {

            foreach($tarefas as $tarefa)
            {
                if ($tarefa->colaborador == $meu->colaborador)
                {
                    $tasks=$tasks +1;
                }
            }

        }
       
       
        return view('coordenador.pages.gga_colaboradores',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamentos,
            'direccaos'=>$direccaos,
            'meus'=>$meus,
            'objectos'=>$objectos,
            'objectivos'=>$objectivos,
            'tarefas'=>$tarefas,
            'trimestres'=>$trimestres
        ]);

    }

    public function gga_tarefa(Request $request)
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

        return redirect()->to('/dashboard/gga_colaboradores'); 

    }

    public function gga_tarefa_delete(Request $request)
    {

        $tarefas=Tarefa::where('id',$request->tarefa)->first();
        $tarefas->delete();


        return redirect()->to('/dashboard/gga_colaboradores');
        

    }

    //////////////////////////// /////////////////////////////////////// 
    public function corrente ()
    {
        $trimest=0;
        $trimestres=Trimestre::where('status','=','open')->get();
        foreach($trimestres as $trimestre)
        {
            $trimest=$trimestre->id;
        }
            $estrategias=Estrategia::get();
            
            
            $departamento=Departamento::where('coordenador',Auth::user()->id)->first();
            $meus=Meu::where('departamento','=',$departamento->id)->get();
            $tarefas=Tarefa::where('trimestre','=',$trimest)->get();

            $objectivos=Objectivo::where('departamento','=',$departamento->id)->where('trimestre','=',$trimest)->get();
            $objectos=Objecto::where('trimestre','=',$trimest)->get();
            $colaboradores=User::where('estado','!=','inativo')->get();
            $anos=Ano::get();
            return view('coordenador.pages.corrente',[
                'trimestres'=>$trimestres,
                'estrategias'=>$estrategias,
                'colaboradores'=>$colaboradores,
                'departamento'=>$departamento,
                'objectivos'=>$objectivos,
                'tarefas'=>$tarefas,
                'meus'=>$meus,
                'objectos'=>$objectos,
                'anos'=>$anos,
            ]);
    }

    public function coordenador_objectivos(Request $request)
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
        $departamento=Departamento::where('coordenador','=', Auth::user()->id)->first();
        $colaboradores=User::where('estado','!=','inativo')->get();
        $estrategias=Estrategia::orderBy('estrategia', 'asc')->get();
        $objectivos=Objectivo::where('departamento','=',$departamento->id)->orderBy('objectivo', 'asc')->get();
        $meus=Meu::where('departamento','=',$departamento->id)->get();
        $tarefas=Tarefa::get();
        $actuals=Ano::where('ano','=',$year)->get();
        return view('coordenador.pages.coordenador_obj',[
            'colaboradores'=> $colaboradores,
            'departamentos'=> $departamento,
            'meus'=>$meus,
            'tarefas'=>$tarefas,
            'objectivos'=>$objectivos,
            'estrategias'=>$estrategias,
            'trimestres'=>$trimestres,
            'anos'=>$anos,
            'actuals'=>$actuals,
        ]);

    }

    public function apoio_estrategia(Request $request)
{
    
    // Obter o trimestre actual com status 'open'
    $trimestre = Trimestre::where('status', 'open')->first();

    if (!$trimestre) {
        // Caso não exista um trimestre aberto, podes redireccionar ou lançar erro
        return back()->with('error', 'Não existe um trimestre aberto no momento.');
    }

    // Obter o ID do utilizador autenticado
    $supervisor = Auth::id();

    // Criar nova estratégia
    $estrategia = Estrategia::create([
        'ano'       => $trimestre->ano,
        'trimestre' => $trimestre->id, // guardar apenas o ID do trimestre
        'estrategia'=> $request->estrategia,
        'status'    => 'open',
        'supervisor'=> $supervisor,
    ]);

    // Redireccionar de volta com mensagem de sucesso
    return back()->with('success', 'Estratégia registada com sucesso.');
}

}

