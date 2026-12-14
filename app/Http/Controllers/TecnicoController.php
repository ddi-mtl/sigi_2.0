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
use App\Models\Indicador;
use setasign\Fpdi\Tcpdf\Fpdi;
use Illuminate\Support\Facades\Storage;
use App\Models\Indice;
use App\Models\Kpi;


class TecnicoController extends Controller
{
    /**
     * Devolve o trimestre aberto actual (o de maior id com status 'open').
     */
    private function trimestreActual()
    {
        return Trimestre::where('status', '=', 'open')->orderBy('id', 'desc')->first();
    }

    public function tecnico_tarefas()
    {
        $userId = Auth::user()->id;

        $trimestreActual = $this->trimestreActual();
        $trimestre = $trimestreActual ? $trimestreActual->id : 0;

        $objectivos = Objectivo::where('trimestre', '=', $trimestre)->get();

        // Apenas a AUTO-AVALIAÇÃO do técnico ('tecnico') no trimestre actual.
        // A avaliação da RH ('rh') não pode bloquear a submissão do técnico.
        $provas = Prova::where('trimestre', '=', $trimestre)
            ->where('colaborador', '=', $userId)
            ->where('status', '=', 'tecnico')
            ->get();

        $objectos = Objecto::where('colaborador', '=', $userId)->where('trimestre', '=', $trimestre)->get();
        $colaboradores = User::where('estado', '!=', 'inativo')->where('id', '=', $userId)->get();
        $meus = Meu::where('colaborador', '=', $userId)->get();
        $tarefas = Tarefa::where('trimestre', '=', $trimestre)->where('colaborador', '=', $userId)->get();

        // Só as evidências das tarefas deste colaborador/trimestre (antes carregava a tabela inteira)
        $evidencias = Evidencia::whereIn('tarefa', $tarefas->pluck('id'))->get();

        $solicitacaos = Solicitacao::where('colaborador', '=', $userId)->get();

        return view('tecnico.pages.tecnico_tarefas', [
            'colaboradores' => $colaboradores,
            'meus' => $meus,
            'tarefas' => $tarefas,
            'objectivos' => $objectivos,
            'objectos' => $objectos,
            'evidencias' => $evidencias,
            'provas' => $provas,
            'solicitacaos' => $solicitacaos,
        ]);
    }

    public function add_tarefa(Request $request)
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


        

