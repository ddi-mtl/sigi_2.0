<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Trimestre;
use App\Models\Estrategia;
use App\Models\User;
use App\Models\Aspecto;
use App\Models\Direccao;
use App\Models\Departamento;
use App\Models\Objectivo;
use App\Models\Objecto;
use App\Models\Tarefa;
use App\Models\Meu;
use App\Models\Resultado;
use App\Models\Solicitacao;
use App\Models\Ferias;
use App\Models\Signature;
use App\Models\Agregado;
use App\Models\Clinico;
use App\Models\Remanescente;
use App\Models\Guia;
use App\Models\Ano;
use App\Models\Meses;
use App\Models\Recibo;
use App\Models\Falta;
use App\Models\Anexo;
use App\Models\Processo;
use App\Models\Viatura;
use App\Models\Pedido;
use App\Models\Etinerario;
use App\Models\Passageiro;
use App\Models\Credencial;
use App\Models\Peticao;
use App\Models\Demanda;
use App\Models\Similare;
use App\Models\Interino;
use App\Models\Indicador;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use App\Mail\GuiaEmail;
use App\Mail\RespondeEmail;
use App\Mail\CorporateEmail;
use Carbon\Carbon;
use setasign\Fpdi\Tcpdf\Fpdi;
use PDF;
use App\Mail\FaltaEmail;
use App\Mail\ProcessoEmail;
use App\Mail\SecretCodeEmail;
use App\Mail\TransporteEmail;
use App\Mail\MeetingMail;
use App\Mail\MeritoMail;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Indice;
use App\Models\Kpi;
use App\Models\Despesa;
use App\Models\Reuniao;
use App\Models\Participante;
use App\Models\Reuniao_evidencia;
use App\Models\Convidado;
use App\Models\Automacao;
use App\Models\Sala;
use App\Models\Evento;
use App\Models\RecursoSala;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;





