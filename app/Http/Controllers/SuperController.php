<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GereOrganizacao;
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
use App\Models\Revisao;
use App\Models\Solicitacao;
use App\Models\Ferias;
use App\Models\Agenda;
use App\Models\Meses;
use App\Models\Recibo;
use App\Models\Falta;
use App\Models\Anexo;
use App\Models\Guia;
use App\Models\Agregado;
use App\Models\Credencial;
use App\Models\Interino;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\CorporateEmail;
use App\Mail\TestEmail;
use App\Mail\FaltaEmail;
use App\Mail\GuiaEmail;
use App\Mail\RespondeEmail;
use App\Mail\ClinicaEmail;
use App\Models\Remanescente;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Laratrust\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;



/**
 * Handle an incoming registration request.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\RedirectResponse
 *
 * @throws \Illuminate\Validation\ValidationException
 */

class SuperController extends Controller
{
    use GereOrganizacao;
    //
    /* metodo para adicionar nova estrategia ao trimestre */

    public function add_estrategia(Request $request)
    {
        $trimestres = Trimestre::get();
        $trimestre_actual = 0;
        $configuracao = 0;
        foreach ($trimestres as $trimestre) {
            if ($trimestre->status == 'open') {
                $trimestre_actual = $trimestre->id;
                $configuracao = $trimestre->configuracao;
            }
        }
        $estrategias = Estrategia::get();
        $aspectos = Aspecto::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();

        $request->validate([
            'estrategia' => ['required', 'max:255', 'unique:' . Estrategia::class],
        ]);


        $estrategia = Estrategia::create([
            'ano' => '2023',
            'trimestre' => $request->trimestre,
            'estrategia' => $request->estrategia,
            'supervisor' => $request->supervisor,
            'status' => 'em progresso',

        ]);
        /* count para controlar quantas estrategias tem o trimestre , caso sejam mais de 5 actualize o estado para 25%;*/
        $todas_estrategias = $estrategias->where('trimestre', '=', $trimestre_actual)->count();

        if ($todas_estrategias == 4) {
            Trimestre::where('id', '=', $trimestre_actual)->update([
                'configuracao' => $configuracao + 25
            ]);
        }

        return redirect()->to('/dashboard');
    }

    /* metodo para editar  estrategia*/
    public function update_estrategia(Request $request)
    {
        $trimestres = Trimestre::get();
        $estrategias = Estrategia::get();
        $aspectos = Aspecto::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $trimestre_actual = 0;
        $configuracao = 0;
        foreach ($trimestres as $trimestre) {
            if ($trimestre->status == 'open') {
                $trimestre_actual = $trimestre->id;
                $configuracao = $trimestre->configuracao;
            }
        }
        if ($request->action == 'edit') {


            $request->validate([
                'estrategia' => ['required', 'max:255', 'unique:' . Estrategia::class],
            ]);

            $estrategia = Estrategia::where('id', '=', $request->id)->update(['estrategia' => $request->estrategia]);
        } else {

            $estrategia = Estrategia::where('id', '=', $request->id)->delete();
            $todas_estrategias = $estrategias->where('trimestre', '=', $trimestre_actual)->count();
            if ($todas_estrategias == 3) {
                Trimestre::where('id', '=', $trimestre_actual)->update([
                    'configuracao' => $configuracao - 25
                ]);
            }
        }
        return redirect()->to('/dashboard');
    }

    /* metodo para adiconar aspect comportamental */
    public function add_aspecto(Request $request)
    {

        $trimestres = Trimestre::get();
        $estrategias = Estrategia::get();
        $aspectos = Aspecto::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $trimestre_actual = 0;
        $configuracao = 0;
        foreach ($trimestres as $trimestre) {
            if ($trimestre->status == 'open') {
                $trimestre_actual = $trimestre->id;
                $configuracao = $trimestre->configuracao;
            }
        }

        $request->validate([
            'aspecto' => ['required', 'max:50', 'unique:' . Aspecto::class],
            'descricao' => ['required', 'max:255', 'unique:' . Aspecto::class],
        ]);

        $aspecto = Aspecto::create([
            'aspecto' => $request->aspecto,
            'descricao' => $request->descricao,
            'supervisor' => $request->supervisor,

        ]);

        if ($aspectos->count() == 4) {
            Trimestre::where('id', '=', $trimestre_actual)->update([
                'configuracao' => $configuracao + 25
            ]);
        }

        return redirect()->to('/dashboard');
    }


    public function delete_aspecto(Request $request)
    {
        $trimestres = Trimestre::get();
        $estrategias = Estrategia::get();
        $aspectos = Aspecto::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $trimestre_actual = 0;
        $configuracao = 0;
        foreach ($trimestres as $trimestre) {
            if ($trimestre->status == 'open') {
                $trimestre_actual = $trimestre->id;
                $configuracao = $trimestre->configuracao;
            }
        }

        $aspecto = Aspecto::where('id', '=', $request->aspecto)->delete();
        if ($aspectos->count() == 3) {
            Trimestre::where('id', '=', $trimestre_actual)->update([
                'configuracao' => $configuracao - 25
            ]);
        }


        return redirect()->to('/dashboard');
    }

    public function add_percentagem(Request $request)
    {

        if ($request->peso_objectivo == 0) {
            Trimestre::where('id', '=', $request->trimestre)->update([
                'configuracao' => $request->configuracao + 25
            ]);
        }


        $request->validate([
            'objectivo' => ['required', 'integer'],
            'inicio' => ['required', 'string'],
            'fim' => ['required', 'string'],
        ]);


        Trimestre::where('id', '=', $request->trimestre)->update([
            'objectivo' => $request->objectivo,
            'comportamento' => 100 - $request->objectivo,
            'inicio' => $request->inicio,
            'fim' => $request->fim,
        ]);



        return redirect()->to('/dashboard');
    }

