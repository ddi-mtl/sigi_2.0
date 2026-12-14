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

class PrestadorController extends Controller
{
    //
    public function tarefas_prestador()
    {
        $trimestres=Trimestre::where('status','=','aberto')->get();
        $evidencias=Evidencia::get();
        $objectos=Objecto::where('colaborador','=',Auth::user()->id)->get();
        foreach($trimestres as $trimestre)
        {
            $objectivos=Objectivo::where('trimestre','=',$trimestre->id)->get();
            $trimestre=$trimestre->id;
            
        }
        $provas=Prova::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();

        $colaboradores=User::where('id','=',Auth::user()->id)->get();
        $meus=Meu::where('colaborador','=',Auth::user()->id)->get();
        $tarefas=Tarefa::where('trimestre','=',$trimestre)->where('colaborador','=',Auth::user()->id)->get();
        return view('prestador.pages.prestador_tarefas',[
            'colaboradores'=> $colaboradores,
            'meus'=>$meus,
            'tarefas'=>$tarefas,
            'objectivos'=>$objectivos,
            'objectos'=>$objectos,
            'evidencias'=>$evidencias,
            'provas'=>$provas
        ]);
    }

    public function add_tarefa_prestador(Request $request)
    {
        $tarefas=Tarefa::where('colaborador','=',Auth::user()->id)->where('objectivo','=',$request->objectivo)->get();
        $exist=Tarefa::where('colaborador','=',Auth::user()->id)->where('objectivo','=',$request->objectivo)->where('tarefa','=',$request->tarefa)->count();
       $peso=100/($tarefas->count() +1);

       if($exist <=0)
       {

        $trimestres=Trimestre::where('status','=','aberto')->get();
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


        

        return redirect()->to('/dashboard/tarefas_prestador');
        
    }

    public function ajustar_tarefa_prestador(Request $request)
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

        return redirect()->to('/dashboard/tarefas_prestador');
    }

    public function update_tarefa_prestador(Request $request)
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
            $avatar=time().'-'.$request->tarefa.'.'. $request->avatar->extension();
        $request->avatar->move(public_path('assets/images/users'), $avatar);


        Evidencia::create([
            'tarefa' => $request->task,
            'avatar' => $avatar,
            'descricao'=>$request->descricao,
        ]);
        }

        return redirect()->to('/dashboard/tarefas_prestador');
    }

    public function delete_evidencia_prestador(Request $request)
    {
        Evidencia::where('id','=',$request->evidencia)->delete();
        return redirect()->to('/dashboard/tarefas_prestador');
    }

    public function enviar_prova_prestador(Request $request)
    {
       $objectos=Objecto::where('colaborador','=',$request->colaborador)->get();
       $trimestres=Trimestre::where('status','=','aberto')->get();
       $somatorio=0;
       $all=0;
       
       foreach($trimestres as $trimestre)
       {
        $trimestre=$trimestre->id;
       }
       $tarefas=Tarefa::where('trimestre','=',$trimestre)->get();
       foreach($objectos as $objecto)
       {
        foreach($tarefas as $tarefa)
        {
           if ($tarefa->objectivo == $objecto->objectivo && $tarefa->peso != 1)
           {
            if($tarefa->execucao == 0)
            {
                $tarefa->execucao=1;
            }
            $somatorio=($tarefa->execucao * $tarefa->peso/100) + $somatorio;
            
           }
           else{
            if ($tarefa->objectivo == $objecto->objectivo && $tarefa->peso == 1)
            {
                if($tarefa->execucao == 0)
            {
                $tarefa->execucao=1;
            }
                $somatorio=$tarefa->execucao + $somatorio;
                $all=$all +1;
            }
           }
           
        }
        // ate aqui tens o somatorio dos niveis de execucao//

        
        if($all != 0)
        {
            $somatorio=$somatorio/$all;
        }
        Objecto::where('id','=',$objecto->id)->update([

            'nota'=>$somatorio,

        ]);
        $somatorio=0;
        $all=0;
     
       
       }
       $updates=$objectos=Objecto::where('colaborador','=',$request->colaborador)->get();

       $nota=$updates->where('nota','!=',0)->sum('nota')/$updates->where('nota','!=',0)->count();
      
       Prova::create([
        'colaborador' => $request->colaborador,
        'trimestre' => $trimestre,
        'status'=>'tecnico',
        'nota'=>$nota
    ]);

       return redirect()->to('/dashboard/tarefas_prestador');
      
    }
    public function delete_tarefa_prestador(Request $request)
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

        return redirect()->to('/dashboard/tarefas_prestador');
        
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

return view('prestador.pages.guias', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
]);

}
}