class DashboardController extends Controller
{
    //
    public function index()
    {
        $mes_actual = date('m'); // Get the current month in two digits (01 for January, 02 for February, etc.)
        $ano_actual = date('Y'); // Get the current year in four digits (e.g., 2023)
        $meses = Meses::where('status', 'current')->first();
        $anos = Ano::where('status', 'open')->first();
        $next = 0;

        if ($meses->id != $mes_actual) {
            $next = $meses->id + 1;
            if ($next > 12) {
                $next = 1;
            }
            $meses->update(['status' => 'open']);
            Meses::where('id', $next)->update(['status' => 'current']);
        }

        if ($anos->ano != $ano_actual) {
            $anos->update(['status' => 'close']);
            Ano::create([
                'ano' => $ano_actual,
                'status' => 'open',
            ]);
        }



        if (Auth::user()->hasRole('supervisor') && Auth::user()->estado != 'null') {
            $trimestres = Trimestre::get();
            $departamentos = Departamento::get();
            $direccaos = Direccao::get();
            $estrategias = Estrategia::get();
            $aspectos = Aspecto::get();
            $colaboradores = User::where('estado', '!=', 'inativo')->get();
            return view('supervisor.pages.index', [
                'trimestres' => $trimestres,
                'estrategias' => $estrategias,
                'colaboradores' => $colaboradores,
                'aspectos' => $aspectos,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
            ]);
        } else {
            if (Auth::user()->hasRole('director') && Auth::user()->estado != 'null') {
                $trim = 0;
                $trimestres = Trimestre::where('status', '=', 'open')->get();



                foreach ($trimestres as $trimestre) {
                    $trim = $trimestre->id;
                }
                $resultados = Resultado::where('trimestre', '=', $trim)->get();
                $estrategias = Estrategia::get();
                $direccaos = Direccao::where('director', '=', Auth::user()->id)->get();
                $direccao = null;
                foreach ($direccaos as $dir) {
                    $direccao = $dir->id;
                }

                $departamentos = Departamento::where('direccao', '=', $direccao)->get();
                $meus = Meu::where('direccao', '=', $direccao)->get();
                $mess = Meu::where('direccao', $direccao)->pluck('colaborador');
                $solicitacaos = Solicitacao::whereIn('colaborador', $mess)->get();
                $objectivos = Objectivo::where('direccao', '=', $direccao)->get();
                $trimestrais = Objectivo::where('direccao', '=', $direccao)->where('trimestre', '=', $trim)->get();
                $tarefas = Tarefa::get();
                $colaboradores = User::where('estado', '!=', 'inativo')->get();
                return view('director.pages.index', [
                    'trimestres' => $trimestres,
                    'estrategias' => $estrategias,
                    'colaboradores' => $colaboradores,
                    'departamentos' => $departamentos,
                    'direccaos' => $direccaos,
                    'objectivos' => $objectivos,
                    'tarefas' => $tarefas,
                    'meus' => $meus,
                    'trimestrais' => $trimestrais,
                    'resultados' => $resultados,
                    'solicitacaos' => $solicitacaos,
                ]);
            } else {
                if (Auth::user()->hasRole('coordenador')) {
                    $trimestres = Trimestre::where('status', '=', 'open')->get();
                    $depart = 0;
                    foreach ($trimestres as $trimestre) {
                        $trimestre = $trimestre->id;
                    }
                    $meus = Meu::where('colaborador', '=', Auth::user()->id)->get();
                    $departamentos = Departamento::where('coordenador', '=', Auth::user()->id)->get();
                    foreach ($departamentos as $departamento) {
                        $depart = $departamento->id;
                    }
                    $todos = Meu::where('departamento', '=', $depart)->get();
                    $colaboradoress = User::get();
                    $solicitacaos = Solicitacao::get();
                    foreach ($meus as $meu) {
                        $direccao = $meu->direccao;
                    }
                    $objectivos = Objectivo::where('direccao', '=', $direccao)->get();
                    $tarefas = Tarefa::where('colaborador', '=', Auth::user()->id)->where('trimestre', '=', $trimestre)->get();
                    $resultados = Resultado::where('trimestre', '=', $trimestre)->where('colaborador', '=', Auth::user()->id)->get();
                    return view('coordenador.pages.index', [
                        'objectivos' => $objectivos,
                        'meus' => $meus,
                        'tarefas' => $tarefas,
                        'resultados' => $resultados,
                        'todos' => $todos,
                        'colaboradoress' => $colaboradoress,
                        'solicitacaos' => $solicitacaos,
                    ]);
                } else {
                    if (Auth::user()->hasRole('tecnico')) {

                        $trimestres = Trimestre::where('status', '=', 'open')->get();
                        foreach ($trimestres as $trimestre) {
                            $trimestre = $trimestre->id;
                        }
                        $meus = Meu::where('colaborador', '=', Auth::user()->id)->get();
                        foreach ($meus as $meu) {
                            $direccao = $meu->direccao;
                        }
                        $objectivos = Objectivo::where('direccao', '=', $direccao)->get();
                        $objectos = Objecto::where('trimestre', '=', $trimestre)->where('colaborador', '=', Auth::user()->id)->get();
                        $tarefas = Tarefa::where('colaborador', '=', Auth::user()->id)->where('trimestre', '=', $trimestre)->get();
                        $resultados = Resultado::where('trimestre', '=', $trimestre)->where('colaborador', '=', Auth::user()->id)->get();
                        $solicitacaos = Solicitacao::where('status', '=', 'new')->where('colaborador', '=', Auth::user()->id)->distinct('tipo')->get();
                        $ferias = Ferias::where('colaborador', Auth::user()->id)->where('progress', '>', -1)->get();

                        return view('tecnico.pages.index', [
                            'objectivos' => $objectivos,
                            'meus' => $meus,
                            'tarefas' => $tarefas,
                            'objectos' => $objectos,
                            'resultados' => $resultados,
                            'solicitacaos' => $solicitacaos,
                            'ferias' => $ferias,
                        ]);
                    } else {
                        if (Auth::user()->hasRole('chefe')) {
                            $trimestres = Trimestre::where('status', '=', 'open')->get();
                            foreach ($trimestres as $trimestre) {
                                $trimestre = $trimestre->id;
                            }
                            $meus = Meu::where('colaborador', '=', Auth::user()->id)->get();
                            foreach ($meus as $meu) {
                                $direccao = $meu->direccao;
                            }
                            $objectivos = Objectivo::where('direccao', '=', $direccao)->get();
                            $tarefas = Tarefa::where('colaborador', '=', Auth::user()->id)->where('trimestre', '=', $trimestre)->get();

                            return view('chefe.pages.index', [
                                'objectivos' => $objectivos,
                                'meus' => $meus,
                                'tarefas' => $tarefas,
                            ]);
                        } else {
                            if (Auth::user()->hasRole('prestador')) {
                                $trimestres = Trimestre::where('status', '=', 'open')->get();
                                foreach ($trimestres as $trimestre) {
                                    $trimestre = $trimestre->id;
                                }
                                $meus = Meu::where('colaborador', '=', Auth::user()->id)->get();
                                foreach ($meus as $meu) {
                                    $direccao = $meu->direccao;
                                }
                                $objectivos = Objectivo::where('direccao', '=', $direccao)->get();
                                $tarefas = Tarefa::where('colaborador', '=', Auth::user()->id)->where('trimestre', '=', $trimestre)->get();

                                return view('prestador.pages.index', [
                                    'objectivos' => $objectivos,
                                    'meus' => $meus,
                                    'tarefas' => $tarefas,
                                ]);
                            } else {
                                dd('credencias nao encontradas');
                            }
                        }
                    }
                }
            }
        }
    }
    public function indexTeste()
    {
        try {
            $users = User::all();
            return response()->json($users, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erro ao obter a lista de usuários: ' . $e->getMessage()], 500);
        }
    }

    public function perfil()
    {
        $user = Auth::user();
        $signatures = Signature::where('colaborador', $user->id)->get();
        $agregados = Agregado::where('colaborador', $user->id)->get();
        $clinicos = Clinico::get();

        if ($user->hasRole('supervisor') && $user->estado !== null) {
            $trimestres = Trimestre::get();
            $departamentos = Departamento::get();
            $direccaos = Direccao::get();
            $estrategias = Estrategia::get();
            $aspectos = Aspecto::get();
            $colaboradores = User::where('estado', '!=', null)->get();

            return view('supervisor.pages.perfil', compact(
                'trimestres',
                'estrategias',
                'colaboradores',
                'aspectos',
                'departamentos',
                'direccaos',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } elseif ($user->hasRole('director') && $user->estado !== null) {
            $direccaos = Direccao::where('director', $user->id)->get();

            foreach ($direccaos as $direccao) {
                $direccaoId = $direccao->id;
            }

            $trimestres = Trimestre::get();
            $estrategias = Estrategia::get();
            $departamentos = Departamento::where('direccao', $direccaoId)->get();
            $meus = Meu::where('direccao', $direccaoId)->get();
            $objectivos = Objectivo::where('direccao', $direccaoId)->get();
            $tarefas = Tarefa::get();
            $colaboradores = User::where('estado', '!=', null)->get();

            return view('director.pages.perfil', compact(
                'trimestres',
                'estrategias',
                'colaboradores',
                'departamentos',
                'direccaos',
                'objectivos',
                'tarefas',
                'meus',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } elseif ($user->hasRole('coordenador')) {
            $trimestres = Trimestre::where('status', 'open')->get();

            foreach ($trimestres as $trimestre) {
                $trimestreId = $trimestre->id;
            }

            $meus = Meu::where('colaborador', $user->id)->get();

            foreach ($meus as $meu) {
                $direccao = $meu->direccao;
            }

            $objectivos = Objectivo::where('direccao', $direccao)->get();
            $tarefas = Tarefa::where('colaborador', $user->id)->where('trimestre', $trimestreId)->get();
            $colaboradores = User::where('id', $user->id)->get();

            return view('coordenador.pages.perfil', compact(
                'objectivos',
                'meus',
                'tarefas',
                'colaboradores',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } elseif ($user->hasRole('tecnico')) {
            $trimestres = Trimestre::where('status', 'open')->get();

            foreach ($trimestres as $trimestre) {
                $trimestreId = $trimestre->id;
            }

            $meus = Meu::where('colaborador', $user->id)->get();

            foreach ($meus as $meu) {
                $direccao = $meu->direccao;
            }

            $objectivos = Objectivo::where('direccao', $direccao)->get();
            $tarefas = Tarefa::where('colaborador', $user->id)->where('trimestre', $trimestreId)->get();
            $colaboradores = User::where('id', $user->id)->get();

            return view('tecnico.pages.perfil', compact(
                'objectivos',
                'meus',
                'tarefas',
                'colaboradores',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } elseif ($user->hasRole('chefe')) {
            $trimestres = Trimestre::where('status', 'open')->get();

            foreach ($trimestres as $trimestre) {
                $trimestreId = $trimestre->id;
            }

            $meus = Meu::where('colaborador', $user->id)->get();

            foreach ($meus as $meu) {
                $direccao = $meu->direccao;
            }

            $objectivos = Objectivo::where('direccao', $direccao)->get();
            $tarefas = Tarefa::where('colaborador', $user->id)->where('trimestre', $trimestreId)->get();
            $colaboradores = User::where('id', $user->id)->get();

            return view('chefe.pages.perfil', compact(
                'objectivos',
                'meus',
                'tarefas',
                'colaboradores',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } elseif ($user->hasRole('prestador')) {
            $trimestres = Trimestre::where('status', 'open')->get();

            foreach ($trimestres as $trimestre) {
                $trimestreId = $trimestre->id;
            }

            $meus = Meu::where('colaborador', $user->id)->get();

            foreach ($meus as $meu) {
                $direccao = $meu->direccao;
            }

            $objectivos = Objectivo::where('direccao', $direccao)->get();
            $tarefas = Tarefa::where('colaborador', $user->id)->where('trimestre', $trimestreId)->get();
            $colaboradores = User::where('id', $user->id)->get();

            return view('prestador.pages.perfil', compact(
                'objectivos',
                'meus',
                'tarefas',
                'colaboradores',
                'signatures',
                'agregados',
                'clinicos'
            ));
        } else {
            return abort(403, 'Credenciais não encontradas');
        }
    }

    public function update(Request $request)
    {
        if ($request->senha == $request->senha_r) {



            if ($request->avatar) {
                $avatar = time() . '.' . $request->avatar->extension();
                $request->avatar->move(public_path('assets/images/users'), $avatar);

                User::where('id', '=', Auth::user()->id)->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'funcao' => $request->funcao,
                    'password' => Hash::make($request->senha),
                    'avatar' => $avatar,
                ]);
            } else {
                User::where('id', '=', Auth::user()->id)->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'funcao' => $request->funcao,
                    'password' => Hash::make($request->senha),
                ]);
            }
        }


        return back()->with('status', 'password-updated');
    }
    public function signature(Request $request)
    {
        /*  $signa=Signature::where('colaborador','=',$request->colaborador)->get();

        if($signa)
        {

        }
        else
        {

        }*/

        $signature = time() . 'sig-' . $request->colaboarador . '.' . $request->signature->extension();
        $request->signature->move(public_path('assets/images/users'), $signature);

        Signature::create([
            'colaborador' => $request->colaborador,
            'signature' => $signature,
            'extensao' => $request->extensao,

        ]);




        return back();
    }
    public function agregado(Request $request)
    {
        if ($request->opt == 'add') {
            $anexo = time() . $request->agregado . '.' . $request->anexo->extension();
            $request->anexo->move(public_path('assets/images/users'), $anexo);
            Agregado::create([
                'colaborador' => Auth::user()->id,
                'agregado' => $request->agregado,
                'idade' => $request->idade,
                'grau' => $request->grau,
                'anexo' => $anexo,
                'status' => 'open',

            ]);
        } elseif ($request->opt == 'edit') {
            $agregs = Agregado::where('id', $request->agregado)->first();
            $anexo = $agregs->anexo;
            $originalPdfPath = public_path('assets/images/users/' . $anexo);
            if ($request->anexo) {
                if (file_exists($originalPdfPath)) {
                    // Delete the original file
                    unlink($originalPdfPath);
                }
                $anexo = time() . $request->agregados . '.' . $request->anexo->extension();
                $request->anexo->move(public_path('assets/images/users'), $anexo);
            }
            $agregs->update([
                'agregado' => $request->agregados,
                'grau' => $request->grau,
                'idade' => $request->idade,
                'anexo' => $anexo
            ]);
        } else {
            $clinicos = Clinico::where('agregado', $request->agregado)->first();

            if ($clinicos) {
                $originalPdfPath = public_path('assets/images/users/' . $clinicos->anexo);
                if (file_exists($originalPdfPath)) {
                    // Delete the original file
                    unlink($originalPdfPath);
                }
                $clinicos->delete();
            }


            $agregados = Agregado::where('id', $request->agregado)->first();
            $originalPdfPath = public_path('assets/images/users/' . $agregados->anexo);
            if (file_exists($originalPdfPath)) {
                // Delete the original file
                unlink($originalPdfPath);
            }
            $agregados->delete();
        }

        return back();
    }

    public function clinico(Request $request)
    {
        if ($request->opt == 'add') {


            $anexo = time() . $request->agregado . '.' . $request->anexo->extension();
            $request->anexo->move(public_path('assets/images/users'), $anexo);
            Clinico::create([
                'agregado' => $request->agregado,
                'quadro' => $request->quadro,
                'anexo' => $anexo,
                'status' => 'open',

            ]);
        } elseif ($request->opt == 'delete') {
            $clinicos = Clinico::where('id', $request->clinico)->first();
            $originalPdfPath = public_path('assets/images/users/' . $clinicos->anexo);
            if (file_exists($originalPdfPath)) {
                // Delete the original file
                unlink($originalPdfPath);
            }
            $clinicos->delete();
        } else {
            $clinicos = Clinico::where('id', $request->clinico)->first();
            $anexo = $clinicos->anexo;
            $originalPdfPath = public_path('assets/images/users/' . $anexo);
            if ($request->anexo) {
                if (file_exists($originalPdfPath)) {
                    // Delete the original file
                    unlink($originalPdfPath);
                }
                $anexo = time() . $request->agregado . '.' . $request->anexo->extension();
                $request->anexo->move(public_path('assets/images/users'), $anexo);
            }
            $clinicos->update([
                'quadro' => $request->quadro,
                'anexo' => $anexo
            ]);
        }
        return back();
    }

    public function baixa(Request $request)
    {
        $marcacao = Carbon::parse($request->marcacao);
        $marcacao_ano = $marcacao->year;
        $marcacao_mes = $marcacao->month;
        $marcacao_dia = $marcacao->day;
        $currentUser = Auth::user();
        $marcacao = $request->marcacao;
        $currentDay = Carbon::now()->day;

        if ($marcacao_dia < $currentDay) {
            // $marcacao->day is less than the current day, return back
            return back();
        }

        if ($request->mes == $marcacao_mes && $marcacao_ano == $request->ano) {
            $beneficiaria = '';
            $dch = 'dch@multitel.co.ao';
            $solicitacao = 'Solicitamos que a respectiva Factura seja emitida em nome da MULTITEL – Serviços de Telecomunicações, Lda.';
            $anos = Ano::where('status', 'open')->first();

            if ($request->beneficiario == $currentUser->id) {
                $beneficiaria = $currentUser->id;
                $genderPronoun = ($currentUser->genero == 'masculino') ? 'Senhor' : 'Senhora';
                $genderPronount = ($currentUser->genero == 'masculino') ? 'Trabalhador' : 'Trabalhadora';
                $credencial = "Vimos por este meio informar que nos responsabilizamos pelo pagamento de Consulta de {$request->consulta} a ser feita a {$genderPronoun} {$currentUser->name}, portadora do BIº N.º XXXXXXXXXXX, {$genderPronount} desta Empresa.";
                $message = "{$currentUser->name} Solicita Baixa Médica na seguinte data: {$marcacao} para sua consulta de {$request->consulta}";
            } else {
                $agregados = Agregado::where('id', $request->beneficiario)->first();
                $beneficiaria = $agregados->agregado;
                $genderPronoun = ($currentUser->genero == 'masculino') ? 'Senhor' : 'Senhora';
                $genderPronount = ($currentUser->genero == 'masculino') ? 'Trabalhador' : 'Trabalhadora';
                $credencial = "Vimos por este meio informar que nos responsabilizamos pelo pagamento de Consulta de {$request->consulta} a ser feita ao {$beneficiaria} {$agregados->grau} da {$genderPronoun} {$currentUser->name}, portador do BIº N.º XXXXXXXXXXX, {$genderPronount} desta Empresa.";
                $message = "{$currentUser->name} Solicita Baixa Médica na seguinte data: {$marcacao} para sua consulta de {$request->consulta}. Para o Seu {$agregados->grau} {$agregados->agregado}";
                $beneficiaria = $agregados->id;
            }

            Guia::create([
                'colaborador' => $currentUser->id,
                'mes' => $request->mes,
                'ano' => $anos->id,
                'beneficiario' => $beneficiaria,
                'consulta' => $request->consulta,
                'marcacao' => $marcacao,
                'entidade' => 'CLÍNICA',
                'email' => 'clinica@exemplo.co.ao',
                'localizacao' => $request->localizacao,
                'credencial' => $credencial,
                'solicitacao' => $solicitacao,
                'status' => 'tecnico',
                'progress' => 0,
                'anexo' => 'null',
            ]);


            $data = ['message' => $message]; // Data to be passed to the email view

            Mail::to($dch)->send(new GuiaEmail($data));
        }

        return back();
    }

    public function baixa_update(Request $request)
    {
        $dch = 'dch@multitel.co.ao';

        $guias = Guia::findOrFail($request->guia);
        $currentUser = Auth::user();
        if ($request->opt == 'delete') {


            $guias->delete();
            $message = "{$currentUser->name} Cancelou a sua  solicitação de Baixa Médica";
        } else {
            $guias->update([
                'beneficiaria' => $request->beneficiario,
                'consulta' => $request->consulta,
                'marcacao' => $request->marcacao,
                'localizacao' => $request->localizacao,
            ]);
            $message = "{$currentUser->name} Alterou a sua  solicitação de Baixa Médica";
        }

        $data = ['message' => $message]; // Data to be passed to the email view

        Mail::to($dch)->send(new GuiaEmail($data));
        return back();
    }
    public function recibo(Request $request)
    {
        $anos = Ano::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->where('id', Auth::user()->id)->get();
        $recibos = Recibo::where('colaborador', Auth::user()->id)->get();
        $meses = Meses::get();
        if (Auth::user()->hasRole('director') && Auth::user()->estado != 'null') {
            return view('director.pages.recibos', [
                'colaboradores' => $colaboradores,
                'anos' => $anos,
                'recibos' => $recibos,
                'meses' => $meses


            ]);
        } elseif (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {
            return view('coordenador.pages.recibos', [
                'colaboradores' => $colaboradores,
                'anos' => $anos,
                'recibos' => $recibos,
                'meses' => $meses


            ]);
        } elseif (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'null') {
            return view('tecnico.pages.recibos', [
                'colaboradores' => $colaboradores,
                'anos' => $anos,
                'recibos' => $recibos,
                'meses' => $meses


            ]);
        } elseif (Auth::user()->hasRole('chefe') && Auth::user()->estado != 'null') {
            return view('chefe.pages.recibos', [
                'colaboradores' => $colaboradores,
                'anos' => $anos,
                'recibos' => $recibos,
                'meses' => $meses


            ]);
        } else {
            return view('prestador.pages.recibos', [
                'colaboradores' => $colaboradores,
                'anos' => $anos,
                'recibos' => $recibos,
                'meses' => $meses


            ]);
        }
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

    public function recibo_send(Request $request)
    {
        // Validate the request
        $request->validate([
            'colaborador' => 'required',
            'mes' => 'required',
            'pdf' => 'required|file|mimes:pdf', // Add any necessary validation rules for the PDF file
        ]);

        $colaborador = User::find($request->colaborador);
        $month = Meses::find($request->mes);
        $year = Ano::where('id', $request->ano)->first();

        $tecnico_email = $colaborador->email;
        $tecnico = $colaborador->name;
        $mes = $month->mes;
        $ano = $year->ano;

        // Generate a unique name for the PDF file
        $pdfName = time() . '_' . $request->file('pdf')->getClientOriginalName();

        // Move the uploaded PDF to the desired storage location
        $request->file('pdf')->move(public_path('assets/images/users'), $pdfName);

        // Check if a recibo already exists for the specified month
        $existingRecibo = Recibo::where('colaborador', $request->colaborador)
            ->where('ano', $year->id)
            ->where('mes', $request->mes)
            ->first();

        // If a recibo exists, delete it and the associated PDF file
        if ($existingRecibo) {
            $existingPdfPath = public_path('assets/images/users/' . $existingRecibo->recibo);
            if (file_exists($existingPdfPath)) {
                unlink($existingPdfPath);
            }
            $existingRecibo->delete();
        }

        // Create the new Recibo record
        $reciboData = [
            'colaborador' => $request->colaborador,
            'recibo' => $pdfName,
            'ano' => $year->id,
            'mes' => $request->mes,
            'status' => 'enviado'
        ];

        Recibo::create($reciboData);

        $message = 'Prezado(a) Colega. ' . $tecnico . ',

Gostaríamos de informá-lo(a) que o seu recibo de salário referente ao mês de ' . $mes . ' de ' . $ano . ' já está disponível para consulta em seu portal pessoal.';

        $data = ['message' => $message]; // Data to be passed to the email view

        // Attach the PDF to the email along with data
        Mail::to($tecnico_email)->send(new RespondeEmail($data));

        return back();
    }

    public function recibo_edit(Request $request)
    {
        $recibo = Recibo::where('id', $request->recibo)->first();



        $colaborador = User::find($recibo->colaborador);

        // Check if the recipient's email should be overridden for testing purposes
        $tecnico_email = $colaborador->email;

        $tecnico = $colaborador->name;

        // Generate a unique name for the PDF file
        $pdfName = time() . '_' . $request->file('pdf')->getClientOriginalName();

        // Move the uploaded PDF to the desired storage location
        $request->file('pdf')->move(public_path('assets/images/users'), $pdfName);

        // Update or create the Recibo record

        $reciboDat = [
            'recibo' => $pdfName,
            'status' => 'enviado'
        ];

        Recibo::where('id', '=', $request->recibo)->update($reciboDat);

        return back();
    }


    public function recibo_preview($filename)
    {
        $recibo = Recibo::where('recibo', $filename)->first();


        if (!$recibo) {
            abort(404, 'PDF not found');
        }

        $recibo->update(['status' => 'visualizado']);

        $filePath = public_path('assets/images/users/' . $filename);

        if (file_exists($filePath)) {
            return response()->file($filePath, ['Content-Type' => 'application/pdf']);
        } else {
            abort(404, 'PDF not found');
        }
    }

    public function recibo_update(Request $request)
    {
        $recibo = Recibo::where('id', $request->recibo)->first();
        if ($recibo->status == 'enviado') {
            $recibo->update(['status' => 'visualizado']);
        }

        return back();
    }

    public function sign_recibo(Request $request)
    {
        $recibo = Recibo::where('id', $request->recibo)->first();
        // Check if $recibo is null
        if (!$recibo) {
            // Handle the case where $recibo is null, for example, by returning an error message or redirecting
            return redirect()->back()->with('error', 'Recibo not found');
        }

        $signature = Signature::where('colaborador', $recibo->colaborador)->first();
        $colaborador = User::where('id', $recibo->colaborador)->first();




        $sign = $signature->signature;
        $ano = $recibo->ano;
        $mes = $recibo->mes;
        $anos = Ano::where('id', $ano)->first();
        $year = $anos->ano;
        $mess = Meses::where('id', $mes)->first();
        $month = $mess->mes;

        // Load the original PDF
        $originalPdfPath = public_path('assets/images/users/' . $recibo->recibo);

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
        $newPdfFilename = 'Recibo_' . $month . '_' . $year . '_' . $colaborador->name . time() . '.pdf'; // Change this to your desired filename
        $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
        $pdf->Output($signedPdfPath, 'F');

        // Replace the original file with the signed PDF
        if (file_exists($signedPdfPath)) {
            // Delete the original file
            unlink($originalPdfPath);
        }

        // Update the database record in the 'Recibo' model
        Recibo::where('id', $request->recibo)
            ->update(['recibo' => $newPdfFilename, 'status' => 'assinado']);


        return back();
    }

    public function processar($month = null, $year = null)
    {
        // Fetch active users
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();

        // Determine the year (from route or fallback to open year)

        $anoActual = $year
            ? Ano::find($year)
            : Ano::where('status', 'open')->first();

        if (!$anoActual) {
            return redirect()->back()->withErrors('Ano não encontrado ou inválido.');
        }

        // Fetch all years for the dropdown
        $todosAnos = Ano::all();

        // Determine the month (from route or fallback to current month)
        $mesAtual = $month
            ? Meses::where('mes', $month)->first()
            : Meses::where('status', 'current')->first();

        if (!$mesAtual) {
            return redirect()->back()->withErrors('Mês não encontrado ou inválido.');
        }

        // Fetch receipts for the given year and month
        $recibos = Recibo::where('ano', $anoActual->id)
            ->where('mes', $mesAtual->id)
            ->get();




        // Fetch all months for the dropdown
        $meses = Meses::all();

        // Prepare data for the view
        $viewData = [
            'meses' => $meses,
            'colaboradores' => $colaboradores,
            'actual' => $mesAtual,
            'recibos' => $recibos,
            'todos' => $todosAnos,
            'anoActual' => $anoActual,
        ];

        // Determine which view to load based on the user's role
        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado !== 'null') {
            return view('coordenador.pages.processar', $viewData);
        } else {
            return view('tecnico.pages.processar', $viewData);
        }
    }




    public function ferias($ano)
    {

        $anos = Ano::get();
        $direccaos = Direccao::get();
        $departamentos = Departamento::get();
        $todos = Meu::get();
        $solicitacaos = Ferias::where('ano', $ano)->get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $anoActual = $ano;
        $departamentos = Departamento::get();
        $year = Ano::where('ano', $ano)->first();

        $actuals = Remanescente::where('ano', $year->id)->get();

        Ferias::where('status', 'director')->where('ano', $ano)->where('progress', '>', 50)->update([
            'progress' => 100,
            'status' => 'rh',
        ]);


        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'null') {

            return view('tecnico.pages.ferias_all', [

                'anos' => $anos,
                'todos' => $todos,
                'solicitacaos' => $solicitacaos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'departamentos' => $departamentos,
                'ano' => $anoActual,
                'departamentos' => $departamentos,

                'actuals' => $actuals,
            ]);
        } else {
            return view('coordenador.pages.ferias_all', [

                'anos' => $anos,
                'todos' => $todos,
                'solicitacaos' => $solicitacaos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'departamentos' => $departamentos,

                'restos' => $restos,
            ]);
        }
    }

    public function capital_parecer(Request $request)
    {

        $solicitacao = Ferias::where('id', $request->solicitacao)->first();
        $colaborador = User::find($solicitacao->colaborador);
        $tecnico = $colaborador->name;
        $genero = $colaborador->genero;
        $tecnico_email = $colaborador->email;
        $ans = Ano::where('status', '=', 'open')->get();
        foreach ($ans as $an) {
            $y = $an->id;
        }
        $agendas = Remanescente::where('ano', '=', $y)->where('colaborador', '=', $colaborador->id)->first();
        $left = $agendas->dias;

        $dataInicial = Carbon::parse($solicitacao->inicio);
        $dataFinal = Carbon::parse($solicitacao->fim);

        $diasUteis = 0;
        while ($dataInicial->lte($dataFinal)) {
            if ($dataInicial->dayOfWeek != 6 && $dataInicial->dayOfWeek != 0) {
                $diasUteis++;
            }
            $dataInicial->addDay();
        }

        $left = $left - $diasUteis;


        if ($solicitacao) {

            $newProgress = $solicitacao->progress + 25;

            $solicitacao->update([
                'progress' => $newProgress,
                'status' => 'rh',

            ]);
            $automacao = Automacao::where('tipo', 'ferias')
                ->where('processo', $solicitacao->id)
                ->first();

            if (is_null($automacao)) {
                if (isset($agendas)) {
                    $agendas->update([
                        'dias' => $left,
                    ]);
                } else {
                    // Caso $agendas não esteja definido ou seja nulo
                    return back()->with('error', 'Erro ao atualizar dias: agenda não encontrada.');
                }
            }
        }

        /* mensagem para o Tecnico*/
        if ($genero == 'femenino') {
            $message = 'Cara Colega ' . $tecnico . ' A Sua Solicitação Para Férias Foi Finalmente Autorizada';
        } else {
            $message = 'Caro Colega ' . $tecnico . ' A Sua Solicitação Para Férias Foi Finalmente Autorizada';
        }




        /* mensagem para o colaborador*/
        $dados = [$message];

        Mail::to($tecnico_email)->send(new CorporateEmail($dados));



        return back();
    }
    public function guias_novas(Request $request)
    {

        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();

        $ano = Ano::where('status', 'open')->firstOrFail();

        $user = Auth::user();

        $guias = Guia::where('ano', $ano->id)
            ->get();

        $agregados = Agregado::get();
        $colaborador = User::where('id', $user->id)->first();



        $meses = Meses::all();

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {

            return view('coordenador.pages.guias_novas', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
            ]);
        } else {

            return view('tecnico.pages.guias_novas', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
            ]);
        }
    }

    public function elaborar(Request $request)
    {
        $guia = Guia::where('id', $request->guia)->first();
        $ceo = 'suzana.antonio@multitel.co.ao';
        $colaborador = User::where('id', $guia->colaborador)->first();
        $message = ''; // Initialize the message variable

        if ($guia) {


            // Update the $guia record with the generated filename
            $guia->update([
                'entidade' => $request->entidade,
                'email' => $request->email,
                'credencial' => $request->credencial,
                'solicitacao' => $request->solicitacao,
                'status' => 'rh',
                'progress' => 50,
            ]);
            // Generate the PDF
            $pdf = PDF::loadView('pdf.guia', ['guia' => $guia]);

            // Generate a unique filename for the PDF, for example, using a timestamp
            $filename = 'guia_' . time() . '.pdf';

            // Save the PDF to the "assets/images/user" directory
            $pdf->save(public_path('assets/images/users/' . $filename));
            $guia->update(['anexo' => $filename]);

            if ($guia->colaborador == $guia->beneficiario) {
                if ($colaborador->genero == 'masculino') { // Fixed the typo here
                    $message = "Capital Humano Solicita Assinatura Para  Baixa Médica do Colaborador {$colaborador->name} referente à consulta de {$guia->consulta} para A Referida Colaboradora na data: {$guia->marcacao}";
                } else {
                    $message = "Capital Humano Solicita Assinatura Para  Baixa Médica da Colaboradora {$colaborador->name} referente à consulta de {$guia->consulta} para O Referido Colaborador na data: {$guia->marcacao}";
                }
            } else {
                $agregado = Agregado::where('id', $guia->beneficiario)->first();
                $message = "Capital Humano Solicita Assinatura Para  Baixa Médica da Colaboradora {$colaborador->name} referente à consulta de {$guia->consulta} para Seu/Sua {$agregado->grau}, {$agregado->agregado} na data: {$guia->marcacao}";
            }

            $data = ['message' => $message];
            Mail::to($ceo)->send(new GuiaEmail($data));
        }

        return back();
    }
    public function elaborar_pedido(Request $request)
    {
        $ceo = 'suzana.antonio@multitel.co.ao';
        $colaborador = User::where('id', $request->colaborador)->first();
        $message = ''; // Initialize the message variable
        $mes = Meses::where('status', 'current')->first();
        $ano = Ano::where('status', 'open')->first();

        $guia = Guia::create([
            'colaborador' => $request->colaborador,
            'mes' => $mes->id,
            'ano' => $ano->id,
            'beneficiario' => $request->colaborador,
            'consulta' => $request->consulta,
            'marcacao' => $request->marcacao,
            'entidade' => $request->entidade,
            'email' => $request->email,
            'localizacao' => $request->localizacao,
            'credencial' => $request->credencial,
            'solicitacao' => $request->solicitacao,
            'status' => 'rh',
            'progress' => 50,
            'anexo' => 'null',
        ]);

        // Generate the PDF
        $pdf = PDF::loadView('pdf.guia', ['guia' => $guia]);

        // Generate a unique filename for the PDF, for example, using a timestamp
        $filename = 'guia_' . time() . '.pdf';

        // Save the PDF to the "assets/images/user" directory
        $pdf->save(public_path('assets/images/users/' . $filename));
        $guia->update(['anexo' => $filename]);

        if ($guia->colaborador == $guia->beneficiario) {
            if ($colaborador->genero == 'femenino') { // Fixed the typo here
                $message = "Capital Humano Solicita Assinatura Para  Baixa Médica da Colaboradora {$colaborador->name} referente à consulta de {$guia->consulta} para A Referida Colaboradora na data: {$guia->marcacao}";
            } else {
                $message = "Capital Humano Solicita Assinatura Para  Baixa Médica do Colaborador {$colaborador->name} referente à consulta de {$guia->consulta} para O Referido Colaborador na data: {$guia->marcacao}";
            }
        } else {
            $agregado = Agregado::where('id', $guia->beneficiario)->first();
            $message = "Capital Humano Solicita Assinatura Para  Baixa Médica da Colaboradora {$colaborador->name} referente à consulta de {$guia->consulta} para Seu/Sua {$agregado->grau}, {$agregado->agregado} na data: {$guia->marcacao}";
        }

        $data = ['message' => $message];
        Mail::to($ceo)->send(new GuiaEmail($data));


        return back();
    }

    public function guias_elaboradas(Request $request)
    {

        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();

        $ano = Ano::where('status', 'open')->firstOrFail();

        $user = Auth::user();

        $guias = Guia::where('ano', $ano->id)->where('progress', '>=', 50)->get();

        $agregados = Agregado::get();
        $colaborador = User::where('id', $user->id)->first();



        $meses = Meses::all();

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {

            return view('coordenador.pages.guias_elaboradas', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
            ]);
        } else {

            return view('tecnico.pages.guias_elaboradas', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
            ]);
        }
    }

    public function faltas($year = null)
    {
        // Determinar o ano atual ou o ano enviado na rota
        $anoActual = $year
            ? Ano::find($year)
            : Ano::where('status', 'open')->first();

        if (!$anoActual) {
            return redirect()->route('faltas.capital')->withErrors('Ano não encontrado ou inválido.');
        }

        // Buscar dados necessários
        $anos = Ano::all();
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();
        $faltas = Falta::where('ano', $anoActual->id)->get();
        $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();
        $solicitacaos = Falta::where('ano', $anoActual->id)->first();



        $dados = [
            'anos' => $anos,
            'actuals' => $anoActual,
            'faltas' => $faltas,
            'colaboradores' => $colaboradores,
            'anexos' => $anexos,
            'solicitacaos' => $solicitacaos,
        ];

        // Determinar a view com base no papel do usuário
        $view = Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null'
            ? 'coordenador.pages.faltas_capital'
            : 'tecnico.pages.faltas_capital';

        return view($view, $dados);
    }


    public function justifica(Request $request)
    {

        $falta = Falta::find($request->falta);
        $user = User::where('id', $falta->colaborador)->first();
        $inicio = Carbon::parse($falta->inicio);
        $fim = Carbon::parse($falta->fim);


        if ($request->efeito == 'ferias') {

            $agendas = Remanescente::find($request->agenda);

            if (!$falta || !$agendas) {
                return back();
            }


            $diffInHours = $fim->diffInHours($inicio);
            $diffInDays = $fim->diffInDays($inicio);

            $dias_ferias = $request->dias;
            $horas_ferias = $request->horas;
            $dias_faltas = $diffInDays;
            $horas_faltas = $diffInHours % 24;


            if ($dias_ferias >= $dias_faltas) {
                $new_days = $dias_ferias - $dias_faltas;
                $new_hours = $horas_ferias - $horas_faltas;

                if ($new_hours < 0) {
                    $new_hours = abs($new_hours);
                }
                $new_days -= $new_hours / 24; // Subtract hours from days
                $new_hours = $new_hours % 24; // Get remaining hours
                $new_days = intval($new_days); // Convert days to integer


                $agendas->update([
                    'dias' => $new_days,
                    'horas' => $new_hours,
                ]);
            } else {
                return back();
            }
        }

        $falta->update([
            'progress' => $falta->progress + 25,
            'status' => 'concluido',
        ]);
        if ($request->efeito == 'ferias') {

            $message = $user->name . ' A Sua Ausencia  de ' . $inicio . ' à ' . $fim . ' com o motivo de:' . $falta->motivo . ' Ja Foi Dado o Seu Tratamento Pelo Que Se Fez um Desconto nos Dias Remanescente de Férias Equivalentes aos Dias de Ausência';
        } else {

            $message = $user->name . ' A Sua Ausencia  de ' . $inicio . ' à ' . $fim . ' com o motivo de: ' . $falta->motivo . ' Ja Foi Dado o Seu Tratamento Pelo Que Foi Tratado como Falta com justificação';
        }

        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($user->email)->send(new FaltaEmail($data));


        return back();
    }

    public function processos()
    {
        $directs = Direccao::pluck('director');
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $directores = User::whereIn('id', $directs)->where('estado', '!=', 'inativo')->get();
        $processos = Processo::get();
        $direccaos = Direccao::get();
        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {

            return view('coordenador.pages.processos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,

            ]);
        } else {
            return view('tecnico.pages.processos', []);
        }
    }

    public function processo_add(Request $request)
    {
        // Validate the request
        $request->validate([
            'director' => 'required',
            'pelorio' => 'required',
            'file' => 'required|file|mimes:pdf', // Add any necessary validation rules for the PDF file
        ]);
        $pelorio = User::where('funcao', $request->pelorio)->first();
        $direccao = Direccao::where('director', '=', $request->director)->first();
        $director = User::where('id', $request->director)->first();
        // Generate a unique name for the PDF file
        $pdfName = time() . $request->file('file')->getClientOriginalName();

        // Move the uploaded PDF to the desired storage location
        $request->file('file')->move(public_path('assets/images/users'), $pdfName);

        $processoDate = [
            'anexo' => $pdfName,
            'titulo' => $request->titulo,
            'direccao' => $direccao->id,
            'elaboracao' => 'null',
            'verificacao' => 'null',
            'aprovacao' => $request->pelorio,
            'progress' => 0,
            'status' => 'open',
            'revisao' => 0,
            'orientation' => $request->orientation,
        ];

        Processo::create($processoDate);
        $director->email = 'manuel.dala@multitel.co.ao';

        $message = 'Qualidade criou um processo que necessita de sua atenção e aprovação';
        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($director->email)->send(new ProcessoEmail($data));


        return back();
    }

    public function processos_verificar(Request $request)
    {
        $pelorio = 'manuel.dala@multitel.co.ao';
        $processo = Processo::where('id', $request->processo)->first();
        $qualidade = User::where('id', Auth::user()->id)->first();
        $signature = Signature::where('colaborador', Auth::user()->id)->first();
        $sign = $signature->signature;
        $meu = Meu::where('colaborador', Auth::user()->id)->first();
        $departamento = Departamento::where('id', $meu->departamento)->first();
        $funcao = $departamento->departamento;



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
                if ($processo->orientation == 'h') {
                    $signatureWidth = 40; // Reduce the width to make the signature smaller
                    $signatureHeight = 24; // Reduce the height to maintain aspect ratio
                    $newX = 180;
                    $newY = 105;

                    // Add the smaller signature image to the second page
                    $pdf->Image($signaturePath, $newX, $newY, $signatureWidth, $signatureHeight);

                    // Add the $funcao and $dataActual variables to the second page
                    $pdf->SetXY(145, 100); // Adjust the X and Y coordinates for the desired position
                    $pdf->Cell(100, 10, $funcao, 0, 0, 'C');
                    $pdf->SetXY(125, 125); // Adjust the X and Y coordinates for the desired position
                    $pdf->Cell(120, 10, $dataActual, 0, 0, 'C');
                } else {
                    $signatureWidth = 40; // Reduce the width to make the signature smaller
                    $signatureHeight = 24; // Reduce the height to maintain aspect ratio
                    $newX = 180;
                    $newY = 105;

                    // Add the smaller signature image to the second page
                    $pdf->Image($signaturePath, $newX, $newY, $signatureWidth, $signatureHeight);

                    // Add the $funcao and $dataActual variables to the second page
                    $pdf->SetXY(145, 100); // Adjust the X and Y coordinates for the desired position
                    $pdf->Cell(100, 10, $funcao, 0, 0, 'C');
                    $pdf->SetXY(125, 125); // Adjust the X and Y coordinates for the desired position
                    $pdf->Cell(120, 10, $dataActual, 0, 0, 'C');
                }
            }
        }

        // Generate a new PDF with the signatures
        $newPdfFilename = 'processo_verifi' . time() . '.pdf';
        $signedPdfPath = public_path('assets/images/users/' . $newPdfFilename); // Change the filename as needed
        $pdf->Output($signedPdfPath, 'F');

        // Replace the original file with the signed PDF
        if (file_exists($signedPdfPath)) {
            // Delete the original file
            unlink($originalPdfPath);
        }

        $processo->update(['verificacao' => Auth::user()->id, 'progress' => $processo->progress + 25, 'anexo' => $newPdfFilename]);

        $message = "{$qualidade->name} Verificou o Processo referente  {$processo->titulo}";
        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($pelorio)->send(new ProcessoEmail($data));

        return back();
    }