        return redirect()->to('/dashboard/tecnico_tarefas');
        
    }

    public function ajustar_tarefa(Request $request)
    {
        if($request->opt == 'ajustar')
        {
           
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

        return redirect()->to('/dashboard/tecnico_tarefas');
    }

    public function update_tarefa(Request $request)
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

        return redirect()->to('/dashboard/tecnico_tarefas');
    }

    public function delete_evidencia(Request $request)
    {
        Evidencia::where('id','=',$request->evidencia)->delete();
        return redirect()->to('/dashboard/tecnico_tarefas');
    }

    public function enviar_prova(Request $request)
    {
        // O colaborador é sempre o utilizador autenticado (não confiar no campo hidden do formulário)
        $colaborador = Auth::user()->id;

        $trimestreActual = $this->trimestreActual();
        if (!$trimestreActual) {
            return redirect()->to('/dashboard/tecnico_tarefas')
                ->with('error', 'Não existe nenhum trimestre aberto.');
        }
        $trimestre = $trimestreActual->id;

        // Impedir dupla submissão da auto-avaliação no mesmo trimestre
        $jaSubmetida = Prova::where('colaborador', '=', $colaborador)
            ->where('trimestre', '=', $trimestre)
            ->where('status', '=', 'tecnico')
            ->exists();

        if ($jaSubmetida) {
            return redirect()->to('/dashboard/tecnico_tarefas');
        }

        $objectos = Objecto::where('colaborador', '=', $colaborador)->where('trimestre', '=', $trimestre)->get();
        $tarefas = Tarefa::where('trimestre', '=', $trimestre)->where('colaborador', '=', $colaborador)->get();

        foreach ($objectos as $objecto) {
            $somatorio = 0;
            $all = 0;
            $resultado = 0;

            foreach ($tarefas as $tarefa) {
                if ($tarefa->objectivo == $objecto->objectivo) {
                    $somatorio = $tarefa->execucao + $somatorio;
                    $all = $all + 1;
                }
            }

            if ($all > 0) {
                $resultado = $somatorio / $all;
            }

            Objecto::where('id', '=', $objecto->id)->update([
                'nota' => $resultado,
            ]);
        }

        $updates = Objecto::where('colaborador', '=', $colaborador)->where('trimestre', '=', $trimestre)->get();

        // Evitar divisão por zero se o colaborador não tiver objectivos atribuídos
        $final = $updates->count() > 0 ? $updates->sum('nota') / $updates->count() : 0;

        Prova::create([
            'colaborador' => $colaborador,
            'trimestre' => $trimestre,
            'status' => 'tecnico',
            'nota' => $final,
        ]);

        return redirect()->to('/dashboard/tecnico_tarefas');
    }

    public function delete_tarefa(Request $request)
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

        return redirect()->to('/dashboard/tecnico_tarefas');
        
    }
    public function tecnico_avaliacao(Request $request)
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
        return view('tecnico.pages.tecnico_avaliacao',[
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
		
        
        
        
        
        
        $pdf = PDF::loadView('tecnico.pages.pdf', [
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
  
        return $pdf->stream('itsolutionstuff.pdf');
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

        return redirect()->to('/dashboard/tecnico_avaliacao');
    }
    public function relatorio(Request $request)
    {
        $direction=0;
        $mys=Meu::where('colaborador','=',Auth::user()->id)->get();
        foreach($mys as $my)
        {
            $direction=$my->direccao;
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
        $solicitacaos=Solicitacao::where('colaborador','=',Auth::user()->id)->get();
       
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
            'solicitacaos'=>$solicitacaos,

        ]);
    }


    public function ferias(Request $request)
    {
        $anos=Ano::where('status','open')->first();
        $y=$anos->id;

        $colaboradores=User::where('estado','!=','inativo')->where('id','=',Auth::user()->id)->get();
        $ferias=Ferias::where('colaborador','=',Auth::user()->id)->get();
        $agendas=Remanescente::where('ano','=',$y)->where('colaborador','=',Auth::user()->id)->get();
        
        return view('tecnico.pages.ferias',[
            'colaboradores'=>$colaboradores,
            'ferias'=>$ferias,
            'agendas'=>$agendas,
          

        ]);
    }

  /*  public function solicita(Request $request)
    {
        $user = Auth::user();
    
        $meus = Meu::where('colaborador', $user->id)->get();
        $dep = $meus->first()?->departamento;
        $departamento = Departamento::find($dep);
    
        if (!$departamento) {
            dd('Departamento não encontrado');
        }
    
        $coordenador = User::find($departamento->coordenador);
    
        if (!$coordenador) {
            dd('Coordenador não encontrado');
        }
    
        $email_c = $coordenador->email;
    
        $ans = Ano::where('status', 'open')->first();
        $y = $ans->id;
    
        $agendas = Remanescente::where('ano', $y)->where('colaborador', $user->id)->first();
        $left = $agendas->dias;
    
        $agora = now()->format('Y-m-d');
        $trimestres = Trimestre::where('status', 'open')->get();
        $ano = 0;
    
        $dataInicial = Carbon::parse($request->inicio);
        $dataFinal = Carbon::parse($request->fim);
        
        $diasUteis = 0;
        
        while ($dataInicial->lte($dataFinal)) {
            if ($dataInicial->isWeekday()) {
                $diasUteis++;
            }
            $dataInicial->addDay();
        }
    
        foreach ($trimestres as $trimestre) {
            $ano = $trimestre->ano;
        }
    
        if ($left >= $diasUteis && $request->inicio >= $agora && $request->fim > $request->inicio) {
            if ($request->has('motivo') && $request->motivo === null) {
                $request->merge(['motivo' => 'Nada A Ser Declarado']);
            }
    
            // Check if the same request already exists
            $exist = Ferias::where('colaborador', $user->id)
                ->where('ano', $ano)
                ->where('inicio', $request->inicio)
                ->where('fim', $request->fim)
                ->where('status', 'tecnico')
                ->where('motivo', $request->motivo)
                ->first();
    
            if (!$exist) {
                Ferias::create([
                    'colaborador' => $user->id,
                    'ano' => $ano,
                    'inicio' => $request->inicio,
                    'fim' => $request->fim,
                    'progress' => 25,
                    'status' => 'tecnico',
                    'motivo' => $request->motivo,
                ]);
                $message = $user->name . ' Solicita ' . $diasUteis . ' Dias de Férias';
    
        $dados = [$message];
    
        Mail::to($email_c)->send(new CorporateEmail($dados));
            } else {
                return back();
            }
        }
    
        
    
        return redirect()->to('/dashboard/ferias_tecnico');
    } */
    

    public function preview($filename)
{
    $filePath = public_path('assets/images/users/' . $filename);
    
    if (file_exists($filePath)) {
        return response()->file($filePath, ['Content-Type' => 'application/pdf']);
    } else {
        abort(404, 'PDF not found');
    }
   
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
    $anos = Ano::where('id', $ano)->first();
    $year = $anos->ano;
    $mess = Meses::where('id', $mes)->first();
    $month = $mess->mes;

    // Load the original PDF
    $originalPdfPath = public_path('assets/images/users/' . $filename);

    // Create an instance of Fpdi using Tcpdf
    $pdf = new Fpdi();
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Add a page from the original PDF
    $pageCount = $pdf->setSourceFile($originalPdfPath);
    $templateId = $pdf->importPage(1);

    // Determine the original PDF page size
    $originalPageSize = $pdf->getTemplateSize($templateId);
    $originalPageWidth = $originalPageSize['width'];
    $originalPageHeight = $originalPageSize['height'];

    // Add a page with the original page size
    $pdf->AddPage('L', [$originalPageWidth, $originalPageHeight]);

    // Use the original PDF template
    $pdf->useTemplate($templateId);

    // Load the user's signature image
    $signaturePath = public_path('assets/images/users/' . $sign);

    // Calculate the position and size for the first signature image
    $newX = 85;    // Adjust this value for the first X-coordinate
    $newY = 148;   // Adjust this value for the first Y-coordinate

    // Add the first signature image to the PDF
    $pdf->Image($signaturePath, $newX, $newY, 40, 40);  // Use 40x40 size for the first signature

    // Calculate the position for the second signature image
    $newX2 = 230;  // Adjust this value for the second X-coordinate

    // Add the second signature image to the PDF
    $pdf->Image($signaturePath, $newX2, $newY, 40, 40);  // Use 40x40 size for the second signature

    // Generate a new PDF with the signatures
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

    return redirect()->to('/dashboard/recibos/tecnico');
}



public function falta(Request $request)
{
    // Buscar o primeiro ano com status "open"
    $ano = Ano::where('status', 'open')->first();
    
    // Se não houver ano "open", definir $ano como null para evitar erro
    if (!$ano) {
        return back()->withErrors(['message' => 'Nenhum ano com status "open" encontrado.']);
    }

    $anoActual = $ano;
    $user = Auth::user();

    // Buscar as faltas do usuário no ano aberto
    $faltas = Falta::where('colaborador', $user->id)
        ->where('ano', $ano->id)
        ->get();

    $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();
    $meses = Meses::all();
    $anos = Ano::all(); // Buscar todos os anos para o dropdown

    return view('tecnico.pages.faltas', [
        'colaboradores' => [$user],
        'anos' => $anos, // Passando coleção de anos corretamente
        'meses' => $meses,
        'faltas' => $faltas,
        'anexos' => $anexos,
        'anoActual' => $anoActual,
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

    // Verifica se a data de fim é maior ou igual à data de início e se as datas estão dentro do mês atual.
    if ($request->fim >= $request->inicio && ($month_fim >= $month_inicio || $month_fim == $m)) {
        
        $falta = Falta::create([
            'colaborador' => $user->id,
            'mes' => $m,
            'ano' => $ano,
            'inicio' => $request->inicio,
            'fim' => $request->fim,
            'motivo' => $request->motivo,
            'efeito' => $request->efeito,
            'progress' => 25,
            'status' => 'colaborador',
        ]);

        if ($files) {
            foreach ($files as $file) {
                // Gera um nome de arquivo único.
                $fileName = uniqid() . '_' . $file->getClientOriginalName();
                // Move o arquivo carregado para um diretório dentro do diretório storage/app/public.
                $file->move(public_path('assets/images/users'), $fileName);

                Anexo::create([
                    'falta' => $falta->id,
                    'anexo' => $fileName,
                    'status' => 'colaborador',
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

        $message = $user->name . ' Solicita Ausência de ' . $inicio . ' à ' . $fim . ' (' . $diffInDays . ' dias úteis e ' . ($diffInHours % 24) . ' horas) devido ao seguinte: ' . $request->motivo;
        $data = ['message' => $message]; // Dados para serem passados para a visualização do e-mail.

        // Enviar o e-mail para o coordenador, diretor e departamento de RH (DCH).
        Mail::to($coordenador_email)->send(new FaltaEmail($data));
        Mail::to($director_email)->send(new FaltaEmail($data));
        Mail::to($dch)->send(new FaltaEmail($data));
    }

    return redirect()->to('/dashboard/faltas/tecnico');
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
    if ($falta->status === 'colaborador') {
        $falta->delete();
    }
    
    return redirect()->to('/dashboard/faltas/tecnico');
    
}

public function falta_edit(Request $request)
{
   Falta::where('id',$request->falta)->update([
    'inicio'=>$request->inicio,
    'fim'=>$request->fim,
    'motivo'=>$request->motivo,
    'efeito'=>$request->efeito,
   ]);

    return redirect()->to('/dashboard/faltas/tecnico');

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
        'status'=>'colaborador',
        ]);

    }

    }
    return redirect()->to('/dashboard/faltas/tecnico');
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
    
        return redirect()->to('/dashboard/faltas/tecnico');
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

public function guias(Request $request)
{
   


$ano = Ano::where('status', 'open')->firstOrFail();

$user = Auth::user();

$guias = Guia::where('colaborador', $user->id)
    ->where('ano', $ano->id)
    ->get();

$agregados=Agregado::where('colaborador',$user->id)->get();
$colaborador=User::where('estado','!=','inativo')->where('id',$user->id)->first();



$meses = Meses::all();

return view('tecnico.pages.guias', [
    'colaboradores' => [$user],
    'anos' => $ano,
    'meses' => $meses,
    'guias' => $guias,
    'agregados'=>$agregados,
    'colaborador'=>$colaborador,
]);

}


   
}