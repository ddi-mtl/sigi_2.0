<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GereOrganizacao;
use App\Models\Departamento;
use App\Models\Direccao;
use App\Models\Meu;
use App\Models\Objectivo;
use App\Models\Trimestre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Direções, departamentos, coordenadores/chefes e agregação de colaboradores.
 */
class OrganizacaoController extends Controller
{
    use GereOrganizacao;

    private const AVATAR_PADRAO = 'default-avatar.png';

    /* ------------------------------------------------------------------ */
    /*  Páginas                                                            */
    /* ------------------------------------------------------------------ */

    public function departamentos()
    {
        $colaboradores = $this->colaboradoresActivos()->get();
        $direccaos     = Direccao::orderBy('direccao')->get();
        $departamentos = Departamento::orderBy('departamento')->get();
        $meus          = Meu::whereIn('colaborador', $colaboradores->pluck('id'))->get();
        $candidatos    = $colaboradores->whereNotIn('id', $direccaos->pluck('director'))->values();

        return view('supervisor.pages.departamentos', [
            'colaboradores' => $colaboradores,
            'direccaos'     => $direccaos,
            'departamentos' => $departamentos,
            'meus'          => $meus,
            'candidatos'    => $candidatos,
        ]);
    }

    public function direccoes()
    {
        $colaboradores = $this->colaboradoresActivos()->get();
        $direccaos     = Direccao::orderBy('direccao')->get();
        $departamentos = Departamento::orderBy('departamento')->get();
        $meus          = Meu::whereIn('colaborador', $colaboradores->pluck('id'))->get();

        $trimestre  = Trimestre::where('status', '=', 'open')->first();
        $objectivos = $trimestre ? Objectivo::where('trimestre', $trimestre->id)->get() : collect();

        return view('supervisor.pages.direccaos', [
            'colaboradores' => $colaboradores,
            'direccaos'     => $direccaos,
            'departamentos' => $departamentos,
            'meus'          => $meus,
            'objectivos'    => $objectivos,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /*  Departamentos                                                      */
    /* ------------------------------------------------------------------ */

    public function add_departamento(Request $request)
    {
        $request->validate([
            'departamento' => ['required', 'string', 'min:4', 'max:50', Rule::unique('departamentos', 'departamento')],
            'sigla'        => ['required', 'string', 'min:2', 'max:10', Rule::unique('departamentos', 'sigla')],
            'direccao'     => ['required', 'exists:direccaos,id'],
            'chefe'        => ['nullable', $this->regraPessoa()],
            'coordenador'  => ['nullable', $this->regraPessoa()],
            'avatar'       => ['nullable', 'image', 'max:5048'],
        ]);

        if ($erro = $this->validarChefias($request)) {
            return back()->withInput()->withErrors($erro);
        }

        $avatar = self::AVATAR_PADRAO;
        if ($request->hasFile('avatar')) {
            $avatar = $this->guardarImagem($request->file('avatar'), $request->sigla);
        }

        DB::transaction(function () use ($request, $avatar) {
            $departamento = Departamento::create([
                'departamento' => $request->departamento,
                'sigla'        => $request->sigla,
                'direccao'     => $request->direccao,
                'chefe'        => null,
                'coordenador'  => null,
                'avatar'       => $avatar,
            ]);

            $this->aplicarChefia($departamento, 'chefe', $request->chefe);
            $this->aplicarChefia($departamento->refresh(), 'coordenador', $request->coordenador);
        });

        return redirect()->route('departamentos')->with('success', 'Departamento cadastrado com sucesso.');
    }

    public function update_departamento(Request $request)
    {
        $request->validate([
            'id'           => ['required', 'exists:departamentos,id'],
            'departamento' => ['required', 'string', 'min:4', 'max:50',
                               Rule::unique('departamentos', 'departamento')->ignore($request->id)],
            'sigla'        => ['required', 'string', 'min:2', 'max:10',
                               Rule::unique('departamentos', 'sigla')->ignore($request->id)],
            'direccao'     => ['required', 'exists:direccaos,id'],
            'chefe'        => ['nullable', $this->regraPessoa()],
            'coordenador'  => ['nullable', $this->regraPessoa()],
            'avatar'       => ['nullable', 'image', 'max:5048'],
        ]);

        if ($erro = $this->validarChefias($request)) {
            return back()->withInput()->withErrors($erro);
        }

        $departamento = Departamento::findOrFail($request->id);

        DB::transaction(function () use ($request, $departamento) {
            $dados = [
                'departamento' => $request->departamento,
                'sigla'        => $request->sigla,
                'direccao'     => $request->direccao,
            ];

            if ($request->hasFile('avatar')) {
                $dados['avatar'] = $this->guardarImagem($request->file('avatar'), $request->sigla);
            }

            $direccaoMudou = $departamento->direccao != $request->direccao;
            $departamento->update($dados);

            // os membros acompanham a direção do departamento
            if ($direccaoMudou) {
                Meu::where('departamento', $departamento->id)->update(['direccao' => $request->direccao]);
            }

            // só mexe na chefia se o valor escolhido for diferente do atual
            foreach (['chefe', 'coordenador'] as $campo) {
                $departamento->refresh();
                $valor = $request->input($campo);
                if ($this->valorChefia($departamento, $valor) != $departamento->{$campo}) {
                    $this->aplicarChefia($departamento, $campo, $valor);
                }
            }
        });

        return redirect()->route('departamentos')->with('success', 'Departamento atualizado com sucesso.');
    }

    /** Agrega um ou vários colaboradores a um departamento (insere ou atualiza). */
    public function agregar_colaborador(Request $request)
    {
        $request->validate([
            'departamento'    => ['required', 'exists:departamentos,id'],
            'colaboradores'   => ['required', 'array', 'min:1'],
            'colaboradores.*' => ['exists:users,id'],
        ], [
            'colaboradores.required' => 'Selecione pelo menos um colaborador.',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->colaboradores as $id) {
                $this->transferirParaDepartamento($id, $request->departamento);
            }
        });

        return redirect()->route('departamentos')->with('success', 'Colaboradores agregados com sucesso.');
    }

    /** Define (ou retira) o coordenador entre os membros do departamento. */
    public function definir_coordenador(Request $request)
    {
        $request->validate([
            'departamento' => ['required', 'exists:departamentos,id'],
            'coordenador'  => ['nullable', 'exists:users,id'],
        ]);

        $departamento = Departamento::findOrFail($request->departamento);
        $novoId = $request->filled('coordenador') ? (int) $request->coordenador : null;

        if ($novoId) {
            $meu = Meu::where('colaborador', $novoId)->first();
            $eMembro = ($meu && $meu->departamento == $departamento->id) || $departamento->chefe == $novoId;

            if (Direccao::where('director', $novoId)->exists() || !$eMembro) {
                return back()->withErrors(['coordenador' => 'O coordenador tem de ser um membro deste departamento.']);
            }
        }

        DB::transaction(function () use ($departamento, $novoId) {
            $this->nomearChefia($departamento, 'coordenador', $novoId);
        });

        return redirect()->route('departamentos')->with('success', 'Coordenador atualizado.');
    }

    /* ------------------------------------------------------------------ */
    /*  Direções                                                           */
    /* ------------------------------------------------------------------ */

    public function add_direccao(Request $request)
    {
        $request->validate([
            'direccao'      => ['required', 'string', 'min:4', 'max:50', Rule::unique('direccaos', 'direccao')],
            'sigla'         => ['required', 'string', 'min:2', 'max:10', Rule::unique('direccaos', 'sigla')],
            'enquadramento' => ['required', 'string', 'min:4', 'max:250'],
            'director'      => ['required', 'exists:users,id'],
            'avatar'        => ['nullable', 'image', 'max:5048'],
        ]);

        if (Direccao::where('director', $request->director)->exists()) {
            return back()->withInput()->withErrors(['director' => 'Este colaborador já é director de outra direção.']);
        }

        $avatar = self::AVATAR_PADRAO;
        if ($request->hasFile('avatar')) {
            $avatar = $this->guardarImagem($request->file('avatar'), $request->sigla);
        }

        DB::transaction(function () use ($request, $avatar) {
            $direccao = Direccao::create([
                'direccao'      => $request->direccao,
                'sigla'         => $request->sigla,
                'enquadramento' => $request->enquadramento,
                'director'      => $request->director,
                'avatar'        => $avatar,
            ]);

            $this->promoverDirector($request->director, $direccao);
        });

        return redirect()->route('direccoes')->with('success', 'Direção cadastrada com sucesso.');
    }

    public function update_direccao(Request $request)
    {
        $request->validate([
            'id'            => ['required', 'exists:direccaos,id'],
            'direccao'      => ['required', 'string', 'min:4', 'max:50',
                                Rule::unique('direccaos', 'direccao')->ignore($request->id)],
            'sigla'         => ['required', 'string', 'min:2', 'max:10',
                                Rule::unique('direccaos', 'sigla')->ignore($request->id)],
            'enquadramento' => ['required', 'string', 'min:4', 'max:250'],
            'director'      => ['required', 'exists:users,id'],
            'avatar'        => ['nullable', 'image', 'max:5048'],
        ]);

        $direccao = Direccao::findOrFail($request->id);

        $jaDirige = Direccao::where('director', $request->director)->where('id', '!=', $direccao->id)->exists();
        if ($jaDirige) {
            return back()->withInput()->withErrors(['director' => 'Este colaborador já é director de outra direção.']);
        }

        DB::transaction(function () use ($request, $direccao) {
            $dados = [
                'direccao'      => $request->direccao,
                'sigla'         => $request->sigla,
                'enquadramento' => $request->enquadramento,
            ];

            if ($request->hasFile('avatar')) {
                $dados['avatar'] = $this->guardarImagem($request->file('avatar'), $request->sigla);
            }

            $direccao->update($dados);
            $this->mudarDirector($direccao->refresh(), (int) $request->director);
        });

        return redirect()->route('direccoes')->with('success', 'Direção atualizada com sucesso.');
    }

    /* ------------------------------------------------------------------ */
    /*  Auxiliares                                                         */
    /* ------------------------------------------------------------------ */

    /** Aceita '', 'director' (o próprio director da direção) ou o id de um utilizador. */
    private function regraPessoa()
    {
        return function ($atributo, $valor, $falha) {
            if ($valor === null || $valor === '' || $valor === 'director') {
                return;
            }
            if (!User::whereKey($valor)->exists()) {
                $falha('Colaborador inválido.');
            }
        };
    }

    /** Chefe e coordenador não podem ser a mesma pessoa nem directores. */
    private function validarChefias(Request $request)
    {
        $chefe = $request->input('chefe');
        $coord = $request->input('coordenador');

        $eId = function ($v) {
            return $v !== null && $v !== '' && $v !== 'director';
        };

        if ($eId($chefe) && $eId($coord) && $chefe == $coord) {
            return ['coordenador' => 'O chefe e o coordenador têm de ser pessoas diferentes.'];
        }

        foreach (['chefe' => $chefe, 'coordenador' => $coord] as $campo => $valor) {
            if ($eId($valor) && Direccao::where('director', $valor)->exists()) {
                return [$campo => 'Um director não pode ser ' . $campo . ' de departamento.'];
            }
        }

        return null;
    }

    /** Valor que ficará gravado na coluna, para comparar com o atual. */
    private function valorChefia(Departamento $dep, $valor)
    {
        if ($valor === 'director') {
            return optional(Direccao::find($dep->direccao))->director;
        }

        return ($valor === null || $valor === '') ? null : (int) $valor;
    }

    private function aplicarChefia(Departamento $dep, $campo, $valor)
    {
        if ($valor === 'director') {
            // o próprio director da direção ocupa o lugar (sem mudar o papel dele)
            $director = optional(Direccao::find($dep->direccao))->director;
            $antigo   = $dep->{$campo};

            $dep->update([$campo => $director]);

            if ($antigo && $antigo != $director) {
                $this->despromoverSeSemArea($antigo);
            }
            return;
        }

        $this->nomearChefia($dep, $campo, ($valor === null || $valor === '') ? null : (int) $valor);
    }

    private function guardarImagem($ficheiro, $base)
    {
        $nome = Str::slug($base) . '-' . time() . '.' . $ficheiro->extension();
        $ficheiro->move(public_path('assets/images/users'), $nome);

        return $nome;
    }
}