    public function colaboradores()
    {
        $colaboradores = User::with('meu')->orderBy('name')->get();

        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $meus = Meu::get();

        $mapaDepartamentos = Departamento::pluck('departamento', 'id');
        $mapaDireccoes     = Direccao::pluck('direccao', 'id');

        return view('supervisor.pages.colaboradores', [
            'colaboradores' => $colaboradores,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'mapaDepartamentos' => $mapaDepartamentos,
            'mapaDireccoes' => $mapaDireccoes,
        ]);
    }
    public function add_colaborador(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:6'],
            'senha'        => ['required', 'same:password'],
            'genero'       => ['required'],
            'funcao'       => ['required', 'string', 'max:255'],
            'role_id'      => ['required', 'integer'],
            'departamento' => ['nullable', 'integer'],
            'avatar'       => ['nullable', 'image', 'max:5048'],
        ], [
            'email.unique' => 'Já existe um colaborador com este email.',
            'senha.same'   => 'As palavras-passe não coincidem.',
        ]);

        if ($request->senha == $request->password) {
            $avatar = '';
            $funcao = "";

            if ($request->role_id == 2) {
                $funcao = "director";
            } else {
                if ($request->role_id == 3) {
                    $funcao = "chefe";
                } else {
                    if ($request->role_id == 4) {
                        $funcao = "coordenador";
                    } else {
                        if ($request->role_id == 5) {
                            $funcao = "tecnico";
                        } else {
                            if ($request->role_id == 6) {
                                $funcao = "prestador";
                            } else {
                                $funcao = "estagiario";
                            }
                        }
                    }
                }
            }


            $avatar = 'default-avatar.png';

            if ($request->hasFile('avatar')) {
                $avatar = $request->email . '.' . $request->avatar->extension();
                $request->avatar->move(public_path('assets/images/users'), $avatar);
            }


            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'genero' => $request->genero,
                'funcao' => $request->funcao,
                'estado' => 'activo',
                'avatar' => $avatar,
            ]);

            $departamentoId = (int) $request->departamento;
            $direccaoId = $departamentoId > 0
                ? (Departamento::where('id', $departamentoId)->value('direccao') ?? 0)
                : 0;

            Meu::create([
                'colaborador' => $user->id,
                'departamento' => $departamentoId,
                'direccao' => $direccaoId,
                'funcao' => $funcao,
            ]);

            $user->attachRole($request->role_id);

            event(new Registered($user));
        }

        return redirect()->to('/dashboard/colaboradores');
    }

    public function update_colaborador(Request $request)
    {
        if ($request->option == 'delete') {
            $user = User::findOrFail($request->colaborador);

            if (Direccao::where('director', $user->id)->exists()) {
                return back()->withErrors(['colaborador' => 'Este colaborador é director. Substitua-o antes de o remover.']);
            }

            try {
                DB::transaction(function () use ($user) {
                    $this->libertarArea('coordenador', $user->id);   // áreas ficam sem coordenador/chefe
                    $this->libertarArea('chefe', $user->id);
                    Meu::where('colaborador', $user->id)->delete();
                    $user->delete();
                });
            } catch (QueryException $e) {
                return back()->withErrors(['colaborador' => 'Não é possível remover "' . $user->name . '": tem registos associados (objectivos, tarefas...). Use "Desativar".']);
            }

            return redirect()->to('/dashboard/colaboradores')->with('success', 'Colaborador removido.');
        }

        $request->validate([
            'colaborador' => ['required', 'exists:users,id'],
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255',
                        Rule::unique('users', 'email')->ignore($request->colaborador)],
            'genero' => ['required'],
            'funcao' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:5048'],
        ], ['email.unique' => 'Este email já está registado noutro colaborador.']);

        $dados = [
            'name'   => $request->name,
            'email'  => $request->email,
            'genero' => $request->genero,
            'funcao' => $request->funcao,
        ];

        if ($request->hasFile('avatar')) {
            $avatar = time() . '-' . $request->email . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('assets/images/users'), $avatar);
            $dados['avatar'] = $avatar;
        }

        User::where('id', '=', $request->colaborador)->update($dados);

        $novoDep  = (int) $request->departamento;
        $depAtual = (int) optional(Meu::where('colaborador', $request->colaborador)->first())->departamento;

        if ($novoDep !== $depAtual) {
            $this->transferirParaDepartamento($request->colaborador, $novoDep);
        }

        return redirect()->to('/dashboard/colaboradores');
    }

    public function departamentos()
    {

        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $meus = Meu::get();
        $idsDirectores = $direccaos->pluck('director');
        $candidatos = $colaboradores->whereNotIn('id', $idsDirectores)->sortBy('name')->values();

        return view('supervisor.pages.departamentos', [
            'colaboradores' => $colaboradores,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'candidatos' => $candidatos,   
        ]);
    }
    public function add_departamento(Request $request)
    {
        $director = 0;
        $direccaos = Direccao::where('id', '=', $request->direccao)->get();
        foreach ($direccaos as $direccao) {
            $director = $direccao->director;
        }
        if ($request->chefe == 0) {
            $request->chefe = $director;
        }
        if ($request->coordenador == 0) {
            $request->coordenador = $director;
        }

        $avatar = '';
        $request->validate([
            'departamento' => ['required', 'string', 'max:255', 'min:4'],
            'sigla' => ['required', 'string', 'max:10', 'min:3'],

        ]);



        $avatar = $request->sigla . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('assets/images/users'), $avatar);

        $departamento = Departamento::create([
            'departamento' => $request->departamento,
            'sigla' => $request->sigla,
            'direccao' => $request->direccao,
            'coordenador' => $request->coordenador,
            'chefe' => $request->chefe,
            'avatar' => $avatar,
        ]);




        event(new Registered($departamento));

        if ($request->coordenador != $director) {
            $this->libertarArea('coordenador', $request->coordenador, $departamento->id);

            Meu::where('colaborador', '=', $request->coordenador)->update([
                'departamento' => $departamento->id,
                'direccao' => $request->direccao,
            ]);
        }

        if ($request->chefe != $director) {
            Meu::where('colaborador', '=', $request->chefe)->update([
                'departamento' => $departamento->id,
                'direccao' => $request->direccao,
            ]);
        }

        return redirect()->to('/dashboard/departamentos');
    }

    private function despromoverSeSemArea($id)
    {
        $meu  = Meu::where('colaborador', $id)->first();
        $user = User::find($id);
        if (!$meu || !$user) {
            return;
        }

        $semArea =
            ($meu->funcao == 'coordenador' && !Departamento::where('coordenador', $id)->exists()) ||
            ($meu->funcao == 'chefe'       && !Departamento::where('chefe', $id)->exists()) ||
            ($meu->funcao == 'director'    && !Direccao::where('director', $id)->exists());

        if ($semArea) {
            $user->syncRoles([5]);                    // 5 = técnico
            $meu->update(['funcao' => 'tecnico']);
        }
    }

    public function direccoes()
    {
        $trimestres = Trimestre::where('status', '=', 'open')->get();
        foreach ($trimestres as $trimestre) {
            $trimestre_ = $trimestre->id;
        }
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $colabIds = $colaboradores->pluck('id');
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $objectivos = Objectivo::where('trimestre', '=', $trimestre_)->get();
        $meus = Meu::where('colaborador', '!=', Auth::user()->id)
            ->where('colaborador', '!=', Auth::user()->id)
            ->whereIn('colaborador', $colabIds)
            ->join('users', 'meus.colaborador', '=', 'users.id') // Join users table
            ->get();
        return view('supervisor.pages.direccaos', [
            'colaboradores' => $colaboradores,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'objectivos' => $objectivos
        ]);
    }

    public function add_direccao(Request $request)
    {
        $avatar = '';
        $colaborador = User::where('id', '=', $request->director);
        $request->validate([
            'direccao' => ['required', 'string', 'max:255', 'min:4'],
            'sigla' => ['required', 'string', 'max:10', 'min:3'],
            'enquadramento' => ['required', 'string', 'max:255', 'min:4'],

        ]);


        $avatar = $request->sigla . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('assets/images/users'), $avatar);

        $direccao = Direccao::create([
            'direccao' => $request->direccao,
            'sigla' => $request->sigla,
            'enquadramento' => $request->enquadramento,
            'director' => $request->director,
            'avatar' => $avatar,
        ]);

        event(new Registered($direccao));

        Meu::where('colaborador', '=', $request->director)->update([
            'direccao' => $direccao->id,
        ]);

        return redirect()->to('/dashboard/direccoes');
    }

    public function agregar_colaborador(Request $request)
    {
        $request->validate([
            'departamento'    => ['required', 'exists:departamentos,id'],
            'colaboradores'   => ['required', 'array', 'min:1'],
            'colaboradores.*' => ['exists:users,id'],
        ]);

        $departamento = Departamento::findOrFail($request->departamento);

        DB::transaction(function () use ($request, $departamento) {
            foreach ($request->colaboradores as $id) {
                if (Direccao::where('director', $id)->exists()) {
                    continue;   // directores não são agregados a departamentos
                }

                // era coordenador/chefe de OUTRA área?
                $tinhaArea = Departamento::where('id', '!=', $departamento->id)
                    ->where(function ($q) use ($id) {
                        $q->where('coordenador', $id)->orWhere('chefe', $id);
                    })->exists();

                // deixa de ser coordenador/chefe das outras áreas (ficam sem coordenador/chefe)
                $this->libertarArea('coordenador', $id, $departamento->id);
                $this->libertarArea('chefe', $id, $departamento->id);

                $dados = ['departamento' => $departamento->id, 'direccao' => $departamento->direccao];
                $meu = Meu::where('colaborador', $id)->first();
                if ($meu) {
                    $meu->update($dados);                                   // já tinha departamento: atualiza
                } else {
                    Meu::create($dados + ['colaborador' => $id, 'funcao' => 'tecnico']);   // não tinha: insere
                }

                // sem área, deixa de ter o papel de coordenador/chefe
                if ($tinhaArea) {
                    $this->despromoverSeSemArea($id);
                }
            }
        });

        return redirect()->to('/dashboard/departamentos')->with('success', 'Colaboradores agregados com sucesso.');
    }

    public function definir_coordenador(Request $request)
    {
        $request->validate([
            'departamento' => ['required', 'exists:departamentos,id'],
            'coordenador'  => ['nullable', 'exists:users,id'],
        ]);

        $departamento = Departamento::findOrFail($request->departamento);
        $antigoId = $departamento->coordenador;
        $novoId   = $request->filled('coordenador') ? (int) $request->coordenador : null;

        if ($novoId && Direccao::where('director', $novoId)->exists()) {
            return back()->withErrors(['coordenador' => 'Um director não pode ser coordenador de departamento.']);
        }

        DB::transaction(function () use ($departamento, $antigoId, $novoId) {
            if ($novoId) {
                // sai da área onde era coordenador/chefe (fica sem coordenador)
                $this->libertarArea('coordenador', $novoId, $departamento->id);
                $this->libertarArea('chefe', $novoId);

                $departamento->update(['coordenador' => $novoId]);
                User::find($novoId)->syncRoles([4]);                        // 4 = coordenador
                Meu::where('colaborador', $novoId)->update([
                    'funcao'       => 'coordenador',
                    'departamento' => $departamento->id,
                    'direccao'     => $departamento->direccao,
                ]);
            } else {
                $departamento->update(['coordenador' => null]);
            }

            // o coordenador anterior continua no departamento, mas como técnico
            if ($antigoId && $antigoId != $novoId) {
                $this->despromoverSeSemArea($antigoId);
            }
        });

        return redirect()->to('/dashboard/departamentos')->with('success', 'Coordenador atualizado.');
    }

    public function add_trimestre(Request $request)
    {
        $ano = date("Y");
        $status = "";

        // Busca o último trimestre criado (o mais recente por ID)
        $ultimo = Trimestre::orderBy('id', 'desc')->first();

        if (!$ultimo) {
            // Nunca existiu nenhum trimestre - começa do 1
            $trimestre = 1;
        } else {
            if ($ultimo->ano == $ano) {
                // Mesmo ano: avança o número, ciclando de 4 para 1
                $trimestre = $ultimo->trimestre + 1;
                if ($trimestre > 4) {
                    $trimestre = 1;
                }
            } else {
                // Ano novo: reinicia sempre em 1
                $trimestre = 1;
            }

            // Fecha apenas o trimestre anterior (não todos)
            $ultimo->update(['status' => 'close']);
        }

        $status = 'open';

        /* $request->validate([
        'missao' => ['required', 'string', 'max:255', 'min:4'],
        'visao' => ['required', 'string', 'max:255', 'min:3'],
        'valores' => ['required', 'string', 'max:255', 'min:4'],
        'orientacao' => ['required', 'string', 'max:255', 'min:4'],
       
    ]);*/

        $novoTrimestre = Trimestre::create([
            'ano' => $ano,
            'trimestre' => $trimestre,
            'status' => $status,
            'supervisor' => $request->supervisor,
            'comportamento' => 40,
            'objectivo' => 60,
            'inicio' => $request->inicio,
            'fim' => $request->fim,
            'missao' => $request->missao,
            'visao' => $request->visao,
            'valores' => $request->valores,
            'orientacao' => $request->orientacao,
            'configuracao' => 0,
            'introducao' => $request->introducao,
        ]);

        return redirect()->to('/dashboard');
    }

    public function update_pass(Request $request)
    {

        if ($request->password == $request->r_password) {
            User::where('id', '=', $request->colaborador)->update(['password' => Hash::make($request->password)]);
        }
        return redirect()->to('/dashboard/colaboradores');
    }
    //////////////////////
    public function tecnico($trimestre = null, Request $request)
    {
        $current = date('Y');
        $anos = Ano::get();

        // Se um ano foi selecionado na requisição, usamos ele
        if ($request->has('ano')) {
            $year = $request->ano;
        }
        // Se um trimestre foi selecionado, pegamos o ano correspondente ao trimestre
        elseif ($trimestre) {
            $year = Trimestre::where('id', $trimestre)->value('ano');
        }
        // Caso contrário, pegamos o ano aberto ou o ano atual
        else {
            $year = Ano::where('status', 'open')->value('ano') ?? $current;
        }




        // Buscar todos os trimestres do ano selecionado
        $trimestres = Trimestre::where('ano', $year)->get();

        // Se o trimestre não for passado, buscar o trimestre "open" ou pegar o último do ano
        if (!$trimestre) {
            $trimestre = Trimestre::where('ano', $year)->where('status', 'open')->value('id')
                ?? Trimestre::where('ano', $year)->latest('id')->value('id');
        }

        // Buscar colaboradores ativos, excluindo o usuário atual
        $colaboradores = User::where('estado', '!=', 'inativo')
            ->where('id', '!=', Auth::user()->id)
            ->orderBy('name')
            ->get();

        // Buscar dados filtrados pelo trimestre e pelos colaboradores ativos
        $objectivos = Objectivo::where('trimestre', $trimestre)->get();
        $tarefas = Tarefa::where('trimestre', $trimestre)
            ->whereIn('colaborador', $colaboradores->pluck('id'))
            ->get();
        $objectos = Objecto::whereIn('objectivo', $objectivos->pluck('id'))
            ->whereIn('colaborador', $colaboradores->pluck('id'))
            ->get();
        $provas = Prova::whereIn('colaborador', $colaboradores->pluck('id'))
            ->where('trimestre', $trimestre)
            ->get();
        $respostas = Resposta::whereIn('colaborador', $colaboradores->pluck('id'))
            ->where('trimestre', $trimestre)
            ->get();
        $resultados = Resultado::whereIn('colaborador', $colaboradores->pluck('id'))
            ->where('trimestre', $trimestre)
            ->get();
        $feedbacks = Feedback::whereIn('colaborador', $colaboradores->pluck('id'))
            ->where('trimestre', $trimestre)
            ->get();

        // Buscar dados fixos
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $actuals = Ano::where('ano', $year)->get();

        return view('supervisor.pages.tecnico', [
            'colaboradores' => $colaboradores,
            'tarefas' => $tarefas,
            'trimestres' => $trimestres,
            'objectivos' => $objectivos,
            'objectos' => $objectos,
            'provas' => $provas,
            'resultados' => $resultados,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'feedbacks' => $feedbacks,
            'currentYear' => $current,
            'actuals' => $actuals,
            'anos' => $anos,
            'year' => $year, // Passando o ano correto para a view
            'trim' => $trimestre, // Passando o trimestre correto para a view
        ]);
    }






    public function relatorio(Request $request)
    {
        $direction = 0;
        $mys = Meu::where('colaborador', '=', Auth::user()->id)->get();
        foreach ($mys as $my) {
            $direction = $my->direccao;
        }

        $direccaos = Direccao::where('id', '=', $direction)->get();
        $colaboradores = User::where('estado', '!=', 'inativo')->where('id', '=', $request->colaborador)->get();
        $trimestres = Trimestre::where('id', '=', $request->trimestre)->get();
        $meus = Meu::where('colaborador', '=', $request->colaborador)->get();
        $departamentos = Departamento::get();
        $resultados = Resultado::where('trimestre', '=', $request->trimestre)->where('colaborador', '=', $request->colaborador)->get();
        $results = Resultado::where('trimestre', '=', $request->trimestre)->OrderBy('media', 'DESC')->get();
        $nossos = Meu::where('direccao', '=', $direction)->where('colaborador', '!=', Auth::user()->id)->get();
        $objectos = Objecto::where('trimestre', '=', $request->trimestre)->where('colaborador', '=', $request->colaborador)->get();
        $objectivos = Objectivo::get();
        $tarefas = Tarefa::where('trimestre', '=', $request->trimestre)->where('colaborador', '=', $request->colaborador)->get();
        $aspectos = Aspecto::get();
        $respostas = Resposta::where('trimestre', '=', $request->trimestre)->where('colaborador', '=', $request->colaborador)->get();

        return view('coordenador.pages.relatorio', [
            'colaboradores' => $colaboradores,
            'trimestres' => $trimestres,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'departamentos' => $departamentos,
            'resultados' => $resultados,
            'results' => $results,
            'nossos' => $nossos,
            'objectos' => $objectos,
            'objectivos' => $objectivos,
            'tarefas' => $tarefas,
            'aspectos' => $aspectos,
            'respostas' => $respostas,

        ]);
    }

    public function rel() {}

    public function rever(Request $request)
    {

        /*   $direction=0;
        $mys=Meu::where('colaborador','=',$request->colaborador)->get();
        foreach($mys as $my)
        {
            $direction=$my->direccao;
        }

      
        */

        $colaboradores = User::where('estado', 'activo')->get();
        $colaborador = User::where('id', $request->colaborador)->first();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $meu = Meu::where('colaborador', $colaborador->id)->first();
        $colegues = Meu::where('colaborador', '!=', $colaborador->id)->where('departamento', $meu->departamento)->pluck('colaborador');
        $colegas = User::whereIn('id', $colegues)->orderBy('name')->where('estado', 'activo')->get();
        $trimestre = json_decode($request->trimestre);
        if (is_object($trimestre) && isset($trimestre->id)) {
            $trimestreId = $trimestre->id;
        } else {
            $trimestreId = $request->trimestre; // Assume que já é um número ou string
        }
        $trim = $request->trimestre;

        $resultados = Resultado::whereIn('colaborador', $colaboradores->pluck('id'))
            ->where('trimestre', $trimestreId)
            ->get();

        $objectos = Objecto::where('colaborador', $colaborador->id)
            ->where('trimestre', $trimestreId)
            ->get();
        $objectivos = Objectivo::whereIn('id', $objectos->pluck('objectivo'))->get();
        $respostas = Resposta::where('colaborador', $colaborador->id)
            ->where('trimestre', $trimestreId)
            ->get();
        $aspectos = Aspecto::get();





        return view(
            'supervisor.pages.rever',
            [
                'colaborador' => $colaborador,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
                'colegas' => $colegas,
                'trimestre' => $trimestre,
                'resultados' => $resultados,
                'trim' => $trim,
                'objectos' => $objectos,
                'objectivos' => $objectivos,
                'respostas' => $respostas,
                'aspectos' => $aspectos,



            ]
        );
    }
    public function ajuste(Request $request)
    {

        $peso_obje = 0;
        $peso_aspect = 0;
        $media = 0;
        $trimestres = Trimestre::where('id', '=', $request->trimestre)->get();
        foreach ($trimestres as $trimestre) {
            $peso_obje = $trimestre->objectivo;
            $peso_aspect = $trimestre->comportamento;
        }
        $media = $request->objectivo * $peso_obje / 100 + $request->comportamento * $peso_aspect / 100;
        Revisao::create([
            'colaborador' => $request->colaborador,
            'trimestre' => $request->trimestre,
            'comportamento' => $request->comportamento,
            'objectivo' => $request->objectivo,
            'media' => $media,
            'motivo' => $request->motivo,

        ]);

        Feedback::where('id', '=', $request->feed)->update([
            'status' => 100
        ]);

        return redirect()->to('/dashboard/geral_tecnicos');
    }
    public function ferias(Request $request)
    {

        $anos = Ano::where('status', 'open')->get();

        $direccaos = Direccao::get();
        $todos = Meu::get();
        $solicitacaos = Ferias::get();


        $colaboradoress = User::get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();




        return view('supervisor.pages.ferias_all', [

            'anos' => $anos,
            'todos' => $todos,
            'solicitacaos' => $solicitacaos,
            'colaboradoress' => $colaboradoress,
            'colaboradores' => $colaboradores,
            'direccaos' => $direccaos,
            'departamentos' => $departamentos,
        ]);
    }

    public function parecer(Request $request)
    {
        $solicitacao = Ferias::where('id', $request->solicitacao)->first();
        $colaborador = User::find($solicitacao->colaborador);
        $tecnico = $colaborador->name;
        $genero = $colaborador->genero;
        $tecnico_email = $colaborador->email;
        $ceo = 'kussi.bernardo@multitel.co.ao';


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
            $agendas->update([
                'dias' => $left,
            ]);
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



        return redirect()->to('/dashboard/ferias_rh')
            ->with('success', 'Solicitation updated successfully.');
    }
    public function recibo(Request $request)
    {
        $actuals = Ano::where('status', 'open')->get();
        $anos = Ano::get();

        $currents = Meses::where('status', 'current')->get();

        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $colaboradores = User::where('estado', 'activo')->orderBy('name')->get();
        $meses = Meses::get();

        if ($request->ano) {
            $actuals = Ano::where('id', $request->ano)->get();
        } else {
            foreach ($actuals as $actual) {
                $request->ano = $actual->id;
            }
        }
        if ($request->mes) {
            $currents = Meses::where('id', $request->mes)->get();
        } else {
            foreach ($currents as $current) {
                $request->mes = $current->id;
            }
        }
        $recibos = Recibo::where('ano', $request->ano)->where('mes', $request->mes)->get();
        return view('supervisor.pages.recibo', [
            'colaboradores' => $colaboradores,
            'anos' => $anos,
            'actuals' => $actuals,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meses' => $meses,
            'currents' => $currents,
            'recibos' => $recibos,
        ]);
    }
    public function recibo_send(Request $request)
    {

        $recibos = Recibo::where('ano', $request->ano)->where('colaborador', $request->colaborador)->where('mes', $request->mes)->get();
        $colaborador = User::find($request->colaborador);
        $month = Meses::find($request->mes);
        $year = Ano::find($request->ano);
        $tecnico = $colaborador->name;
        $tecnico_email = $colaborador->email;

        $mes = $month->mes;
        $ano = $year->ano;


        if ($recibos->count() == 0 || $request->action != null) {
            // Generate a unique name for the PDF file
            $pdfName = time() . '_' . $request->file('pdf')->getClientOriginalName();

            // Move the uploaded PDF to the desired storage location
            $request->file('pdf')->move(public_path('assets/images/users'), $pdfName);

            // ... Perform any other necessary actions with the uploaded file ...

            if ($request->action) {
                Recibo::where('id', '=', $request->recibo)->update([
                    'recibo' => $pdfName,
                ]);



                $message = 'Caro/a Colega ' . $tecnico . ' O Seu Recibo de Salário Referente ao Mês de ' . $mes . ' de ' . $ano . ' foi actualizado e  ja se encontra disponível no seu portal para sua consulta...obrigado!';
            } else {
                Recibo::create([
                    'colaborador' => $request->colaborador,
                    'recibo' => $pdfName,
                    'ano' => $request->ano,
                    'mes' => $request->mes,
                    'status' => 'enviado',
                ]);


                $message = 'Caro/a Colega ' . $tecnico . ' O Seu Recibo de Salário Referente ao Mês de ' . $mes . ' de ' . $ano . ' ja se encontra disponível no seu portal para sua consulta...obrigado!';
            }


            $pdfPath = public_path('assets/images/users/' . $pdfName);



            $data = ['message' => $message]; // Data to be passed to the email view

            // Attach the PDF to the email along with data
            Mail::to($tecnico_email)->send(new RespondeEmail($data, $pdfPath));
        }



        $actuals = Ano::where('id', $request->ano)->get();
        $anos = Ano::get();

        $currents = Meses::where('id', $request->mes)->get();

        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $colaboradores = User::where('estado', 'activo')->orderBy('name')->get();
        $meses = Meses::get();


        $recibos = Recibo::where('ano', $request->ano)->where('mes', $request->mes)->get();
        return view('supervisor.pages.recibo', [
            'colaboradores' => $colaboradores,
            'anos' => $anos,
            'actuals' => $actuals,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meses' => $meses,
            'currents' => $currents,
            'recibos' => $recibos,
        ]);
    }

    public function faltas(Request $request)
    {

        $departamentos = Departamento::get();
        $direccaos = Direccao::get();

        $anos = Ano::get();

        if ($request->ano == null) {
            foreach ($anos as $ano) {
                if ($ano->status == 'open') {
                    $year = $ano->id;
                }
            }
        } else {
            $year = $request->ano;
        }

        $actuals = Ano::where('id', '=', $year)->get();
        $todos = Meu::get('colaborador'); // Pluck the 'id' column
        $faltas = Falta::where('ano', $year)->get();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $colaboradoress = User::get();
        $anexos = Anexo::whereIn('falta', $faltas->pluck('id'))->get();
        $agendas = Remanescente::where('ano', $year)->get();
        return view('supervisor.pages.faltas', [

            'anos' => $anos,
            'actuals' => $actuals,
            'todos' => $todos,
            'faltas' => $faltas,
            'colaboradoress' => $colaboradoress,
            'colaboradores' => $colaboradores,
            'anexos' => $anexos,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'agendas' => $agendas,
        ]);
    }

    public function remanescente()
    {
        $ano = Ano::where('status', 'open')->first();

        if (!$ano) {
            return redirect()->back()->with('error', 'Nenhum ano aberto encontrado.');
        }

        $dias = 22;
        $horas = 0;

        $colaboradores = User::where('estado', 'activo')->get();

        foreach ($colaboradores as $colaborador) {

            $existe = Remanescente::where('ano', $ano->id)
                ->where('colaborador', $colaborador->id)
                ->exists();

            if (!$existe) {
                Remanescente::create([
                    'colaborador' => $colaborador->id,
                    'ano' => $ano->id,
                    'dias' => $dias,
                    'horas' => $horas,
                ]);
            }
        }

        return redirect()->to('/dashboard');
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
                return redirect()->to('/dashboard/faltas')->with('error', 'Falta or Agenda not found.');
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
                return redirect()->to('/dashboard/faltas')->with('error', 'Ferias cannot be adjusted. Insufficient days.');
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


        return redirect()->to('/dashboard/faltas');
    }

    public function guias(Request $request)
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

        return view('supervisor.pages.guias', [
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

    public function guias_aprovadas(Request $request)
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

        return view('supervisor.pages.guias_aprovadas', [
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

    public function guias_enviados(Request $request)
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

        return view('supervisor.pages.guias_enviadas', [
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

    public function elaborar(Request $request)
    {
        $guia = Guia::where('id', $request->guia)->first();
        $ceo = 'kussi.bernardo@multitel.co.ao';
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
                'progress' => $guia->progress + 25,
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
        }

        return back();
    }

    public function enviar(Request $request)
    {
        $guia = Guia::where('id', $request->guia)->first();
        $colaborador = User::where('id', $guia->colaborador)->first();
        $email = $colaborador->email;
        if ($guia->colaborador == $guia->beneficiario) {
            $messag = "A Sua  Baixa Médica Referente à consulta de {$guia->consulta} na data: {$guia->marcacao} foi Aprovado e enviado a {$guia->entidade},por favor comparecer na data Marcada";
        } else {

            $messag = "A Sua  Baixa Médica Referente à consulta de {$guia->consulta} para Seu/Sua {$agregado->grau}, {$agregado->agregado} na data: {$guia->marcacao} foi Aprovado e enviado a {$guia->entidade},por favor comparecer na data Marcada";
        }

        if ($guia) {
            $pdfPath = public_path('assets/images/users/' . $guia->anexo);

            $data = ['message' => $request->message]; // Data to be passed to the email view
            // Attach the PDF to the email along with data
            Mail::to($request->email)->send(new ClinicaEmail($data, $pdfPath));
            $guia->update(['progress' => $guia->progress + 25]);



            $dat = ['message' => $messag];
            Mail::to($email)->send(new ClinicaEmail($dat, $pdfPath));
        }




        return back();
    }

    public function reset()
    {
        $colaboradores = User::where('estado', '!=', 'inativo')->get();

        foreach ($colaboradores as $colaborador) {
            // Generate a unique code for each Credencial
            $code_verifly = $this->generateUniqueCode();

            // Create a new Credencial record for the Colaborador
            Credencial::create([
                'colaborador' => $colaborador->id,
                'times' => 0,
                'code_verifly' => $code_verifly,
            ]);
        }

        return back()->with('success', 'Credenciais reset successfully.');
    }

    // Function to generate a unique code for Credencial
    private function generateUniqueCode()
    {
        $uniqueCode = Str::random(10); // Generate a unique 10-character code
        // You can adjust the length as needed
        // Check if the code is already in use and generate a new one if necessary

        // You can add logic to ensure the code is unique in your application

        return $uniqueCode;
    }

    public function balanco_mensal($trimestre)
    {
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->pluck('id');
        $objectivos = Objectivo::where('trimestre', '=', $trimestre)->get();
        $resultados = Resultado::where('trimestre', '=', $trimestre)->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $colaboradoress = User::where('estado', '!=', 'inativo')->orderBy('name')->get();

        $meus = Meu::whereIn('colaborador', $colaboradores)
            ->join('users', 'meus.colaborador', '=', 'users.id')
            ->orderBy('users.name')
            ->get();



        // Generate PDF
        $pdf = PDF::loadView('supervisor.pages.balanco_mensal', [
            'colaboradores' => $colaboradores,
            'objectivos' => $objectivos,
            'resultados' => $resultados,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'colaboradoress' => $colaboradoress,
        ]);

        // Optional: Download the PDF
        // return $pdf->download('your_filename.pdf');

        // Optional: Stream the PDF to the browser
        return $pdf->stream();
    }
    public function balanco_mensal_geral($trimestre)
    {
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->pluck('id');
        $objectivos = Objectivo::where('trimestre', '=', $trimestre)->get();
        $resultados = Resultado::where('trimestre', '=', $trimestre)->get();
        $departamentos = Departamento::orderBy('sigla')->get();
        $direccaos = Direccao::orderBy('sigla')->where('sigla', '!=', 'CTO')->get();
        $colaboradoress = User::where('estado', '!=', 'inativo')->orderBy('name')->get();

        $meus = Meu::whereIn('colaborador', $colaboradores)
            ->join('users', 'meus.colaborador', '=', 'users.id')
            ->orderBy('users.name')
            ->get();



        // Generate PDF
        $pdf = PDF::loadView('supervisor.pages.balanco_mensal_geral', [
            'colaboradores' => $colaboradores,
            'objectivos' => $objectivos,
            'resultados' => $resultados,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'meus' => $meus,
            'colaboradoress' => $colaboradoress,
        ]);

        // Optional: Download the PDF
        // return $pdf->download('your_filename.pdf');

        // Optional: Stream the PDF to the browser
        return $pdf->stream();
    }
    public function getPosition($trimestreId)
    {
        // Get the trimestre record by ID
        $trimestre = Trimestre::find($trimestreId);

        // Get all trimestres for the current year
        $trimestres = Trimestre::where('ano', $trimestre->ano)->orderBy('trimestre')->get();

        // Find the position of the current trimestre within the trimestres array
        $position = $trimestres->search(function ($item) use ($trimestre) {
            return $item->id === $trimestre->id;
        });

        // Add 1 to the position to make it 1-based instead of 0-based
        $position += 1;

        return $position;
    }
    public function resumo_mensal($trimestre, $colaborador)
    {
        dd($trimestre, $colaborador);
        $colaborador = User::findOrFail($colaborador);
        $obj = Objecto::where('trimestre', $trimestre)
            ->where('colaborador', $colaborador->id)
            ->pluck('objectivo');

        $objectivos = Objectivo::whereIn('id', $obj)->get();
        $objectos = Objecto::where('trimestre', $trimestre)->where('colaborador', $colaborador->id)->get();
        $trimestres = Trimestre::where('id', $trimestre)->first();
        $ano = $trimestres->ano;
        $position = $this->getPosition($trimestres->id);
        $tarefas = Tarefa::where('colaborador', $colaborador->id)->where('trimestre', $trimestres->id)->get();
        $tasks = Tarefa::where('colaborador', $colaborador->id)->where('trimestre', $trimestres->id)->pluck('id');
        $evidencias = Evidencia::whereIn('tarefa', $tasks)->get();

        $meu = Meu::where('colaborador', $colaborador->id)->first();

        //$departamento = Departamento::findOrFail($meu->departamento);


        $direccao = Direccao::where('id', $meu->direccao)->first();
        if ($meu->departamento != 0) {
            $departamento = Departamento::where('id', $meu->departamento)->first();
        } else {
            $departamento = "...";
        }





        // Generate PDF
        $pdf = PDF::loadView('supervisor.pages.resumo_mensal', compact('colaborador', 'objectivos', 'direccao', 'meu', 'objectos', 'departamento', 'trimestres', 'position', 'tarefas', 'evidencias'));

        // Optional: Download the PDF
        // return $pdf->download('your_filename.pdf');

        // Optional: Stream the PDF to the browser
        return $pdf->stream('resumo_mensal.pdf');
    }

       public function resolve(Request $request)
    {
        $trimestre = Trimestre::where('id', $request->trimestre)->first();
        $colaborador = User::where('id', $request->colaborador)->first();
        $colaboradores = User::where('estado', '!=', 'inativo')->get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::get();
        $anos = Ano::where('id', $request->ano)->first();

        // Nota da AUTO-AVALIAÇÃO do técnico (não a da RH)
        $provaTecnico = Prova::where('colaborador', $request->colaborador)
            ->where('trimestre', $request->trimestre)
            ->where('status', 'tecnico')
            ->first();

        $nota = $provaTecnico ? $provaTecnico->nota : 0;
        $submetida = (bool) $provaTecnico; // para a view poder avisar a RH

        return view(
            'supervisor.pages.resolver',
            [
                'colaborador' => $colaborador,
                'trimestre' => $trimestre,
                'colaboradores' => $colaboradores,
                'departamentos' => $departamentos,
                'direccaos' => $direccaos,
                'nota' => $nota,
                'submetida' => $submetida,
                'anos' => $anos,
            ]
        );
    }

    public function resolve_update(Request $request)
    {
        $request->validate([
            'colaborador'     => ['required', 'exists:users,id'],
            'trimestre'       => ['required', 'exists:trimestres,id'],
            'operacionais'    => ['required', 'numeric', 'min:0', 'max:100'],
            'comportamentais' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $colaborador = User::findOrFail($request->colaborador);
        $trimestre = Trimestre::findOrFail($request->trimestre);

        $objectivos = (float) $request->operacionais;
        $comportamento = (float) $request->comportamentais;
        $media = $objectivos * $trimestre->objectivo / 100
               + $comportamento * $trimestre->comportamento / 100;

        if ($colaborador->hasRole('director')) {
            $departamento = 1;
        } else {
            $my = Meu::where('colaborador', $colaborador->id)->first();
            $departamento = $my ? $my->departamento : 0;
        }

        // Uma única Prova 'rh' e um único Resultado por colaborador/trimestre.
        // Se a RH reavaliar, actualiza em vez de duplicar.
        DB::transaction(function () use ($colaborador, $trimestre, $objectivos, $comportamento, $media, $departamento, $request) {
            Prova::updateOrCreate(
                [
                    'colaborador' => $colaborador->id,
                    'trimestre'   => $trimestre->id,
                    'status'      => 'rh',
                ],
                [
                    'nota' => $objectivos,
                ]
            );

            Resultado::updateOrCreate(
                [
                    'colaborador' => $colaborador->id,
                    'trimestre'   => $trimestre->id,
                ],
                [
                    'departamento'  => $departamento,
                    'comportamento' => $comportamento,
                    'objectivos'    => $objectivos,
                    'media'         => $media,
                    'obs'           => $request->obs,
                ]
            );
        });

        // Redirect (padrão POST-Redirect-GET): um F5 já não reenvia o formulário
        return redirect()->to('/dashboard/geral_tecnicos')
            ->with('success', 'Avaliação de ' . $colaborador->name . ' registada com sucesso.');
    }
    public function duplicarTrimestreAnterior()
    {
        $current = Trimestre::where('status', 'open')->first();
        if (!$current) {
            return back()->with('error', 'Nenhum trimestre com status "open" encontrado.');
        }

        $previous = Trimestre::where('id', '<', $current->id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$previous) {
            return back()->with('error', 'Nenhum trimestre anterior encontrado.');
        }

        // Evitar duplicação
        $exists = Objectivo::where('trimestre', $current->id)->exists();
        if ($exists) {
            return back()->with('warning', 'Os objectivos deste trimestre já foram criados.');
        }

        // Buscar objectivos do trimestre anterior
        $objectivosAnteriores = Objectivo::where('trimestre', $previous->id)->get();

        foreach ($objectivosAnteriores as $obj) {

            // 1️⃣ Criar novo objectivo no trimestre atual
            $novo = Objectivo::create([
                'trimestre' => $current->id,
                'direccao' => $obj->direccao,
                'departamento' => $obj->departamento,
                'estrategia' => $obj->estrategia,
                'objectivo' => $obj->objectivo,
                'estado' => $obj->estado,
                'padrao' => $obj->padrao,
                'prazo' => $obj->prazo,
                'indicador' => $obj->indicador,
            ]);

            // 2️⃣ Buscar todos os "objectos" (colaboradores ligados a este objectivo antigo)
            $objectosAntigos = Objecto::where('objectivo', $obj->id)->get();

            // 3️⃣ Replicar cada um, associando ao novo objectivo e trimestre atual
            foreach ($objectosAntigos as $ob) {
                Objecto::create([
                    'colaborador' => $ob->colaborador,
                    'objectivo' => $novo->id,
                    'trimestre' => $current->id,
                    'nota' => 0,
                ]);
            }
        }

        // 4️⃣ Marcar que já foi feito (para não repetir)
        Cache::put('objectivos_replicados_' . $current->id, true, now()->addYear());

        return back()->with('success', '✅ Objectivos e colaboradores replicados com sucesso!');
    }


    public function interinar()
    {
        $colaboradores = User::where('estado', '!=', 'inativo')->orderBy('name')->get();
        $interinados = Meu::where('funcao', '!=', 'tecnico')->get();
        $interinos = Meu::get();
        $departamentos = Departamento::get();
        $direccaos = Direccao::where('sigla', '!=', 'CTO')->get();
        $internos = Interino::get();


        return view('supervisor.pages.interinos', [
            'colaboradores' => $colaboradores,
            'departamentos' => $departamentos,
            'direccaos' => $direccaos,
            'interinados' => $interinados,
            'interinos' => $interinos,
            'internos' => $internos
        ]);
    }

    public function interino(Request $request)
    {
        $request->validate([
            'interinado' => ['required'],
            'interino' => ['required'],
            'regresso' => ['required'],
            'motivo' => ['required', 'max:255', 'string'],
        ]);

        $meu = Meu::where('colaborador', $request->interinado)->first();
        $cargo = $meu->funcao;
        $direccao = $meu->direccao;
        $departamento = $meu->departamento;

        interino::create([
            'interinado' => $request->interinado,
            'interino' => $request->interino,
            'direccao' => $direccao,
            'departamento' => $departamento,
            'data_retorno' => $request->regresso,
            'cargo_interinado' => $cargo,
            'motivo_interinacao' => $request->motivo,

        ]);

        return back();
    }

    public function interino_edit(Request $request)
    {
        $internos = Interino::where('id', $request->interno)->first();
        if ($request->opt == 'delete') {
            $internos->delete();
        } else {

            $internos->update(['interino' => $request->interino, 'data_retorno' => $request->regresso, 'motivo_interinacao' => $request->motivo,]);
        }
        return back();
    }

    public function desactivar_tecnico($colaborador)
    {
        $colaborador = User::findOrFail($colaborador);

        if (Direccao::where('director', $colaborador->id)->exists()) {
            return back()->withErrors(['sucessor' => 'Um director só pode ser desativado indicando o substituto.']);
        }

        $this->libertarArea('coordenador', $colaborador->id);
        $this->libertarArea('chefe', $colaborador->id);
        $this->despromoverSeSemArea($colaborador->id);

        $colaborador->update(['estado' => 'inativo']);

        return redirect()->to('/dashboard/colaboradores');
    }

    public function activar_tecnico($colaborador)
    {
        $colaborador = User::find($colaborador);
        $colaborador->update(['estado' => 'activo']);

        return redirect()->to('/dashboard/colaboradores');
    }






   public function desactivar_chefia(Request $request)
{
    $request->validate([
        'colaborador' => ['required', 'exists:users,id'],
        'sucessor'    => ['nullable', 'exists:users,id', 'different:colaborador'],
    ]);

    $colaborador = User::findOrFail($request->colaborador);
    $sucessor    = $request->filled('sucessor') ? User::findOrFail($request->sucessor) : null;
    $direccao    = Direccao::where('director', $colaborador->id)->first();

    // Director: substituto OBRIGATÓRIO
    if ($direccao && !$sucessor) {
        return back()->withErrors(['sucessor' => 'Para desativar um director é obrigatório indicar o substituto.']);
    }

    // O substituto não pode já ser director de outra direção
    if ($sucessor && Direccao::where('director', $sucessor->id)->exists()) {
        return back()->withErrors(['sucessor' => 'O substituto escolhido já é director de uma direção.']);
    }

    DB::transaction(function () use ($colaborador, $sucessor, $direccao) {
        if ($direccao) {
            $this->substituirDirector($colaborador, $sucessor, $direccao);
        } else {
            $this->substituirChefia($colaborador, $sucessor);   // coordenador/chefe: substituto OPCIONAL
        }
        $this->despromoverSeSemArea($colaborador->id);   // deixa de ser coordenador/chefe/director
        $colaborador->update(['estado' => 'inativo']);
    });

    return redirect()->to('/dashboard/colaboradores')
        ->with('success', 'Colaborador desativado com sucesso.');
}

/**
 * Deixa sem coordenador (ou chefe) todos os departamentos onde $userId ocupava
 * esse lugar, exceto os indicados em $exceto.
 */
private function libertarArea($campo, $userId, $exceto = [])
{
    Departamento::where($campo, $userId)
        ->whereNotIn('id', (array) $exceto)
        ->update([$campo => null]);
}

private function substituirDirector(User $antigo, User $novo, Direccao $direccao)
{
    // o substituto deixa de coordenar/chefiar onde estava (a área fica sem coordenador)
    $this->libertarArea('coordenador', $novo->id);
    $this->libertarArea('chefe', $novo->id);

    // departamentos da direção em que o director antigo ocupava o lugar (coordenador/chefe
    // por omissão) passam para o novo director
    Departamento::where('direccao', $direccao->id)->where('coordenador', $antigo->id)
        ->update(['coordenador' => $novo->id]);
    Departamento::where('direccao', $direccao->id)->where('chefe', $antigo->id)
        ->update(['chefe' => $novo->id]);

    // novo director
    $direccao->update(['director' => $novo->id]);
    $novo->syncRoles([2]);                       // 2 = director
    Meu::where('colaborador', $novo->id)->update([
        'funcao'       => 'director',
        'direccao'     => $direccao->id,
        'departamento' => 0,
    ]);
}

    private function substituirChefia(User $antigo, ?User $novo)
    {
        // campo na tabela departamentos => [id do papel, nome em meus.funcao]
        $papeis = [
            'coordenador' => [4, 'coordenador'],
            'chefe'       => [3, 'chefe'],
        ];

        foreach ($papeis as $campo => [$roleId, $nomeFuncao]) {
            $deps = Departamento::where($campo, $antigo->id)->get();
            if ($deps->isEmpty()) {
                continue;
            }
            $ids = $deps->pluck('id')->all();

            if ($novo) {
                // o substituto sai da área onde estava antes (que fica sem coordenador/chefe)
                $this->libertarArea('coordenador', $novo->id, $ids);
                $this->libertarArea('chefe', $novo->id, $ids);

                Departamento::whereIn('id', $ids)->update([$campo => $novo->id]);
                $novo->syncRoles([$roleId]);
                Meu::where('colaborador', $novo->id)->update([
                    'funcao'       => $nomeFuncao,
                    'departamento' => $deps->first()->id,
                    'direccao'     => $deps->first()->direccao,
                ]);
            } else {
                // sem substituto: a área fica sem coordenador/chefe
                Departamento::whereIn('id', $ids)->update([$campo => null]);
            }
        }
    }

    public function preencherObjectivosAutomaticamente($trimestre)
    {
        try {
            DB::beginTransaction();

            // 1️⃣ Obter o trimestre atual (aberto)
            $trimestreAtual = Trimestre::where('id', $trimestre)->first();

            if (!$trimestreAtual) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum trimestre com status "open" encontrado.'
                ], 404);
            }

            Log::info('🔍 Trimestre atual:', [
                'id' => $trimestreAtual->id,
                'ano' => $trimestreAtual->ano,
                'trimestre' => $trimestreAtual->trimestre
            ]);

            // 2️⃣ Buscar todos os colaboradores ativos
            $colaboradores = User::where('estado', '!=', 'inativo')
                ->where('id', '!=', Auth::user()->id)
                ->orderBy('name')
                ->get();

            Log::info('👥 Colaboradores encontrados:', ['total' => $colaboradores->count()]);

            $colaboradoresSemObjectivo = [];
            $colaboradoresPreenchidos = [];

            // Para cada colaborador, verificar se tem objectivos no trimestre atual
            foreach ($colaboradores as $colaborador) {

                // Verificar se colaborador já tem objectivos no trimestre atual
                $objectosNoTrimestreAtual = Objecto::where('colaborador', $colaborador->id)
                    ->where('trimestre', $trimestreAtual->id)
                    ->exists();

                if (!$objectosNoTrimestreAtual) {
                    $colaboradoresSemObjectivo[] = $colaborador;

                    // Buscar objectivos em trimestres anteriores
                    $resultado = $this->buscarEAtribuirObjectivosAnteriores(
                        $colaborador->id,
                        $trimestreAtual
                    );

                    if ($resultado['sucesso']) {
                        $colaboradoresPreenchidos[] = [
                            'colaborador' => $colaborador->name,
                            'trimestre_origem' => $resultado['trimestre_origem'],
                            'total_objectivos' => $resultado['total_objectivos']
                        ];
                    }
                }
            }

            DB::commit();

            /*  return response()->json([
                'success' => true,
                'message' => 'Processo concluído com sucesso',
                'data' => [
                    'total_colaboradores' => $colaboradores->count(),
                    'colaboradores_sem_objectivo' => count($colaboradoresSemObjectivo),
                    'colaboradores_preenchidos' => $colaboradoresPreenchidos
                ]
            ]); */
            return back();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Erro ao preencher objectivos: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao preencher objectivos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar objectivos de trimestres anteriores e atribuir ao trimestre atual
     */
    private function buscarEAtribuirObjectivosAnteriores($colaboradorId, $trimestreAtual)
    {
        Log::info('🔎 Buscando objectivos para colaborador:', [
            'colaborador_id' => $colaboradorId,
            'trimestre_atual' => $trimestreAtual->id
        ]);

        // Buscar trimestres anteriores em ordem decrescente
        $trimestresAnteriores = Trimestre::where('id', '<', $trimestreAtual->id)
            ->orderBy('ano', 'desc')
            ->orderBy('trimestre', 'desc')
            ->get();

        $trimestreEncontrado = null;
        $objectivosEncontrados = [];

        // ✅ Percorrer trimestres anteriores até encontrar objectivos
        foreach ($trimestresAnteriores as $trimestre) {

            // Buscar objectos deste colaborador neste trimestre
            $objectos = Objecto::where('colaborador', $colaboradorId)
                ->where('trimestre', $trimestre->id)
                ->get();

            if ($objectos->count() > 0) {
                $trimestreEncontrado = $trimestre;

                // Buscar todos os objectivos deste trimestre
                $objectivosDoTrimestre = Objectivo::where('trimestre', $trimestre->id)->get();

                foreach ($objectos as $objecto) {
                    $objectivo = $objectivosDoTrimestre->firstWhere('id', $objecto->objectivo);
                    if ($objectivo) {
                        $objectivosEncontrados[] = [
                            'objectivo' => $objectivo,
                            'objecto' => $objecto
                        ];
                    }
                }

                Log::info('✅ Objectivos encontrados no trimestre:', [
                    'trimestre_id' => $trimestre->id,
                    'ano' => $trimestre->ano,
                    'trimestre_num' => $trimestre->trimestre,
                    'total' => count($objectivosEncontrados)
                ]);

                break; // Parar ao encontrar o primeiro trimestre com objectivos
            }
        }

        // ✅ Se encontrou objectivos em trimestres anteriores
        if ($trimestreEncontrado && count($objectivosEncontrados) > 0) {

            // Verificar se já existem objectivos para o trimestre atual
            $objectivosAtuais = Objectivo::where('trimestre', $trimestreAtual->id)->get();

            $totalReplicados = 0;

            foreach ($objectivosEncontrados as $item) {
                $objectivoAntigo = $item['objectivo'];
                $objectoAntigo = $item['objecto'];

                // ✅ VERIFICAR SE O OBJECTIVO JÁ EXISTE NO TRIMESTRE ATUAL
                $objectivoExistente = $objectivosAtuais->first(function ($obj) use ($objectivoAntigo) {
                    return $obj->objectivo === $objectivoAntigo->objectivo &&
                        $obj->direccao === $objectivoAntigo->direccao &&
                        $obj->departamento === $objectivoAntigo->departamento;
                });

                if (!$objectivoExistente) {
                    // 🆕 CRIAR NOVO OBJECTIVO NO TRIMESTRE ATUAL
                    $novoObjectivo = Objectivo::create([
                        'trimestre' => $trimestreAtual->id,
                        'direccao' => $objectivoAntigo->direccao,
                        'departamento' => $objectivoAntigo->departamento,
                        'estrategia' => $objectivoAntigo->estrategia,
                        'objectivo' => $objectivoAntigo->objectivo,
                        'estado' => $objectivoAntigo->estado,
                        'padrao' => $objectivoAntigo->padrao,
                        'prazo' => $objectivoAntigo->prazo,
                        'indicador' => $objectivoAntigo->indicador,
                    ]);

                    $objectivoId = $novoObjectivo->id;
                    Log::info('🆕 Novo objectivo criado:', ['id' => $novoObjectivo->id]);
                } else {
                    $objectivoId = $objectivoExistente->id;
                    Log::info('📋 Objectivo já existente:', ['id' => $objectivoExistente->id]);
                }

                // ✅ VERIFICAR SE O COLABORADOR JÁ TEM ESTE OBJECTO
                $objectoExistente = Objecto::where('colaborador', $colaboradorId)
                    ->where('objectivo', $objectivoId)
                    ->where('trimestre', $trimestreAtual->id)
                    ->exists();

                if (!$objectoExistente) {
                    // 🆕 CRIAR NOVO OBJECTO
                    Objecto::create([
                        'colaborador' => $colaboradorId,
                        'objectivo' => $objectivoId,
                        'trimestre' => $trimestreAtual->id,
                        'nota' => 0,
                    ]);

                    $totalReplicados++;
                    Log::info('✅ Objecto criado para colaborador:', [
                        'colaborador' => $colaboradorId,
                        'objectivo' => $objectivoId
                    ]);
                }
            }

            return [
                'sucesso' => true,
                'trimestre_origem' => "T{$trimestreEncontrado->trimestre}/{$trimestreEncontrado->ano}",
                'total_objectivos' => $totalReplicados
            ];
        }

        // ❌ NENHUM OBJECTIVO ENCONTRADO EM TRIMESTRES ANTERIORES
        Log::warning('⚠️ Nenhum objectivo encontrado para colaborador:', [
            'colaborador_id' => $colaboradorId
        ]);

        return [
            'sucesso' => false,
            'trimestre_origem' => null,
            'total_objectivos' => 0
        ];
    }

    /**
     * Método auxiliar para debug - Mostrar estrutura de trimestres
     */
    public function debugTrimestres()
    {
        $trimestres = Trimestre::orderBy('ano', 'desc')
            ->orderBy('trimestre', 'desc')
            ->get(['id', 'ano', 'trimestre', 'status']);

        return response()->json([
            'success' => true,
            'data' => $trimestres
        ]);
    }

    /**
     * Método auxiliar para verificar objectivos de um colaborador
     */
    public function verificarObjectivosColaborador($colaboradorId, $trimestreId = null)
    {
        $query = Objecto::with(['objectivo', 'trimestre'])
            ->where('colaborador', $colaboradorId);

        if ($trimestreId) {
            $query->where('trimestre', $trimestreId);
        }

        $objectos = $query->get();

        return response()->json([
            'success' => true,
            'data' => $objectos
        ]);
    }


    public function add_tarefa_atraso(Request $request)
    {
        $tarefas = Tarefa::where('colaborador', '=', $request->colaborador)->where('objectivo', '=', $request->objectivo)->get();

        $peso = 100 / ($tarefas->count() + 1);


        $tarefa = Tarefa::create([
            'colaborador' => $request->colaborador,
            'objectivo' => $request->objectivo,
            'tarefa' => $request->tarefa,
            'trimestre' => $request->trimestre,
            'peso' => $peso,
            'execucao' => $request->percentagem

        ]);







        //  return back();

    }
}