    public function processos_publicar(Request $request)
    {
        $colaborador = Departamento::where('id', 19)->pluck('coordenador');
        $apoio = User::where('id', $colaborador)->first();
        $apoio->email = 'manuel.dala@multitel.co.ao';
        $processo = Processo::where('id', $request->processo)->first();
        $qualidade = User::where('id', $processo->verificacao)->first();
        $processo->update(['progress' => $processo->progress + 15]);
        $message = "{$qualidade->name} Verificou o Processo referente  {$processo->titulo} e solicita publicação do mesmo ";
        $data = ['message' => $message]; // Data to be passed to the email view
        Mail::to($apoio->email)->send(new ProcessoEmail($data));

        return back();
    }

    public function processos_todos(Request $request)
    {

        $directs = Direccao::pluck('director');

        if ($request->processo) {
            $procurados = Processo::where('titulo', 'like', '%' . $request->processo . '%')->get();
        } else {
            $procurados = Processo::get();
        }

        $directores = User::whereIn('id', $directs)->where('estado', '!=', 'null')->get();
        $processos = Processo::get();
        $meu = Meu::where('colaborador', Auth::user()->id)->get('direccao');
        ////////////////////////////////////////////////
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $colaboradorIds = $colaboradores->pluck('id')->toArray();

        $direccaos = Direccao::whereIn('director', $colaboradorIds)
            ->where('sigla', '!=', 'CTO')
            ->get();
        if (Auth::user()->hasRole('director') && Auth::user()->estado != 'null') {
            return view('director.pages.processos_todos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'meu' => $meu,
                'procurados' => $procurados,

            ]);
        } elseif (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {

            return view('coordenador.pages.processos_todos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'meu' => $meu,
                'procurados' => $procurados,

            ]);
        } elseif (Auth::user()->hasRole('chefe') && Auth::user()->estado != 'null') {

            return view('chefe.pages.processos_todos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'meu' => $meu,
                'procurados' => $procurados,

            ]);
        } else {
            return view('tecnico.pages.processos_todos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,
                'meu' => $meu,
                'procurados' => $procurados,

            ]);
        }
    }

    public function transportes()
    {
        $meses = Meses::get();
        $colaboradores = User::where('estado', 'activo')->orderBy('name', 'asc')->get();
        $viaturas = Viatura::where('status', 'open')->get();


        $colaboradores_emails = User::where('estado', '!=', 'inativo')->pluck('email')->toArray();
        $anos = Ano::where('status', 'open')->first();

        $pedidos = Pedido::where('solicitante', Auth::user()->id)->get();

        $etinerarios = Etinerario::whereIn('pedido', $pedidos->pluck('id')->toArray())->get();
        $passageiros = Passageiro::whereIn('pedido', $pedidos->pluck('id')->toArray())->get();


        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {

            return response()
                ->view('coordenador.pages.transportes', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'colaboradores_emails' => $colaboradores_emails,
                    'pedidos' => $pedidos,
                    'etinerarios' => $etinerarios,
                    'passageiros' => $passageiros,
                    'viaturas' => $viaturas,
                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()
                ->view('tecnico.pages.transportes', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'colaboradores_emails' => $colaboradores_emails,
                    'pedidos' => $pedidos,
                    'etinerarios' => $etinerarios,
                    'passageiros' => $passageiros,
                    'viaturas' => $viaturas,
                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
        if (Auth::user()->hasRole('chefe') && Auth::user()->estado != 'inativo') {

            return response()
                ->view('chefe.pages.transportes', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'colaboradores_emails' => $colaboradores_emails,
                    'pedidos' => $pedidos,
                    'etinerarios' => $etinerarios,
                    'passageiros' => $passageiros,
                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }
    public function valid_email(Request $request)
    {
        dd('ola');
        $emails = $request->input('emails'); // Array of emails to validate
        $existingEmails = User::where('estado', '!=', 'inativo')->whereIn('email', $emails)->pluck('email')->toArray();

        return response()->json($existingEmails);
    }




    public function transportes_add(Request $request)
    {
        // Your code to get current year and month
        $currentDate = Carbon::now();
        $year = $currentDate->year;
        $anos = Ano::where('ano', $year)->first();
        $ano = $anos->id;
        $month = $currentDate->month;
        $meu = Meu::where('colaborador', Auth::user()->id)->first();
        $progress = 25;
        $status = 'open';
        $failures = 0;
        $viatura = 0;
        $direccao = Direccao::where('id', $meu->direccao)->first();
        $director = User::where('id', $direccao->director)->first();



        // Create a new pedido
        $pedido = Pedido::create([
            'solicitante' => Auth::user()->id,
            'viatura' => $viatura,
            'partida' => $request->partida,
            'chegada' => $request->chegada,
            'motorista' => $request->motorista,
            'tipo_pedido' => $request->tipo_pedido,
            'ano' => $ano,
            'mes' => $month,
            'direccao' => $meu->direccao,
            'departamento' => $meu->departamento,
            'progress' => $progress,
            'status' => $status,
        ]);

        // Iterate over etinerario data and create etinerarios
        foreach ($request->etinerario as $key => $etinerario) {
            // Check if an Etinerario record with the same pedido and rota IDs exists
            $existingEtinerario = Etinerario::where('pedido', $pedido->id)
                ->where('rota', $etinerario)
                ->first();

            if ($existingEtinerario) {
                // If it already exists, skip this one
                continue;
            }

            Etinerario::create([
                'pedido' => $pedido->id,
                'rota' => $etinerario,
                'descricao' => $request->descricao[$key], // Use the corresponding description
                'status' => $status,
            ]);
        }


        foreach ($request->passageiro as $passageiroEmail) {
            // Check if $passageiro exists in the database
            $passageiro = User::where('email', $passageiroEmail)->where('estado', '!=', 'inativo')->first();

            if ($passageiro) {
                // Check if a Passageiro record with the same colaborador and pedido IDs exists
                $existingPassageiro = Passageiro::where('colaborador', $passageiro->id)
                    ->where('pedido', $pedido->id)
                    ->first();

                if ($existingPassageiro) {
                    // If it already exists, skip this one
                    continue;
                }

                Passageiro::create([
                    'pedido' => $pedido->id,
                    'colaborador' => $passageiro->id,
                    'status' => $status // Set the appropriate status
                ]);
            } else {
                $failures++; // Increase the failures count
            }
        }


        // Your additional logic


        $message = Auth::user()->name . " Solicita aprovação para o seu Pedido de Transporte";
        $data = ['message' => $message];
        $director_email = $director->email;
        $director_email = 'manueljosedala@hotmail.com';


        // Send the email to the user with the new secret code
        Mail::to($director_email)->send(new TransporteEmail($data));
        return back()->with('failures', $failures);
    }

    public function transportes_edit(Request $request)
    {
        $pedido = Pedido::findOrFail($request->transporte);
        if ($request->accao == 'edit') {
            // Validation rules
            $rules = [
                'partida' => 'required|date_format:Y-m-d\TH:i',
                'chegada' => 'required|date_format:Y-m-d\TH:i|after:partida',
                'motorista' => 'required',
                'tipo_pedido' => 'required',
                'transporte' => 'required',
            ];


            // Custom error messages
            $messages = [
                'chegada.after' => 'A data de chegada deve ser superior à data de partida.',
            ];


            // Validate the request data
            $validator = Validator::make($request->all(), $rules, $messages);


            // Check if validation fails
            if ($validator->fails()) {

                return back()->withErrors($validator)->withInput();
            }

            // If validation passes, update the Pedido
            $currentDate = Carbon::now()->format('Y-m-d\TH:i');


            if ($request->partida >= $currentDate) {



                $dados = [
                    'partida' => $request->partida,
                    'chegada' => $request->chegada,
                    'motorista' => $request->motorista,
                    'tipo_pedido' => $request->tipo_pedido,
                ];

                $pedido->update($dados);
            }
        } else {
            Passageiro::whereIn('pedido', [$pedido->id])->delete();
            Etinerario::whereIn('pedido', [$pedido->id])->delete();
            $pedido->delete();
        }


        return back();
    }


    public function etinerario_update(Request $request)
    {
        if ($request->opt == 'delete') {
            Etinerario::where('id', $request->etinerario)->delete();
        } else {
            $status = 'open';

            // Check if the combination of pedido and etinerario already exists
            $existingEtinerario = Etinerario::where('pedido', $request->pedido)
                ->where('rota', $request->etinerario)
                ->first();

            if ($existingEtinerario) {
                // Handle the case where the combination already exists (e.g., show an error message)
                return redirect()->back()->with('error', 'The combination of pedido and etinerario already exists.');
            }

            // If the combination does not exist, create a new record
            Etinerario::create([
                'pedido' => $request->pedido,
                'rota' => $request->etinerario,
                'descricao' => $request->descricao,
                'status' => $status,
            ]);
        }

        return back();
    }
    public function passageiro_update(Request $request)
    {
        if ($request->opt == 'delete') {
            Passageiro::where('id', $request->passageiro)->delete();
        } else {
            $status = 'open';
            $colaborador = User::where('email', $request->passageiro)->first();
            $passanger = $colaborador->id;
            // Check if the combination of pedido and etinerario already exists
            $existingPassageiro = Passageiro::where('pedido', $request->pedido)
                ->where('colaborador', $passanger)
                ->first();


            if ($existingPassageiro) {
                // Handle the case where the combination already exists (e.g., show an error message)
                return redirect()->back()->with('error', 'The combination of pedido and etinerario already exists.');
            }


            // If the combination does not exist, create a new record
            Passageiro::create([
                'pedido' => $request->pedido,
                'colaborador' => $passanger,
                'status' => $status // Set the appropriate status
            ]);
        }

        return back();
    }



    public function redefinir(Request $request)
    {


        $user = User::where('id', $request->colaborador)->first();
        $user->update(['password' => Hash::make($request->password)]);
        $colaboradores = User::where('id', $request->colaborador)->get();
        // Generate a unique code for each Credencial
        $code_verifly = $this->generateUniqueCode();
        $credencial = Credencial::where('colaborador', $request->colaborador)->first();

        if (empty($credencial)) {

            // Create a new Credencial record for the Colaborador
            $colaborador = $user; // You should fetch the collaborator from the User model
            Credencial::create([
                'colaborador' => $colaborador->id,
                'times' => 0,
                'code_verifly' => $code_verifly,
            ]);

            $message = "{$code_verifly}";
            $data = ['message' => $message];


            // Send the email to the user with the new secret code
            Mail::to($user->email)->send(new SecretCodeEmail($data));
        }




        return response()->view('code', [
            'colaboradores' => $colaboradores,
        ]);
    }


    private function generateUniqueCode()
    {
        $uniqueCode = Str::random(10); // Generate a unique 10-character code
        // You can adjust the length as needed
        // Check if the code is already in use and generate a new one if necessary

        // You can add logic to ensure the code is unique in your application

        return $uniqueCode;
    }

    public function code(Request $request)
    {
        $colaboradores = User::where('id', $request->colaborador)->get();
        $credencial = Credencial::where('code_verifly', $request->code)->where('colaborador', $request->colaborador)->first();

        if ($credencial) {
            $credencial->update(['times' => 1]);

            return response()->view('welcome');
        }
        return response()->view('code', [
            'colaboradores' => $colaboradores,

        ]);
    }


    public function veiculos()
    {
        $viaturas = Viatura::get();
        $pedidos = Pedido::get();

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {

            return response()
                ->view('coordenador.pages.veiculos', [
                    'viaturas' => $viaturas,
                    'pedidos' => $pedidos,

                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()
                ->view('tecnico.pages.veiculos', [
                    'viaturas' => $viaturas,
                    'pedidos' => $pedidos,

                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }

    public function add_veiculo(Request $request)
    {
        // Validate the request
        $request->validate([
            'matricula' => 'required|string',
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'capacidade' => 'required',
            'descricao' => 'required|string',
        ]);
        // Add any necessary validation rules for the PDF file

        Viatura::create([
            'matricula' => $request->matricula,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'capacidade' => $request->capacidade,
            'descricao' => $request->descricao,
            'status' => 'open',
        ]);

        return back();
    }
    public function edit_veiculo(Request $request)
    {

        $veiculoData = [
            'matricula' => $request->matricula,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'capacidade' => $request->capacidade,
            'descricao' => $request->descricao,
            'status' => $request->status,
        ];

        Viatura::where('id', '=', $request->veiculo)->update($veiculoData);

        // Add any necessary validation rules for the PDF file



        return back();
    }

    public function delete_veiculo(Request $request)
    {
        $viaturaId = $request->input('viatura');

        // Check if there are open Pedido records associated with the given viatura
        $hasOpenPedidos = Pedido::where('viatura', $viaturaId)->where('status', 'open')->exists();

        if (!$hasOpenPedidos) {
            // No open Pedido records found, so it's safe to delete the Viatura
            $viatura = Viatura::find($viaturaId);

            if ($viatura) {
                $viatura->delete();
                return redirect()->back()->with('success', 'Viatura deleted successfully');
            } else {
                return redirect()->back()->with('error', 'Viatura not found');
            }
        } else {
            // There are open Pedido records, so don't delete the Viatura
            return redirect()->back()->with('error', 'Cannot delete Viatura with open Pedidos');
        }
    }



    public function pedidos($month)
    {
        $viaturas = Viatura::where('status', 'open')->get();
        $ano = Ano::where('status', 'open')->first();
        $meses = Meses::get();
        $actual = Meses::where('mes', $month)->first();
        $pedidos = Pedido::where('mes', $actual->id)->where('ano', $ano->id)->get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $etinerarios = Etinerario::get();
        $passageiros = Passageiro::get();
        $departamentos = Departamento::get();

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {

            return response()
                ->view('coordenador.pages.pedidos', [
                    'viaturas' => $viaturas,
                    'pedidos' => $pedidos,
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'etinerarios' => $etinerarios,
                    'passageiros' => $passageiros,
                    'actual' => $actual,
                    'departamentos' => $departamentos,

                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()
                ->view('tecnico.pages.pedidos', [
                    'viaturas' => $viaturas,
                    'pedidos' => $pedidos,
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'etinerarios' => $etinerarios,
                    'passageiros' => $passageiros,
                    'actual' => $actual,
                    'departamentos' => $departamentos,

                ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }

    public function transporteAction(Request $request)
    {
        try {
            $pedido = Pedido::findOrFail($request->pedido);
            $motivo = '';

            $progress = ($request->approvalStatus === 'recusar') ? 0 : 100;

            if ($progress == 0) {
                $motivo = $request->motivo;
            } else {
                $motivo = 'open';
            }

            $updateData = [
                'progress'   => $progress,
                'motorista'  => $request->filled('motorista') ? $request->motorista : $pedido->motorista,
                'viatura'    => $request->filled('viatura') ? $request->viatura : $pedido->viatura,
                'status'     => $motivo,
            ];

            $pedido->update($updateData);
            $tecnico = User::where('id', $pedido->solicitante)->first();
            $direccao = Direccao::where('id', $pedido->direccao)->first();
            $director = User::where('id', $direccao->director)->first();
            $tecnico_email = $tecnico->email;
            $director_email = $director->email;
            $message_director = '';
            $message_tecnico = '';
            //////////////////
            if ($progress == 100) {
                $message_director = Auth::user()->name . " Aprovou A Solicitação Transporte de {$tecnico->name}";
                $message_tecnico = Auth::user()->name . " Aprovou A  Sua Solicitação de Transporte";
            } else {
                $message_director = Auth::user()->name . " Rejeitou O pedido de Transporte de {$tecnico->name} Pelo seguinte:{$request->motivo}";
                $message_tecnico = Auth::user()->name . " Rejeitou A Sua Solicitação de Trasporte Pelo seguinte:{$request->motivo}";
            }
            //$director_email='manueljosedala@hotmail.com';
            // $tecnico_email='manueljosedala@hotmail.com';
            $data_director = ['message' => $message_director];
            $data_tecnico = ['message' => $message_tecnico];
            Mail::to($director_email)->send(new TransporteEmail($data_director));
            Mail::to($tecnico_email)->send(new TransporteEmail($data_tecnico));



            // Send the email to the user with the new secret code


            ////////////////////////

            return back()->with('success', 'Pedido updated successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $exception) {
            return back()->with('error', 'Pedido not found.');
        } catch (\Exception $exception) {
            return back()->with('error', 'An error occurred while updating the pedido.');
        }
    }

    public function meritos($month)
    {

        $ano = Ano::where('status', 'open')->first();
        $meses = Meses::get();
        $actual = Meses::where('mes', $month)->first();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();

        $peticaos = Peticao::where('ano', $ano->id)->where('mes', $actual->id)->where('solicitante', Auth::user()->id)->get();
        $peticaoIds = $peticaos->pluck('id')->toArray();
        $demandas = Demanda::whereIn('peticao', $peticaoIds)->get();

        $demandaIds = $demandas->pluck('id')->toArray();
        $similares = Similare::whereIn('demanda', $demandaIds)->get();

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()->view('tecnico.pages.meritos', [
                'meses' => $meses,
                'colaboradores' => $colaboradores,
                'actual' => $actual,
                'departamentos' => $departamentos,
                'peticaos' => $peticaos,
                'demandas' => $demandas,
                'similares' => $similares,

            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            return response()->view('coordenador.pages.meritos', [
                'meses' => $meses,
                'colaboradores' => $colaboradores,
                'actual' => $actual,
                'departamentos' => $departamentos,
                'peticaos' => $peticaos,
                'demandas' => $demandas,
                'similares' => $similares,

            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }

    public function requisicao(Request $request)
    {
        $anos = Ano::Where('status', 'open')->first();
        $meses = Meses::where('status', 'current')->first();
        $meu = Meu::where('colaborador', Auth::user()->id)->first();
        $departamento = Departamento::where('id', $meu->departamento)->first();
        $direccao = Direccao::where('id', $meu->direccao)->first();
        $area = '';
        $director = User::where('id', $direccao->director)->first();
        $colaborador = User::where('id', Auth::user()->id)->first();
        if ($direccao->sigla == 'DOT') {
            $area = 'tecnica';
        } else {
            $area = 'administrativa';
        }

        // Validate the incoming request data
        $validator = $request->validate([
            // Add rules for other fields as needed
            'description' => 'required',
            'nivel_solicitacao' => 'required|in:normal,urgente',
        ]);
        // Check if a Peticao with the same date already exists
        $existingPeticao = Peticao::where('solicitante', Auth::user()->id)
            ->where('descricao', $request->description)
            ->first();

        if ($existingPeticao) {
            // Handle the case where a Peticao with the same date already exists
            return back()->withErrors(['error' => 'Peticao with the same date already exists.']);
        }


        $req = Peticao::create([
            'solicitante' => Auth::user()->id,
            'peticao' => 'open',
            'descricao' => $request->description,
            'tipo' => '',
            'nivel' => $request->nivel_solicitacao,
            'area' => $area,
            'mes' => $meses->id,
            'ano' => $anos->id,
            'direccao' => $meu->direccao,
            'departamento' => $meu->departamento,
            'responsavel' => $departamento->coordenador,
            'director' => '',
            'cto' => '',
            'ceo' => '',
            'progress' => 10,
            'status' => 'open',
            'actual' => 'tecnico',
            'data_up' => now(), // Set to the current date and time
        ]);
        $validator = $request->validate([
            // Add rules for product fields
            "designacao.*" => 'required|string|max:255',
            "quantidade.*" => 'required|integer|min:1',
            "justificacao.*" => 'required|string', // Assuming 'justificacao' is a string field
        ]);

        // Loop through each set of demanda fields and insert into the database
        foreach ($request->designacao as $key => $designacao) {
            Demanda::create([
                'peticao' => $req->id, // Assuming 'id' is available in the request
                'designacao' => $request->designacao[$key],
                'grupo' => '', // Adjust as needed
                'preco_unitario' => 0, // Adjust as needed
                'quantidade' => $request->quantidade[$key],
                'justificacao' => $request->justificacao[$key],
                'fornecedor' => '', // Adjust as needed
                'nif_fornecedor' => '', // Adjust as needed
                'factura_proforma' => '', // Adjust as needed
                'fundamentacao' => '', // Adjust as needed
                'status' => 'open', // Adjust as needed
            ]);
        }

        //////////////// logica criação do merito em pdf e upload da fatura proforma no mesmo documento pdf //////////////////
        // Generate the Merito PDF


        $message = " {$colaborador->name} efectuou uma requisição de  pedido de compra :{$req->descricao}";

        $data = ['message' => $message]; // Data to be passed to the email view


        Mail::to($director->email)->send(new MeritoMail($data));

        return back();
    }

    public function requisicao_produto(Request $request)
    {


        $validator = $request->validate([
            // Add rules for product fields
            "designacao" => 'required|string|max:255',
            "grupo" => 'required|in:Equipamento Administrativo,Equipamento Básico,Equipamento de Teste e Medida,Equipamento Informático,Equipamento Networking,Internet,Meios,Publicidade e Marketing,Rede Cliente,Rede Core,Serviço,Sw/Aplicações,Outros',
            "preco" => 'required|numeric|min:0',
            "quantidade" => 'required|integer|min:1',
            "justificacao" => 'required|string',
            "fornecedor" => 'required|string|max:255',
            "nif" => 'required|string|max:255',
            "fundamento" => 'required|string',
        ]);


        // Generate a unique name for the PDF file
        $pdfName = 'Proforma_' . time() . $request->file("proforma")->getClientOriginalName();

        // Move the uploaded PDF to the desired storage location
        $request->file("proforma")->move(public_path('assets/images/users'), $pdfName);

        // Check if a Demanda with the same date already exists
        $existingDemanda = Demanda::where('peticao', $request->peticao)
            ->where('designacao', $request->input("designacao"))
            ->where('preco_unitario', $request->input("preco"))
            ->first();

        if ($existingDemanda) {
            // Handle the case where a Demanda with the same date already exists
            return back()->withErrors(['error' => 'Demanda with the same date already exists.']);
        }

        // Insert product into database
        $requerido = Demanda::create([
            'peticao' => $request->peticao,
            'designacao' => $request->input("designacao"),
            'grupo' => $request->input("grupo"),
            'preco_unitario' => $request->input("preco"),
            'quantidade' => $request->input("quantidade"),
            'justificacao' => $request->input("justificacao"),
            'fornecedor' => $request->input("fornecedor"),
            'nif_fornecedor' => $request->input("nif"),
            'factura_proforma' => $pdfName, // Adjust the storage path as needed
            'fundamentacao' => $request->input("fundamento"),
            'status' => 'open'
        ]);
        // Insert outras proformas into Comparativo model
        foreach ($request->file("comparado") as $outraProforma) {
            // Generate a unique name for the PDF file
            $pdfNameOutras = 'Outras_Proforma_' . time() . $outraProforma->getClientOriginalName();

            // Move the uploaded PDF to the desired storage location
            $outraProforma->move(public_path('assets/images/users'), $pdfNameOutras);

            Similare::create([
                'demanda' => $requerido->id,
                'factura_proforma' => $pdfNameOutras,
                'status' => 'open',
            ]);
        }


        // Additional processing or redirection after successful form submission
        // ...
        //////////////// logica criação do merito em pdf e upload da fatura proforma no mesmo documento pdf //////////////////
        // Generate the Merito PDF
        $merito = Peticao::where('id', $request->peticao)->first();
        $departamento = Departamento::where('id', $merito->departamento)->first();
        $direccao = Direccao::where('id', $merito->direccao)->first();
        $anos = Ano::where('id', $merito->ano)->first();


        $empresas = Demanda::where('peticao', $merito->id)->get();
        $colaboradores = User::get();
        $director = User::where('id', $direccao->director)->first();

        $pdf = PDF::loadView('pdf.merito', ['merito' => $merito, 'departamento' => $departamento, 'anos' => $anos, 'empresas' => $empresas, 'colaboradores' => $colaboradores, 'direccao' => $direccao, 'director' => $director]);


        // Generate a unique filename for the PDF, for example, using a timestamp
        $filename = 'merito_' . time() . '.pdf';

        // Save the PDF to the "assets/images/user" directory
        $pdf->save(public_path('assets/images/users/' . $filename));
        $merito->update(['peticao' => $filename]);

        return back();
    }

    public function requisicao_delete(Request $request)
    {
        $peticao = Peticao::find($request->peticao);

        if (!$peticao) {
            // Handle the case where the peticao record is not found
            return back()->with('error', 'Peticao not found');
        }

        $demandas = Demanda::where('peticao', $peticao->id)->get();

        foreach ($demandas as $demanda) {

            $demanda->delete();
        }



        $peticao->delete();

        return back()->with('success', 'Peticao and related records deleted successfully');
    }


    public function requisicao_edit(Request $request)
    {
        $peticao = Peticao::find($request->peticao);

        if (!$peticao) {
            // Handle the case where the peticao record is not found
            return back()->with('error', 'Peticao not found');
        }
        /////////////////////
        // Check if a Peticao with the same date already exists
        $existingPeticao = Peticao::where('solicitante', Auth::user()->id)
            ->where('descricao', $request->description)
            ->where('tipo', $request->tipo)
            ->where('nivel', $request->nivel)
            ->where('area', $request->area)
            ->first();

        if ($existingPeticao) {
            // Handle the case where a Peticao with the same date already exists
            return back()->withErrors(['error' => 'Peticao with the same date already exists.']);
        }
        /////////////////////

        // Update the Peticao record
        $peticaoData = [
            'descricao' => $request->description,
            'tipo' => $request->tipo,
            'nivel' => $request->nivel,
            'area' => $request->area,
        ];

        $peticao->update($peticaoData);

        return back()->with('success', 'Peticao updated successfully');
    }


    public function requisicao_fetch($demandaId)
    {
        $demanda = Demanda::findOrFail($demandaId);

        // You can adjust the data you want to send back to the frontend
        $data = [
            'designacao' => $demanda->designacao,
            'grupo' => $demanda->grupo,
            'preco_unitario' => $demanda->preco_unitario,
            'quantidade' => $demanda->quantidade,
            'justificacao' => $demanda->justificacao,
            'fornecedor' => $demanda->fornecedor,
            'nif_fornecedor' => $demanda->nif_fornecedor,
            'factura_proforma' => $demanda->factura_proforma,
            'fundamentacao' => $demanda->fundamentacao,
            'id' => $demanda->id

            // Add other fields as needed
        ];
        return response()->json($data);
    }


    public function requisicao_produto_update(Request $request)
    {

        $demanda = Demanda::where('id', $request->demanda)->first();

        // Check if demanda exists
        if (!$demanda) {
            dd('não encontrado!');
        }

        $similares = Similare::where('demanda', $request->demanda)->get();

        if ($request->opt == 'edit') {
            //// Editing the Service/Produto /////////
            // Validate the request  
            // Check if the Demanda exists
            if (!$demanda) {
                return back()->withErrors(['error' => 'Demanda not found.']);
            }
            // Generate a unique name for the PDF file
            $pdfName = $demanda->factura_proforma;
            if ($request->file("proforma")) {

                $pdfPath = public_path('assets/images/users/' . $demanda->factura_proforma);

                if (file_exists($pdfPath)) {
                    // Delete the original file
                    unlink($pdfPath);
                }

                $pdfName = 'Proforma_' . time() . $request->file("proforma")->getClientOriginalName();

                // Move the uploaded PDF to the desired storage location
                $request->file("proforma")->move(public_path('assets/images/users'), $pdfName);
            }

            // Update the Demanda attributes
            $demanda->update([
                'designacao' => $request->input("designacao"),
                'preco_unitario' => $request->input("preco"),
                'quantidade' => $request->input("quantidade"),
                'justificacao' => $request->input("justificacao"),
                'fornecedor' => $request->input("fornecedor"),
                'nif_fornecedor' => $request->input("nif"),
                'factura_proforma' => $pdfName, // Adjust the storage path as needed
                'fundamentacao' => $request->input("fundamentacao"),
                'status' => 'open',
            ]);
            foreach ($similares as $similare) {
                $pdfPath = public_path('assets/images/users/' . $similare->factura_proforma);

                if (file_exists($pdfPath)) {
                    // Delete the original file
                    unlink($pdfPath);
                }

                $similare->delete();
            }
            if ($request->file("outras")) {

                foreach ($request->file("outras") as $outraProforma) {
                    // Generate a unique name for the PDF file
                    $pdfNameOutras = 'Outras_Proforma_' . time() . $outraProforma->getClientOriginalName();
                    // Move the uploaded PDF to the desired storage location
                    $outraProforma->move(public_path('assets/images/users'), $pdfNameOutras);
                    Similare::create([
                        'demanda' => $requerido->id,
                        'factura_proforma' => $pdfNameOutras,
                        'status' => 'open',
                    ]);
                }
            }
        } else {

            foreach ($similares as $similare) {
                $pdfPath = public_path('assets/images/users/' . $similare->factura_proforma);

                if (file_exists($pdfPath)) {
                    // Delete the original file
                    unlink($pdfPath);
                }

                $similare->delete();
            }

            $pdfPath = public_path('assets/images/users/' . $demanda->factura_proforma);

            if (file_exists($pdfPath)) {
                // Delete the original file
                unlink($pdfPath);
            }

            $demanda->delete();
        }

        return back();
    }


    public function compras($month)
    {


        try {

            $ano = Ano::where('status', 'open')->first();
            $meses = Meses::get();
            $actual = Meses::where('mes', $month)->first();
            $direccao = Direccao::get();
            $peticaos = Peticao::where('mes', $actual->id)
                ->where('progress', '!=', 10)
                ->where('ano', $ano->id)
                ->get();
            $colaboradores = User::where('estado', '!=', 'inativo')->get();
            $departamentos = Departamento::get();
            $peticaoIds = $peticaos->pluck('id')->toArray();
            $demandas = Demanda::whereIn('peticao', $peticaoIds)->get();

            $demandaIds = $demandas->pluck('id')->toArray();
            $similares = Similare::whereIn('demanda', $demandaIds)->get();

            if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
                return response()->view('coordenador.pages.compras', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'actual' => $actual,
                    'departamentos' => $departamentos,
                    'peticaos' => $peticaos,
                    'demandas' => $demandas,
                    'similares' => $similares,
                ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                    ->header('Pragma', 'no-cache');
            } elseif (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
                return response()->view('tecnico.pages.compras', [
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
        } catch (\Exception $e) {

            // Log or handle the exception
            // For example: Log::error($e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function merito_action(Request $request)
    {
        $peticao = Peticao::findOrFail($request->peticao);
        $tecnico = User::where('id', $peticao->solicitante)->first();
        $value = $peticao->progress;
        $actual_data = $peticao->updated_at;

        if ($request->opt == 'aprovar') {
            if ($peticao->area == 'tecnica') {
                $value += 20;
            } else {
                $value += 30;
            }
            $message = " Logistica aprovou seu pedido de compra :{$peticao->descricao}";
        } else {
            $value = 0;
            $message = " Logistica Rejeitou seu pedido de compra :{$peticao->descricao}";
        }

        $peticao->update(['progress' => $value, 'actual' => 'logistica', 'data_up' => $actual_data]);




        $data = ['message' => $message]; // Data to be passed to the email view

        Mail::to($tecnico->email)->send(new MeritoMail($data));

        return back();
    }

    public function forget()
    {
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        return response()->view('forget', [
            'colaboradores' => $colaboradores,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
            ->header('Pragma', 'no-cache');
    }

    public function forgered(Request $request)
    {
        $user = User::where('email', $request->email)->firstOrFail();
        $message = '';
        $credencials = Credencial::get();


        // Generate a unique code for each Credencial
        $code_verifly = $this->generateUniqueCode();
        $credencial = Credencial::where('colaborador', $user->id)->first();
        if ($credencial->times == 0) {
            return response()->view('redefinicao', [
                'colaborador' => $user,
                'credencials' => $credencials,
            ]);
        }
        if (empty($credencial)) {
            // Create a new Credencial record for the Colaborador
            $colaborador = $user; // You should fetch the collaborator from the User model
            Credencial::create([
                'colaborador' => $colaborador->id,
                'times' => 0,
                'code_verifly' => $code_verifly,
            ]);

            $message = "{$code_verifly}";
        } else {
            $credencial->update(['times' => 0]);
            $message = "{$credencial->code_verifly}";
        }
        $data = ['message' => $message];
        // Send the email to the user with the new secret code
        Mail::to($user->email)->send(new SecretCodeEmail($data));





        return response()->view('redefinicao', [
            'colaborador' => $user,
            'credencials' => $credencials
        ]);
    }
    public function redefinition(Request $request)
    {
        try {
            // Find the credencial by code_verifly
            $credencial = Credencial::where('code_verifly', $request->code)->firstOrFail();

            // Get the currently authenticated user
            $colaborador = User::where('id', $credencial->colaborador)->first();

            // Check if passwords match
            if ($request->senha == $request->re_senha) {
                // Update the user's password
                $colaborador->update(['password' => Hash::make($request->senha)]);

                // Update the credencial's times
                $credencial->update(['times' => 1]);

                // Redirect to the welcome page
                return redirect('/');
            } else {
                // Passwords don't match
                return back()->withErrors(['re_senha' => 'As senhas não coincidem.'])->withInput();
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Credencial not found
            return back()->withErrors(['code' => 'Código de verificação inválido.'])->withInput();
        }
    }

    public function compras_financas($month)
    {


        try {

            $ano = Ano::where('status', 'open')->first();
            $meses = Meses::get();
            $actual = Meses::where('mes', $month)->first();
            $direccao = Direccao::get();
            $peticaos = Peticao::where('mes', $actual->id)
                ->where('ano', $ano->id)
                ->get();

            $colaboradores = User::where('estado', '!=', 'inativo')->get();
            $departamentos = Departamento::get();
            $peticaoIds = $peticaos->pluck('id')->toArray();
            $demandas = Demanda::whereIn('peticao', $peticaoIds)->get();

            $demandaIds = $demandas->pluck('id')->toArray();
            $similares = Similare::whereIn('demanda', $demandaIds)->get();

            if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
                return response()->view('coordenador.pages.pagamentos', [
                    'meses' => $meses,
                    'colaboradores' => $colaboradores,
                    'actual' => $actual,
                    'departamentos' => $departamentos,
                    'peticaos' => $peticaos,
                    'demandas' => $demandas,
                    'similares' => $similares,
                ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                    ->header('Pragma', 'no-cache');
            } elseif (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
                return response()->view('tecnico.pages.pagamentos', [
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
        } catch (\Exception $e) {

            // Log or handle the exception
            // For example: Log::error($e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function merito_pagamentos(Request $request)
    {
        $peticao = Peticao::findOrFail($request->peticao);
        $tecnico = User::where('id', $peticao->solicitante)->first();
        $value = $peticao->progress;
        $actual_data = $peticao->updated_at;

        if ($request->opt == 'aprovar') {

            $value += 20;
            $message = " Departamento de finaças Efectuo PAgamento do seu pedido de compra :{$peticao->descricao}";
        } else {
            $value = 0;
            $message = " Departamento de finaças Rejeitou o PAgamento do seu pedido de compra :{$peticao->descricao}";
        }

        $peticao->update(['progress' => $value, 'actual' => 'finanças', 'data_up' => $actual_data]);



        $data = ['message' => $message]; // Data to be passed to the email view

        Mail::to($tecnico->email)->send(new MeritoMail($data));

        return back();
    }

    public function merito_recibo(Request $request)
    {
        $peticao = Peticao::findOrFail($request->peticao);
        $value = $peticao->progress;
        $actual_data = $peticao->updated_at;


        $value += 10;


        $peticao->update(['progress' => $value, 'actual' => 'close', 'data_up' => $actual_data]);

        return back();
    }

    public function documentos()
    {

        $directs = Direccao::pluck('director');
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $directores = User::whereIn('id', $directs)->where('estado', '!=', 'null')->get();
        $processos = Processo::where('progress', '>=', 90)->get();
        $direccaos = Direccao::get();

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return view('tecnico.pages.documentos', [
                'directores' => $directores,
                'processos' => $processos,
                'colaboradores' => $colaboradores,
                'direccaos' => $direccaos,

            ]);
        }
    }

    public function interinar_chefia()
    {
        $colaboradores = User::get();


        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            $interno = Interino::where('interino', Auth::user()->id)->first();
            $my = Meu::where('colaborador', Auth::user()->id)->first();
            $meus = Meu::where('departamento', $my->departamento)->pluck('colaborador');
            $ferias = Ferias::whereIN('colaborador', $meus)->where('status', 'tecnico')->get();
            return view('tecnico.pages.interinar', ['ferias' => $ferias, 'colaboradores' => $colaboradores]);
        }
    }

    public function indicador(Request $request)
    {

        $trimestre = Trimestre::where('status', 'open')->first();
        // Validação dos dados de entrada
        $request->validate([
            'indicador' => 'required|string|max:255',
            'departamento' => 'required|exists:departamentos,id',
            'tipo' => 'required|string|max:255',
        ]);

        // Verificar se o departamento existe
        $departamento = Departamento::find($request->departamento);

        // Se o departamento não existir, retornar com uma mensagem de erro
        if (!$departamento) {
            return back()->withErrors(['departamento' => 'Departamento não encontrado.']);
        }

        // Dados a serem inseridos
        $data = [
            'indicador' => $request->indicador,
            'ano' => $trimestre->ano,
            'departamento' => $request->departamento,
            'direccao' => $departamento->direccao,
            'status' => 'open',
            'tipo' => $request->tipo,
        ];


        // Inserir os dados na tabela 'indicadores'
        Indicador::create($data);

        // Retornar para a página anterior com uma mensagem de sucesso
        return back()->with('success', 'Indicador adicionado com sucesso.');
    }

    public function edit_indicador($id)
    {
        // Encontrar o indicador pelo ID ou falhar com 404
        $indicador = Indicador::findOrFail($id);

        // Determinar o novo status com um operador ternário
        $status = ($indicador->status == 'open') ? 'off' : 'open';

        // Atualizar o status diretamente
        $indicador->update(['status' => $status]);

        // Redirecionar de volta
        return back();
    }


    public function add_kpi(Request $request)
    {
        // Validação da entrada
        /*  $request->validate([
            'indicador' => 'required|array',
            'indicador.*' => 'required|exists:indicadors,id',
            'meta' => 'required|array',
            'meta.*' => 'required|string',
        ]);*/

        // Criação dos registros na tabela 'indices'
        $indicesData = [];
        $indicesDataa = [];
        $data = now()->format('Y-m-d'); // ou outra lógica para definir a data
        foreach ($request->indicador as $key => $indicadorId) {
            $indicesData[] = [
                'indicador' => $indicadorId,
                'meta' => $request->meta[$key],
                'realizado' => '-1', // Valor padrão
                'desvio' => '0', // Valor padrão
                'data' => $data,
                'status' => 'open', // Valor padrão
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach ($request->indicadorr as $key => $indicadorId) {
            $indicesDataa[] = [
                'indicador' => $indicadorId,
                'meta' => $request->metaa[$key],
                'realizado' => '-1', // Valor padrão
                'desvio' => '0', // Valor padrão
                'data' => $data,
                'status' => 'open', // Valor padrão
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Indice::insert($indicesData);
        Indice::insert($indicesDataa);

        // Obtendo o ano do Trimestre
        $trimestre = Trimestre::where('status', 'open')->first();
        if (!$trimestre) {
            return back()->withErrors(['error' => 'Trimestre aberto não encontrado']);
        }

        // Gerar o PDF com os dados dos índices criados
        /*  $indices = Indice::where('data', $data)->get();
        $pdf = PDF::loadView('pdf_template', compact('indices'));

        // Salvar o PDF em um caminho específico
        $pdfPath = storage_path('app/public/kpis/') . 'kpi_' . $data . '.pdf';
        $pdf->save($pdfPath);*/

        // Criação do registro na tabela 'kpis'

        $m = now()->format('Y-m');

        // Fetch the existing records for the current month
        $last_k = Kpi::where('data', 'like', $m . '%')->get();

        // Determine the week number
        $t = $last_k->count() + 1;
        $descricao = $t . 'ª Semana';

        // Assume $trimestre and $data are correctly defined and accessible
        $trimestre = Trimestre::where('status', 'open')->first();
        //$data = now()->format('Ymd_His');

        // Create a new Kpi record
        Kpi::create([
            'descricao' => $descricao,
            'ano' => $trimestre->ano,
            'data' => $data,
            'anexo' => '.pdf',
            'status' => 'open',
        ]);

        return back()->with('success', 'KPIs adicionados com sucesso!');
    }

    public function calcularDesvioPercentual($meta, $realizado)
    {
        $media = ($meta - $realizado) / $meta;
        $desvio_percentual = $media * 100;

        if ($desvio_percentual < 0) {
            return 0;
        } else {
            return ceil($desvio_percentual);
        }
    }

    public function add_resultado(Request $request)
    {
        foreach ($request->indice as $key => $indiceId) {
            $indice = Indice::find($indiceId);
            if ($indice) {
                $indice->realizado = $request->realizado[$key];
                $indice->desvio = $this->calcularDesvioPercentual($indice->meta, $request->realizado[$key]);
                $indice->save();
            }
        }

        // Redireciona com mensagem de sucesso
        return back()->with('success', 'KPIs Resultados actualizados com sucesso!');
    }


    public function kpi()
    {
        $trimestre = Trimestre::where('status', 'open')->first();
        $meses = Meses::all();
        $anos = Ano::get();
        $actuals = Ano::where('ano', '=', $trimestre->ano)->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::where('sigla', '!=', 'DCG')->where('sigla', '!=', 'CTO')->get();
        $deps = Departamento::where('sigla', 'UNR')->orWhere('sigla', 'UAQ')->orWhere('sigla', 'DCH')->get();
        $indicadores = Indicador::where('ano', $trimestre->ano)->get();
        $indics = Indicador::where('ano', $trimestre->ano)->pluck('id');
        $indices = Indice::whereIn('indicador', $indics)->get();
        $kpis = Kpi::get();

        foreach ($kpis as $kpi) {
            $total = $indices->where('data', $kpi->data)->count();
            $realizados = $indices->where('data', $kpi->data)->where('realizado', '!=', '-1')->count();
            $kpi->percentual_conclusao = $total > 0 ? ($realizados / $total) * 100 : 0;
        }

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return view('tecnico.pages.kpi', [
                'anos' => $anos,
                'meses' => $meses,
                'actuals' => $actuals,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
                'indicadores' => $indicadores,
                'indices' => $indices,
                'deps' => $deps,
                'kpis' => $kpis
            ]);
        } elseif (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            return view('coordenador.pages.kpi', [
                'anos' => $anos,
                'meses' => $meses,
                'actuals' => $actuals,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
                'indicadores' => $indicadores,
                'indices' => $indices,
                'deps' => $deps,
                'kpis' => $kpis
            ]);
        }
    }


    public function info_kpi($id)
    {

        $kpi = Kpi::where('id', $id)->first();
        $direccaos = Direccao::where('sigla', '!=', 'DCG')->where('sigla', '!=', 'CTO')->get();
        $deps = Departamento::where('sigla', 'UNR')->orWhere('sigla', 'UAQ')->get();
        $trimestre = Trimestre::where('status', 'open')->first();
        $indicadores = Indicador::where('ano', $trimestre->ano)->where('status', 'open')->get();
        $departamentos = Departamento::get();
        $indices = Indice::where('data', $kpi->data)->get();
        $indcs = Indice::where('data', '<', $kpi->data)->get();

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return view('tecnico.pages.info_kpi', [
                'kpi' => $kpi,
                'direccaos' => $direccaos,
                'deps' => $deps,
                'indicadores' => $indicadores,
                'departamentos' => $departamentos,
                'indices' => $indices,
                'indcs' => $indcs,

            ]);
        } elseif (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            return view('coordenador.pages.info_kpi', [
                'kpi' => $kpi,
                'direccaos' => $direccaos,
                'deps' => $deps,
                'indicadores' => $indicadores,
                'departamentos' => $departamentos,
                'indices' => $indices,
                'indcs' => $indcs,

            ]);
        }
    }


    ///////////////////// logica reembolso ///////////////////
    public function refund($month)
    {

        $ano = Ano::where('status', 'open')->first();
        $meses = Meses::get();
        $actual = Meses::where('mes', $month)->first();

        $despesas = Despesa::with('itens')->where('colaborador', Auth::user()->id)->get();



        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()->view('tecnico.pages.refund', [
                'meses' => $meses,
                'actual' => $actual,
                'despesas' => $despesas,


            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
        }
    }

    ///////////////////// logica  ///////////////////
    public function meeting($month)
    {
        $ano = Ano::where('status', 'open')->first();
        $meses = Meses::all();
        $salas = Sala::all();
        $actual = Meses::where('mes', $month)->first();
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();
        $reuniaos = Reuniao::get();
        $ren = $reuniaos->pluck('id');
        $participantes = Participante::whereIn('reuniao', $ren)->get();
        $anexos = Reuniao_evidencia::whereIn('reuniao', $ren)->get();
        $convidados = Convidado::whereIn('reuniao', $ren)->get();
        $recursos = RecursoSala::get();

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()->view('tecnico.pages.meeting', [
                'meses' => $meses,
                'actual' => $actual,
                'month' => $month,
                'colaboradores' => $colaboradores,
                'reuniaos' => $reuniaos,
                'participantes' => $participantes,
                'anexos' => $anexos,
                'convidados' => $convidados,
                'salas' => $salas,
                'recursos' => $recursos,
            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            return response()->view('coordenador.pages.meeting', [
                'meses' => $meses,
                'actual' => $actual,
                'month' => $month,
                'colaboradores' => $colaboradores,
                'reuniaos' => $reuniaos,
                'participantes' => $participantes,
                'anexos' => $anexos,
                'convidados' => $convidados,
                'salas' => $salas,
                'recursos' => $recursos,
            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }

    public function meeting_add(Request $request)
    {
        try {
            $mes = Meses::where('status', 'current')->first();
            $ano = Ano::where('status', 'open')->first();
            $code = Str::random(8);
            $meu = Meu::where('colaborador', Auth::user()->id)->first();
            $sala = Sala::where('descricao', $request->local)->first();

            // Garante que o código é único
            while (Reuniao::where('code', $code)->exists()) {
                $code = Str::random(8);
            }

            // 🔎 Validação de conflito de horários
            $existeConflito = Reuniao::where('local', $request->local)
                ->whereDate('data_inicio', \Carbon\Carbon::parse($request->inicio)->toDateString()) // mesmo dia
                ->where(function ($query) use ($request) {
                    $query->whereBetween('data_inicio', [$request->inicio, $request->fim])
                        ->orWhereBetween('data_fim', [$request->inicio, $request->fim])
                        ->orWhere(function ($query) use ($request) {
                            $query->where('data_inicio', '<=', $request->inicio)
                                ->where('data_fim', '>=', $request->fim);
                        });
                })
                ->exists();

            if ($existeConflito) {
                return redirect()->back()->with('error', 'Já existe uma reunião/evento agendado para essa sala nesse horário.');
            }

            // Prepara dados para criar a reunião
            $dados = [
                'titulo' => $request->titulo,
                'objectivo' => $request->objectivo,
                'mes' => $mes->id,
                'ano' => $ano->id,
                'departamento' => $meu->departamento,
                'direccao' => $meu->direccao,
                'data_inicio' => $request->inicio,
                'data_fim' => $request->fim,
                'local' => $request->local,
                'nivel' => $request->nivel,
                'acta' => $request->acta ? 'yes' : 'no',
                'relatorio' => $request->relatorio ? 'yes' : 'no',
                'lista' => $request->lista_presenca ? 'yes' : 'no',
                'convidado' => $request->convidado ? 'yes' : 'no',
                'anfitreao' => $request->organizador_id,
                'status' => 'new',
                'code' => $code,
            ];
            $resp = User::where('id', $request->organizador_id)->first();

            $dad = [
                'code' => $code
            ];
            // dd($dad);

            $reuniao = Reuniao::create($dados);
            Mail::to($resp->email)->send(new MeetingMail($dad));

            $dados1 = [
                'evento'  => $request->evento,
                'reuniao' => $reuniao->id,
                'sala'    => $sala->id,
                'status'  => 'open',
            ];

            $evento = Evento::create($dados1);

            // Handle participants - abordagem simplificada
            if ($request->has('participantes_ids') && is_array($request->participantes_ids)) {
                foreach ($request->participantes_ids as $participanteId) {
                    $dado2 = [
                        'participante' => $participanteId,
                        'reuniao' => $reuniao->id,
                        'local' => $request->tipo_presenca[$participanteId] ?? 'Presencial',
                        'status' => 'Ausente',
                    ];

                    Participante::create($dado2);
                }
            }

            $dados3 = [
                'titulo' => 'lista de presença',
                'tipo_anexo' => 'lista',
                'reuniao' => $reuniao->id,
                'anexo' => 'lista',
                'elaborado' => Auth::user()->id,
            ];

            Reuniao_evidencia::create($dados3);

            return redirect()->back()->with('success', 'Reunião adicionada com sucesso.');
        } catch (\Exception $e) {
            // Log do erro para debugging
            \Log::error('Erro ao criar reunião: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao adicionar reunião: ' . $e->getMessage());
        }
    }

    ////teste enviar codigo
    public function enviarCodigo(Request $request)
    {

        $request->validate([
            'telefone' => 'required',
            'colaborador' => 'required',
            'lista' => 'required'
        ]);

        $participanteId = $request->colaborador;

        // Buscar participante e reunião
        $participante = Participante::findOrFail($request->lista);
        $reuniao = Reuniao::findOrFail($participante->reuniao);

        // Mescla código: ID + code da reunião
        //$codigoConfirmacao = $participanteId;

        static $codigosUsados = [];

        do {
            $codigoConfirmacao = 'MTL-' . random_int(0, 200);
        } while (in_array($codigoConfirmacao, $codigosUsados));
        $codigosUsados[] = $codigoConfirmacao;

        // Guarda o código na sessão
        session(['codigo_confirmacao_' . $participanteId => $codigoConfirmacao]);

        // Monta mensagem
        $telefone = '';
        $mensagem = "Confirmação para a reunião '{$reuniao->titulo}' é: {$codigoConfirmacao}";

        // Chama a API de SMS
        /* $response = Http::get('http://10.144.251.11:8800/?User=nowsms&Password=nowsms&PhoneNumber=$contacto->telefone&text=$msg', [
            'to' => $request->telefone,
            'message' => $mensagem,
            // se a API exigir credenciais:
            'api_key' => env('SMS_API_KEY'),
        ]); */



        $mensagemUrl = urlencode($mensagem);

        $link = "http://10.144.251.11:8800/?User=nowsms&Password=nowsms&PhoneNumber={$request->telefone}&Text={$mensagemUrl}";

        $response = file_get_contents($link);



        if ($response !== false) {
            return back()->with('success', 'O código de confirmação foi enviado para o seu número.')
                ->with('abrirCodigo', $request->colaborador);
        } else {
            return back()->with('error', 'Erro ao enviar SMS. Verifique o servidor de SMS.');
        }
    }

    // Verificar codigo de confirmação
    public function verificarCodigo(Request $request)
    {
        $request->validate([
            'colaborador' => 'required',
            'lista' => 'required',
            'codigo' => 'required'
        ]);

        $participante = Participante::findOrFail($request->lista);
        $reuniao = Reuniao::findOrFail($participante->reuniao);

        // Código esperado (id do participante)
        $participanteId = $request->colaborador;
        //Recupera o código guardado na sessão
        $codigoEsperado = session('codigo_confirmacao_' . $participanteId);

        if ($codigoEsperado && $request->codigo === $codigoEsperado) {
            // Marca como presente
            $participante->status = 'presente';
            $participante->save();

            return back()->with('success', 'Presença confirmada com sucesso!');
        } else {
            return back()->with('error', 'Código incorreto, tente novamente.')
                ->with('abrirCodigo', $request->colaborador); // reabre modal
        }
    }


    // Função que lista as salas com as suas atividades
    public function dashboard()
    {
        $salas = Sala::all();
        $eventos = Evento::all();
        $reunioes = Reuniao::all();
        $colaboradores = User::all();

        return view('tecnico.pages.dashboard_salas', compact('salas', 'eventos', 'reunioes', 'colaboradores'));
    }

    // Função de Uso da sala
    public function usoSala()
    {
        $now = Carbon::now('Africa/Luanda');

        // Carrega tudo (ou ajusta query para tua realidade)
        $salas = Sala::all();
        $eventos = Evento::all(); // ou Evento::where(...)->get();

        // função local para parse robusto (vê vários formatos)
        $parseDate = function ($raw) {
            $formats = ['Y-m-d\TH:i:s', 'Y-m-d\TH:i', 'Y-m-d H:i:s', 'Y-m-d H:i'];
            foreach ($formats as $fmt) {
                try {
                    return Carbon::createFromFormat($fmt, $raw, 'Africa/Luanda');
                } catch (\Exception $e) {
                }
            }
            // fallback
            try {
                return Carbon::parse($raw, 'Africa/Luanda');
            } catch (\Exception $e) {
                return null;
            }
        };

        foreach ($salas as $sala) {
            $sala->em_uso = false; // default
            $eventosSala = $eventos->where('sala', $sala->id);

            foreach ($eventosSala as $ev) {
                $inicio = $parseDate($ev->data_inicio);
                $fim = $parseDate($ev->data_fim);

                if (! $inicio || ! $fim) {
                    // opcional: log para debug
                    \Log::warning("Evento {$ev->id} tem datas inválidas: {$ev->data_inicio} / {$ev->data_fim}");
                    continue;
                }

                if ($now->between($inicio, $fim, true)) {
                    $sala->em_uso = true;
                    break; // já sabemos que está ocupada
                }
            }
        }

        // totals
        $totalSalas = $salas->count();
        $ocupadas = $salas->where('em_uso', true)->count();
        $disponiveis = $totalSalas - $ocupadas;

        return view('tecnico.pages.dashboard_salas', compact('salas', 'totalSalas', 'ocupadas', 'disponiveis', 'eventos'));
    }

    public function meeting_edit($id)
    {
        $reuniao = Reuniao::findOrFail($id);

        $meses = Meses::all();
        $salas = Sala::all();
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();
        $participantes = Participante::where('reuniao', $id)->get();

        return view('tecnico.pages.edit_meeting', compact(
            'reuniao',
            'meses',
            'salas',
            'colaboradores',
            'participantes'
        ));
    }

    // criar sala
    public function salas_store(Request $request)
    {
        $request->validate([
            'codigo'      => 'required|string|max:50|unique:salas,codigo',
            'descricao'   => 'required|string|max:255',
            'capacidade'  => 'required|integer|min:1',
            'localizacao' => 'required|string|max:255',
            'status'      => 'required|in:ativo,inativo', // exemplo: ativo/inativo
        ]);

        \App\Models\Sala::create([
            'codigo'      => $request->codigo,
            'descricao'   => $request->descricao,
            'capacidade'  => $request->capacidade,
            'localizacao' => $request->localizacao,
            'status' => 1, // 1 = ativo
        ]);

        return redirect()->back()->with('success', 'Sala criada com sucesso!');
    }


    // deletar a sala

    public function salas_destroy($id)
    {
        $sala = Sala::findOrFail($id);

        // Verifica se tem eventos/reuniões associados antes de apagar
        if ($sala->eventos()->count() > 0) {
            return back()->with('error', 'Não é possível excluir a sala porque existem eventos associados.');
        }

        $sala->delete();

        return redirect()->route('dashboard.salas')->with('success', 'Sala deletada com sucesso!');
    }

    // Visualizar sala
    public function detalhe($id)
    {
        $sala = Sala::findOrFail($id);

        // 🔹 Carrega todos os eventos da sala (sem ordenar por data ainda)
        $eventosSala = Evento::where('sala', $id)->get();

        // 🔹 Carrega todas as reuniões e colaboradores
        $reunioes = Reuniao::all();
        $colaboradores = User::all();

        // Hora atual
        $now = Carbon::now('Africa/Luanda');

        // 🔹 Vamos determinar as datas a partir das reuniões associadas
        $eventosSala = $eventosSala->sortBy(function ($evento) use ($reunioes) {
            $reuniao = $reunioes->where('id', $evento->reuniao)->first();
            return $reuniao ? Carbon::parse($reuniao->data_inicio) : null;
        });

        $reuniaoAtual = null;
        $proximaReuniao = null;

        foreach ($eventosSala as $evento) {
            $reuniao = $reunioes->where('id', $evento->reuniao)->first();

            if ($reuniao && $reuniao->data_inicio && $reuniao->data_fim) {
                $inicio = Carbon::parse($reuniao->data_inicio, 'Africa/Luanda');
                $fim = Carbon::parse($reuniao->data_fim, 'Africa/Luanda');

                if ($now->betweenIncluded($inicio, $fim)) {
                    $reuniaoAtual = $reuniao;
                }

                if ($inicio->greaterThan($now)) {
                    if (!$proximaReuniao || $inicio->lt(Carbon::parse($proximaReuniao->data_inicio))) {
                        $proximaReuniao = $reuniao;
                    }
                }
            }
        }

        return view('tecnico.pages.detalhe_sala', compact(
            'sala',
            'eventosSala',
            'reuniaoAtual',
            'proximaReuniao',
            'reunioes',
            'colaboradores',
            'now'
        ));
    }





    // deletar meeting
    public function meeting_delete($reuniao)
    {
        $reuniao = Reuniao::find($reuniao); // Use 'find' to get the instance directly

        if ($reuniao && $reuniao->status == 'new') {
            // Get related 'convidados' and delete them
            $convidados = Convidado::where('reuniao', $reuniao->id)->get(); // Adjust to match the correct model and field
            foreach ($convidados as $convidado) {
                $convidado->delete();
            }

            // Delete participants
            $participantes = Participante::where('reuniao', $reuniao->id)->get();
            foreach ($participantes as $participante) {
                $participante->delete();
            }

            // Delete evidencias
            $evidencias = Reuniao_evidencia::where('reuniao', $reuniao->id)->get();
            foreach ($evidencias as $evidencia) {
                $evidencia->delete();
            }

            // Delete evento
            $eventos = Evento::where('reuniao', $reuniao->id)->get();
            foreach ($eventos as $evento) {
                $evento->delete();
            }

            // Finally, delete the 'reuniao'
            $reuniao->delete();
        }

        return redirect()->back()->with('success', 'Reunião deletada com sucesso.');
    }





    public function meeting_lista($reuniaoId)
    {
        // Get the specific meeting
        $reuniao = Reuniao::where('id', $reuniaoId)->first();
        $convidados = Convidado::where('reuniao', $reuniaoId)->get();

        // Get participants' user IDs who are part of the meeting
        $part = Participante::where('reuniao', $reuniaoId)->pluck('participante');

        // Get the participant details for the specific meeting
        $participantes = Participante::where('reuniao', $reuniaoId)->get();

        // Get user details of participants in the meeting
        $colaboradores = User::whereIn('id', $part)->orderBy('name')->get();

        // Get the current months
        $actuals = Meses::where('status', 'current')->get();

        // Check user role and status
        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()->view('tecnico.pages.lista', [
                'colaboradores' => $colaboradores,
                'reuniao' => $reuniao,
                'actuals' => $actuals,
                'participantes' => $participantes,
                'convidados' => $convidados,
            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            return response()->view('coordenador.pages.lista', [
                'colaboradores' => $colaboradores,
                'reuniao' => $reuniao,
                'actuals' => $actuals,
                'participantes' => $participantes,
                'convidados' => $convidados,
            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }



    public function meeting_lista_update(Request $request)
    {
        // Get the user by the provided colaborador id
        $user = User::find($request->colaborador);
        if (!$user) {
            return redirect()->back()->with('error', 'Colaborador não encontrado!');
        }

        $participante = Participante::findOrFail($request->lista);
        if (!$participante) {
            return redirect()->back()->with('error', 'Participante não encontrado!');
        }

        $updateOccurred = false; // Flag to check if an update has occurred



        // If the meeting is not remote, validate user password
        if (Hash::check($request->password, $user->password)) {
            $participante->status = 'presente';
            $participante->save();
            $updateOccurred = true; // Mark update as occurred


        } else {
            return redirect()->back()->with('error', 'Senha incorreta!');
        }

        // Update meeting status to 'open' if an update has occurred
        if ($updateOccurred) {
            $reuniao = Reuniao::find($participante->reuniao);
            if ($reuniao) {
                $dado_reuniao = ['status' => 'open'];
                $reuniao->update($dado_reuniao);
            }
            return redirect()->back()->with('success', 'Presença atualizada com sucesso!');
        }

        return redirect()->back()->with('error', 'Erro ao atualizar presença!');
    }


    public function meeting_update(Request $request)
    {
        try {
            $reuniao = Reuniao::findOrFail($request->reuniao);

            // Atualizar os valores
            $reuniao->titulo = $request->titulo;
            $reuniao->objectivo = $request->objectivo;
            $reuniao->data_inicio = $request->inicio;
            $reuniao->data_fim = $request->fim;
            $reuniao->anfitreao = $request->anfitreao;
            $reuniao->local = $request->local;

            // Checkboxes
            $reuniao->lista = $request->has('lista') ? 'yes' : null;
            $reuniao->convidado = $request->has('convidado') ? 'yes' : null;
            $reuniao->relatorio = $request->has('relatorio') ? 'yes' : null;
            $reuniao->acta = $request->has('acta') ? 'yes' : null;

            $reuniao->save();

            return redirect()
                ->route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))])
                ->with('success', 'Reunião Atualizada');
        } catch (\Exception $e) {
            return redirect()
                ->route('meeting', ['month' => date('m')])
                ->with('error', 'Erro ao atualizar a reunião');
        }
    }




    public function elaborar_lista($reuniao)
    {
        $reuniao = Reuniao::findOrFail($reuniao);
        $participantesIds = Participante::where('reuniao', $reuniao->id)->pluck('participante');
        $participantes = Participante::where('reuniao', $reuniao->id)->get();
        $colaboradores = User::whereIn('id', $participantesIds)->orderBy('name')->get();

        $departamentos = Departamento::all();
        $meus = Meu::whereIn('colaborador', $participantesIds)->get();
        $anfitreao = User::findOrFail($reuniao->anfitreao);
        $convidados = Convidado::where('reuniao', $reuniao->id)->orderBy('nome')->get();

        // Verificar e excluir registros existentes com o tipo 'lista' para a mesma reunião
        $evidenciaExistente = Reuniao_evidencia::where('reuniao', $reuniao->id)->first();

        if ($evidenciaExistente) {
            // Excluir o arquivo existente
            $filePath = public_path('assets/images/users/' . $evidenciaExistente->anexo);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Excluir o registro existente
            $evidenciaExistente->delete();
        }

        // Gerar o PDF
        $pdf = PDF::loadView('pdf.lista', [
            'reuniao' => $reuniao,
            'colaboradores' => $colaboradores,
            'participantes' => $participantes,
            'departamentos' => $departamentos,
            'meus' => $meus,
            'anfitreao' => $anfitreao,
            'convidados' => $convidados,
        ]);

        // Gerar um nome de arquivo único para o PDF, por exemplo, usando um timestamp
        $filename = 'lista_' . time() . '.pdf';

        // Salvar o PDF no diretório "assets/images/user"
        $pdf->save(public_path('assets/images/users/' . $filename));

        $dado = [
            'titulo' => 'Lista de Presençã',
            'tipo_anexo' => 'Lista',
            'reuniao' => $reuniao->id,
            'anexo' => $filename,
            'elaborado' => Auth::user()->id,
        ];

        Reuniao_evidencia::create($dado);

        return redirect()->route('meeting.anexos', ['reuniao' => $reuniao->id]);
    }

    // Funcão para adicionar mais pessoas na lista

    public function storeParticipantes(Request $request, $id)
    {
        $reuniao = Reuniao::findOrFail($id);

        foreach ($request->participantes_ids as $userId) {
            Participante::firstOrCreate([
                'reuniao' => $reuniao->id,
                'participante' => $userId,
                'local' => $reuniao->local,
            ]);
        }

        return back()->with('success', 'Participantes adicionados com sucesso!');
    }



    public function addParticipante($id)
    {
        $reuniao = Reuniao::with('participantes')->findOrFail($id);

        // IDs já selecionados
        $idsSelecionados = $reuniao->participantes->pluck('id')->toArray();

        // Lista completa de colaboradores
        $colaboradores = User::all();

        return view('tecnico.pages.add_Participante_Reuniao', compact('reuniao', 'colaboradores', 'idsSelecionados'));
    }

    // alterar participantes
    public function updateParticipantes(Request $request)
    {
        $reuniao = Reuniao::findOrFail($request->reuniao_id);

        // sincroniza os participantes (remove os que não estão marcados e adiciona os novos)
        $reuniao->participantes()->sync($request->colaboradores ?? []);

        return redirect()
            ->route('meeting', ['month' => date('m', strtotime($reuniao->data_inicio))])
            ->with('success', 'Participantes atualizados com sucesso!');
    }



    public function convidado_add(Request $request)
    {
        $dados = [
            'nome' => $request->nome,
            'area' => $request->area,
            'funcao' => $request->funcao,
            'reuniao' => $request->reuniao,
        ];

        $convidado = Convidado::where($dados)->first();
        if (is_null($convidado)) {
            $convidado = Convidado::create($dados);
        }

        return back();
    }

    public function meeting_anexos($reuniaoId)
    {

        // Get the specific meeting
        $reuniao = Reuniao::where('id', $reuniaoId)->first();


        // Get user details of participants in the meeting
        $colaboradores = User::get();

        // Get the current months
        $actuals = Meses::where('status', 'current')->get();
        $evidencias = Reuniao_evidencia::where('reuniao', $reuniao->id)->get();

        // Check user role and status
        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'inativo') {
            return response()->view('tecnico.pages.anexos', [
                'colaboradores' => $colaboradores,
                'reuniao' => $reuniao,
                'actuals' => $actuals,
                'evidencias' => $evidencias,


            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }

        if (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'inativo') {
            // Implement logic for 'coordenador' role here
            return response()->view('coordenador.pages.anexos', [
                'colaboradores' => $colaboradores,
                'reuniao' => $reuniao,
                'actuals' => $actuals,
                'evidencias' => $evidencias,


            ])
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0')
                ->header('Pragma', 'no-cache');
        }
    }



    public function meeting_anexo_add(Request $request)
    {

        // Validação de entrada
        $validatedData = $request->validate([
            'reuniao' => 'required|exists:reuniaos,id',
            'titulo' => 'required|string|max:255',
            'anexo' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Especificando tipos de arquivo e tamanho máximo
        ]);

        try {
            $reuniao = Reuniao::findOrFail($validatedData['reuniao']);

            // Renomeando o arquivo anexado
            $anexo = time() . '_' . $validatedData['anexo']->getClientOriginalName();

            // Movendo o arquivo para a pasta pública
            $validatedData['anexo']->move(public_path('assets/images/users'), $anexo);

            // Dados para criação da evidência
            $dados = [
                'titulo' => $validatedData['titulo'],
                'tipo_anexo' => $request->tipo,
                'reuniao' => $request->reuniao,
                'anexo' => $anexo,
                'elaborado' => Auth::user()->id,
            ];

            // Criando a evidência
            Reuniao_evidencia::create($dados);

            // Retornando resposta de sucesso
            return redirect()->back()->with('success', 'Anexo adicionado com sucesso!');
        } catch (Exception $e) {
            // Tratando exceções e retornando resposta de erro
            return redirect()->back()->with('error', 'Ocorreu um erro ao adicionar o anexo. Tente novamente.');
        }
        return back();
    }


    //////////////////////////// GUIAS NEW METHOD ///////////////////////////////

    public function guias()
    {
        $ano = Ano::where('status', 'open')->firstOrFail();
        $user = Auth::user();
        $guias = Guia::where('colaborador', $user->id)->where('ano', $ano->id)->get();
        $agregados = Agregado::where('colaborador', $user->id)->get();
        $colaborador = User::where('estado', '!=', 'inativo')->where('id', $user->id)->first();
        $meses = Meses::all();

        if (Auth::user()->hasRole('tecnico') && Auth::user()->estado != 'null') {
            return view('tecnico.pages.guias', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
            ]);
        } elseif (Auth::user()->hasRole('coordenador') && Auth::user()->estado != 'null') {

            return view('coordenador.pages.guias', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
            ]);
        } elseif (Auth::user()->hasRole('chefe') && Auth::user()->estado != 'null') {
            return view('chefe.pages.guias', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
            ]);
        } elseif (Auth::user()->hasRole('director') && Auth::user()->estado != 'null') {

            return view('director.pages.guias', [
                'colaboradores' => [$user],
                'anos' => $ano,
                'meses' => $meses,
                'guias' => $guias,
                'agregados' => $agregados,
                'colaborador' => $colaborador,
            ]);
        }
    }

    ///// novas férias ////////

    public function ferias_todos(Request $request)
    {
        $user = Auth::user();
        $progress = 0;
        $capital = 'dch@multitel.co.ao';
        $apoio = 'suzana.antonio@multitel.co.ao';

        $meu = Meu::where('colaborador', $user->id)->first();
        $departamento = Departamento::find($meu->departamento);

        $trimestre = Trimestre::where('status', 'open')->first();
        if (!$trimestre) {
            return back()->withErrors(['error' => 'Nenhum trimestre aberto foi encontrado.']);
        }

        // ✅ VERIFICAÇÃO DE DUPLICADO MOVIDA PARA AQUI — ANTES DE QUALQUER DESCONTO
        $existingRequest = Ferias::where('colaborador', $user->id)
            ->where('ano', $trimestre->ano)
            ->where('inicio', $request->inicio)
            ->where('fim', $request->previsao_regresso)
            ->where('status', 'tecnico')
            ->where('motivo', $request->motivo)
            ->first();

        if ($existingRequest) {
            return back()->withErrors(['error' => 'Já existe uma solicitação idêntica pendente.']);
        }

        $anoCorrente = date('Y');
        $ano = Ano::where('status', 'open')->first();
        $anoAnterior = $ano->ano - 1;
        $lastAno = Ano::where('ano', $anoAnterior)->first();

        $sobras = $lastAno ? Remanescente::where('ano', $lastAno->id)
            ->where('colaborador', $user->id)
            ->first() : null;

        $agenda = Remanescente::where('ano', $ano->id)
            ->where('colaborador', $user->id)
            ->first();

        $sobras = $sobras ?: (object) ['dias' => 0, 'horas' => 0];
        $agenda = $agenda ?: (object) ['dias' => 0, 'horas' => 0];

        $diasSolicitados = $request->total_dias;
        $diasTotaisDisponiveis = $sobras->dias + $agenda->dias;

        if ($diasTotaisDisponiveis < $diasSolicitados) {
            return back()->withErrors(['error' => 'Você não tem dias suficientes restantes.']);
        }

        if ($sobras->dias >= $diasSolicitados) {
            $sobras->dias -= $diasSolicitados;
        } else {
            $diasSolicitados -= $sobras->dias;
            $sobras->dias = 0;
            $agenda->dias -= $diasSolicitados;
        }

        if (isset($sobras->id)) {
            Remanescente::where('id', $sobras->id)->update(['dias' => $sobras->dias]);
        }
        if (isset($agenda->id)) {
            Remanescente::where('id', $agenda->id)->update(['dias' => $agenda->dias]);
        }

        $responsavel_email = '';
        switch ($meu->funcao) {
            case 'tecnico':
                $progress = 20;
                $responsavel = User::find($departamento->coordenador);
                break;
            case 'coordenador':
                $progress = 40;
                if ($departamento->chefe == 63 || $departamento->chefe == 94) {
                    $progress = 60;
                    $direccao = Direccao::find($meu->direccao);
                    $responsavel = $direccao ? User::find($direccao->director) : null;
                } else {
                    $responsavel = User::find($departamento->chefe);
                }
                break;
            case 'chefe':
                $progress = 60;
                $direccao = Direccao::find($meu->direccao);
                $responsavel = $direccao ? User::find($direccao->director) : null;
                break;
            default:
                $progress = 80;
                $responsavel_email = 'suzana.antonio@multitel.co.ao';
                break;
        }

        if (isset($responsavel)) {
            $responsavel_email = $responsavel->email;
        }

        $feria = Ferias::create([
            'colaborador' => $user->id,
            'ano' => date('Y'),
            'inicio' => $request->inicio,
            'fim' => $request->previsao_regresso,
            'progress' => $progress,
            'status' => $meu->funcao,
            'motivo' => $request->motivo,
        ]);

        Automacao::create([
            'processo' => $feria->id,
            'tipo' => 'ferias',
            'ultima_accao' => $feria->created_at,
        ]);

        $message = $user->name . ' solicita ' . $request->total_dias . ' dias de férias.';
        $dados = [$message];

        try {
            Mail::to($responsavel_email)->send(new CorporateEmail($dados));
            Mail::to($capital)->send(new CorporateEmail($dados));
            Mail::to($apoio)->send(new CorporateEmail($dados));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Solicitação salva, mas ocorreu um erro ao enviar o e-mail: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Solicitação de férias enviada com sucesso.');
    }


    public function vacations()
    {

        // Obter o ano corrente
        $anoCorrente = date('Y');
        $ano = Ano::where('status', 'open')->first();
        $lastAno = $ano->ano - 1;
        $last_ano = Ano::where('ano', $lastAno)->first();


        if (!$ano) {
            return back()->withErrors(['error' => 'Nenhum ano aberto foi encontrado.']);
        }

        // Obter o colaborador autenticado
        $colaborador = Auth::user();

        // Obter férias do colaborador no ano corrente
        $ferias = Ferias::where('colaborador', $colaborador->id)
            ->whereYear('inicio', $anoCorrente)
            ->get();

        // Obter registros de remanescente (agendas)
        $agendas = Remanescente::where('ano', $ano->id)
            ->where('colaborador', $colaborador->id)
            ->first();

        // Obter sobras do ano anterior
        $sobras = $last_ano ? Remanescente::where('ano', $last_ano->id)
            ->where('colaborador', $colaborador->id)
            ->first() : null;

        if (!$sobras) {
            $sobras = (object) [
                'dias' => 0,
                'horas' => 0,
            ];
        }


        // Obter o departamento do colaborador
        $meu_departamento = Meu::where('colaborador', $colaborador->id)->pluck('departamento')->first();

        /* if (!$meu_departamento) {
        return back()->withErrors(['error' => 'O colaborador não está associado a nenhum departamento.']);
    }*/

        // Obter todos os colegas do mesmo departamento, exceto o colaborador atual
        $todos = Meu::where('departamento', $meu_departamento)->pluck('colaborador');
        $colegas = User::whereIn('id', $todos)->where('id', '!=', $colaborador->id)->get();

        // Obter férias de colegas atualmente de férias
        $dataAtual = date('Y-m-d');
        $feriasColegas = Ferias::whereIn('colaborador', $colegas->pluck('id'))
            ->whereDate('inicio', '<=', $dataAtual)
            ->whereDate('fim', '>=', $dataAtual)
            ->get();

        // Calcular os dias restantes para o colaborador
        $diasRestantes = $ferias->sum(function ($feria) {
            return (new \Carbon\Carbon($feria->fim))->diffInDays(new \Carbon\Carbon($feria->inicio));
        });

        // Redirecionar para a página correta com base no papel do colaborador
        $viewData = [
            'colaborador' => $colaborador,
            'ferias' => $ferias,
            'agendas' => $agendas,
            'colegas' => $colegas,
            'feriasColegas' => $feriasColegas,
            'diasRestantes' => $diasRestantes,
            'sobras' => $sobras,
        ];

        if ($colaborador->hasRole('tecnico')) {
            return view('tecnico.pages.ferias', $viewData);
        } elseif ($colaborador->hasRole('coordenador')) {
            return view('coordenador.pages.ferias', $viewData);
        } elseif ($colaborador->hasRole('chefe')) {
            return view('chefe.pages.ferias', $viewData);
        } elseif ($colaborador->hasRole('director')) {

            return view('director.pages.ferias', $viewData);
        } else {
            return back()->withErrors(['error' => 'O papel do usuário não é reconhecido.']);
        }
    }

    public function edit_ferias(Request $request)
    {
        // Buscar o registro da solicitação de férias
        $ferias = Ferias::where('id', $request->feria_id)->first();

        if (!$ferias) {
            return back()->with('error', 'Solicitação de férias não encontrada.');
        }

        // Recuperar o registro de dias restantes do colaborador
        $agenda = Remanescente::where('colaborador', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$agenda) {
            return back()->with('error', 'Registro de dias restantes não encontrado.');
        }

        // Calcular a diferença de dias úteis das datas atuais (excluindo sábados e domingos)
        $inicioAtual = Carbon::parse($ferias->inicio);
        $fimAtual = Carbon::parse($ferias->fim);
        $totalDiasAtual = 0;

        for ($date = $inicioAtual; $date->lte($fimAtual); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDiasAtual++;
            }
        }

        // Calcular a diferença de dias úteis das novas datas (excluindo sábados e domingos)
        $novoInicio = Carbon::parse($request->edit_inicio);
        $novoFim = Carbon::parse($request->edit_previsao_regresso);
        $totalDiasNovo = 0;

        for ($date = $novoInicio; $date->lte($novoFim); $date->addDay()) {
            if (!$date->isWeekend()) {
                $totalDiasNovo++;
            }
        }

        // Verificar se o colaborador tem saldo suficiente para o ajuste
        $saldoAtualizado = $agenda->dias + $totalDiasAtual - $totalDiasNovo;
        if ($saldoAtualizado < 0) {
            return back()->withErrors(['error' => 'Você não tem saldo suficiente para este ajuste.']);
        }

        // Atualizar os dados da solicitação de férias
        $ferias->update([
            'inicio' => $request->edit_inicio,
            'fim' => $request->edit_previsao_regresso,

        ]);

        // Atualizar o saldo de dias restantes do colaborador
        $agenda->update([
            'dias' => $saldoAtualizado,
        ]);

        return back()->with('success', 'Solicitação de férias editada com sucesso.');
    }


    ///------------- Delete Férias ---------------///

    public function delete_ferias($feria)
    {
        $ferias = Ferias::where('id', $feria)->first();

        if (!$ferias) {
            return back()->with('error', 'Solicitação de férias não encontrada.');
        }

        $inicio = Carbon::parse($ferias->inicio);
        $fim = Carbon::parse($ferias->fim);
        $total_dias = 0;

        for ($date = $inicio; $date->lte($fim); $date->addDay()) {
            if (!$date->isWeekend()) {
                $total_dias++;
            }
        }

        // ✅ Alinhar com a fórmula usada na criação e na view (diasUteis - 1),
        // já que o dia "fim" é o dia de regresso, não um dia de férias gozado.
        $total_dias = max(0, $total_dias - 1);

        $user = Auth::user();
        $anoCorrente = date('Y');
        $anoAtual = Ano::where('ano', $anoCorrente)->first();
        $anoAnterior = Ano::where('ano', $anoCorrente - 1)->first();

        $sobras = $anoAnterior ? Remanescente::where('colaborador', $user->id)
            ->where('ano', $anoAnterior->id)
            ->first() : null;

        $agenda = $anoAtual ? Remanescente::where('colaborador', $user->id)
            ->where('ano', $anoAtual->id)
            ->first() : null;

        if (!$sobras && !$agenda) {
            return back()->with('error', 'Registros de remanescentes não encontrados.');
        }

        $diasRestaurar = $total_dias;

        if ($agenda && $agenda->dias < 22) {
            $diasDisponiveisParaAdicionar = min($diasRestaurar, 22 - $agenda->dias);
            $agenda->update(['dias' => $agenda->dias + $diasDisponiveisParaAdicionar]);
            $diasRestaurar -= $diasDisponiveisParaAdicionar;
        }

        if ($diasRestaurar > 0 && $sobras && $sobras->dias < 22) {
            $diasDisponiveisParaAdicionar = min($diasRestaurar, 22 - $sobras->dias);
            $sobras->update(['dias' => $sobras->dias + $diasDisponiveisParaAdicionar]);
            $diasRestaurar -= $diasDisponiveisParaAdicionar;
        }

        $ferias->delete();

        return back()->with('success', 'Solicitação de férias eliminada e dias remanescentes atualizados com sucesso.');
    }



  public function aprovar_feiras(Request $request)
{
    $capital_humano = 'dch@multitel.co.ao';
    $apoio_geral    = 'suzana.antonio@multitel.co.ao';
    $aprovador      = Auth::user();

    // Responsável (quem está a dar o parecer)
    $responsavel = Meu::where('colaborador', $aprovador->id)->first();
    if (!$responsavel) {
        return back()->with('error', 'O seu utilizador não está associado a nenhum departamento/direcção.');
    }
    $funcao = $responsavel->funcao;

    // Solicitação e colaborador (validar ANTES de usar)
    $solicitacao = Ferias::find($request->solicitacao);
    if (!$solicitacao) {
        return back()->with('error', 'Solicitação de férias não encontrada.');
    }

    $tecnico = User::find($solicitacao->colaborador);
    if (!$tecnico) {
        return back()->with('error', 'Colaborador da solicitação não encontrado.');
    }

    // Envio de email sem rebentar o fluxo
    $enviar = function ($email, $mensagem) {
        if (empty($email)) {
            return false;
        }
        try {
            Mail::to($email)->send(new CorporateEmail([$mensagem]));
            return true;
        } catch (\Exception $e) {
            \Log::error('Férias: falha ao enviar email para ' . $email . ': ' . $e->getMessage());
            return false;
        }
    };

    // Director de uma direcção (null-safe)
    $obterDirector = function ($direccaoId) {
        $direccao = Direccao::find($direccaoId);
        return $direccao ? User::find($direccao->director) : null;
    };

    /* ==================== REJEIÇÃO ==================== */
    if ($request->parecer != 'sim') {
        $total_dias = 0;
        for ($date = Carbon::parse($solicitacao->inicio); $date->lte(Carbon::parse($solicitacao->fim)); $date->addDay()) {
            if (!$date->isWeekend()) {
                $total_dias++;
            }
        }

        // Devolver ao saldo do ano aberto (fallback: registo mais recente)
        $anoAberto = Ano::where('status', 'open')->first();
        $agenda = $anoAberto
            ? Remanescente::where('colaborador', $tecnico->id)->where('ano', $anoAberto->id)->first()
            : null;
        $agenda = $agenda ?: Remanescente::where('colaborador', $tecnico->id)->orderBy('created_at', 'desc')->first();

        if (!$agenda) {
            return back()->with('error', 'Registo de dias remanescentes do colaborador não encontrado.');
        }

        $agenda->update(['dias' => min(22, $agenda->dias + $total_dias)]);

        Automacao::where('processo', $solicitacao->id)->where('tipo', 'ferias')->delete();

        $solicitacao->update([
            'progress' => 0,
            'status'   => $funcao,
        ]);

        $enviar(
            $tecnico->email,
            'A sua solicitação de férias foi rejeitada pelo seu ' . $funcao . '. Motivo: ' . ($request->motivo ?: 'Não indicado')
        );

        return back()->with('success', 'Solicitação rejeitada e dias devolvidos ao saldo do colaborador.');
    }

    /* ==================== APROVAÇÃO ==================== */
    $progress = null;
    $avisos   = [];
    $msg_responsavel = '';

    if ($funcao == 'coordenador') {
        $departamento = Departamento::find($responsavel->departamento);
        if (!$departamento) {
            return back()->with('error', 'Departamento do coordenador não encontrado.');
        }

        $msg_responsavel = 'O Coordenador ' . $aprovador->name . ' solicita aprovação de férias de ' . $tecnico->name;

        // Mesmo critério usado em ferias_todos()
        if (in_array($departamento->chefe, [63, 94])) {
            $progress = 60;
            $director = $obterDirector($responsavel->direccao);

            if (!$director) {
                $avisos[] = 'a sua direcção não tem director definido';
                \Log::warning('Férias: direcção sem director válido', [
                    'direccao_id' => $responsavel->direccao,
                    'solicitacao' => $solicitacao->id,
                ]);
            } elseif ($director->email != 'kussi.bernardo@multitel.co.ao' || $tecnico->funcao == 'director') {
                $enviar($director->email, $msg_responsavel);
            }
        } else {
            $progress = 40;
            $chefe = User::find($departamento->chefe);

            if (!$chefe) {
                $avisos[] = 'o departamento não tem chefe definido';
                \Log::warning('Férias: departamento sem chefe válido', [
                    'departamento_id' => $departamento->id,
                    'solicitacao'     => $solicitacao->id,
                ]);
            } else {
                $enviar($chefe->email, $msg_responsavel);
            }
        }
    } elseif ($funcao == 'chefe') {
        $progress = 60;
        $director = $obterDirector($responsavel->direccao); // antes: where('direccao', ...) — coluna errada

        if (!$director) {
            $avisos[] = 'a sua direcção não tem director definido';
            \Log::warning('Férias: direcção sem director válido', [
                'direccao_id' => $responsavel->direccao,
                'solicitacao' => $solicitacao->id,
            ]);
        } else {
            $enviar(
                $director->email,
                'O Chefe de Departamento ' . $aprovador->name . ' solicita aprovação de férias de ' . $tecnico->name
            );
        }
    } elseif ($funcao == 'director') {
        $progress = 80;
        $msg = $aprovador->name . ' aprovou a solicitação de férias de ' . $tecnico->name; // antes: $responsavel->name (Meu não tem name)

        $enviar($tecnico->email, 'O seu Director aprovou a sua solicitação de férias. Aproveite as suas férias!');
        $enviar($capital_humano, $msg);
        $enviar($apoio_geral, $msg);
    } else {
        return back()->with('error', 'A sua função (' . $funcao . ') não permite dar parecer sobre férias.');
    }

    $solicitacao->update([
        'progress' => $progress,
        'status'   => $funcao,
    ]);

    Automacao::where('processo', $solicitacao->id)
        ->where('tipo', 'ferias')
        ->update(['ultima_accao' => Carbon::now()]);

    if (!empty($avisos)) {
        return back()->with('warning', 'Parecer registado, mas ' . implode(' e ', $avisos) . '. A notificação não foi enviada — contacte o administrador do SIGI.');
    }

    return back()->with('success', 'Parecer registado com sucesso.');
}

    public function faltas_todos($anoId)
    {
        $ano = Ano::findOrFail($anoId);
        $user = Auth::user();

        // Buscar faltas do colaborador para o ano selecionado
        $faltas = Falta::where('colaborador', $user->id)
            ->where('ano', $ano->id)
            ->get();

        $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();
        $meses = Meses::all();

        $viewData = [
            'colaboradores' => [$user],
            'anos' => Ano::all(),
            'meses' => $meses,
            'faltas' => $faltas,
            'anexos' => $anexos,
            'anoActual' => $ano,
        ];

        // Automação de aprovação de faltas após 24 horas sem ação
        $faltasPendentes = Falta::where('status', 'pendente')
            ->where('created_at', '<', now()->subHours(24))
            ->get();

        foreach ($faltasPendentes as $falta) {
            $falta->update(['status' => 'aprovado']);

            Automacao::create([
                'processo' => $falta->id,
                'tipo' => 'falta',
                'ultima_accao' => now(),
            ]);

            // Enviar notificação de aprovação automática
            try {
                Mail::to($user->email)->send(new CorporateEmail(['Sua falta foi aprovada automaticamente.']));
            } catch (\Exception $e) {
                Log::error('Erro ao enviar e-mail de aprovação automática: ' . $e->getMessage());
            }
        }

        // Determinar a visualização com base na função do usuário
        $roleViewMap = [
            'tecnico' => 'tecnico.pages.faltas',
            'coordenador' => 'coordenador.pages.faltas',
            'chefe' => 'chefe.pages.faltas',
            'director' => 'director.pages.faltas',
        ];

        foreach ($roleViewMap as $role => $view) {
            if ($user->hasRole($role)) {
                return view($view, $viewData);
            }
        }

        return back()->withErrors(['error' => 'O papel do usuário não é reconhecido.']);
    }


    ////////////////////////// minimos ///////////////// 
    public function estrategias()
    {
        // Buscar os dados
        $estrategias = Estrategia::get();

        // Obter o utilizador autenticado
        $user = auth()->user();

        // Preparar os dados a enviar para as views
        $viewData = [
            'estrategias' => $estrategias,
        ];

        // Mapa de funções e suas views
        $roleViewMap = [
            'tecnico' => 'tecnico.pages.estrategias',
            'coordenador' => 'coordenador.pages.estrategias',
            'chefe' => 'chefe.pages.estrategias',
            'director' => 'director.pages.estrategias',
        ];

        // Percorrer o mapa para encontrar a view correcta
        foreach ($roleViewMap as $role => $view) {
            if ($user->hasRole($role)) {
                return view($view, $viewData);
            }
        }

        // Caso o utilizador não tenha nenhum dos papéis, redirecciona ou mostra erro
        abort(403, 'Acesso não autorizado.');
    }


    public function estrategia_add(Request $request)
    {
        // Validar os dados recebidos
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
        ]);

        // Criar a nova estratégia
        Estrategia::create($validatedData);

        return back()->with('success', 'Estratégia adicionada com sucesso!');
    }


    public function salas()
    {
        // Obter o ano corrente
        $user = Auth::user();
        $salas = Sala::get();
        $reuniaos = Reuniao::get();
        $recursos = RecursoSala::get();
        $eventos = Evento::where('status', 'open')->get();
        $colaboradores = User::get();

        // Redirecionar para a página correta com base no papel do colaborador
        $viewData = [
            'salas' => $salas,
            'recursos' => $recursos,
            'reunioes' => $reuniaos,
            'eventos' => $eventos,
            'colaboradores' => $colaboradores,

        ];

        if ($user->hasRole('tecnico')) {
            return view('tecnico.pages.ferias', $viewData);
        } elseif ($user->hasRole('coordenador')) {
            return view('coordenador.pages.salas', $viewData);
        } elseif ($user->hasRole('chefe')) {
            return view('chefe.pages.ferias', $viewData);
        } elseif ($user->hasRole('director')) {

            return view('director.pages.ferias', $viewData);
        } else {
            return back()->withErrors(['error' => 'O papel do usuário não é reconhecido.']);
        }
    }

    public function salaDisponivel(Request $request)
    {
        // Validar os dados recebidos
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
        ]);

        // Criar a nova sala disponível
        SalaDisponivel::create($validatedData);

        return back()->with('success', 'Sala disponível adicionada com sucesso!');
    }

    public function index_reuniao(Request $request)
    {


        // Get the specific meeting
        $reuniao = Reuniao::where('code', $request->code)->first();
        $convidados = Convidado::where('reuniao', $reuniao->id)->get();

        // Get participants' user IDs who are part of the meeting
        $part = Participante::where('reuniao', $reuniao->id)->pluck('participante');

        // Get the participant details for the specific meeting
        $participantes = Participante::where('reuniao', $reuniao->id)->get();

        // Get user details of participants in the meeting
        $colaboradores = User::whereIn('id', $part)->orderBy('name')->get();

        // Get the current months
        $actuals = Meses::where('status', 'current')->get();

        $viewData = [
            'colaboradores' => $colaboradores,
            'reuniao' => $reuniao,
            'actuals' => $actuals,
            'participantes' => $participantes,
            'convidados' => $convidados,
        ];

        if ($reuniao) {
            return response()->view('tecnico.pages.listaa', $viewData);
        } else {
            return back()->withErrors(['error' => 'reuniao não encontrada.']);
        }
    }
}
