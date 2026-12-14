<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Departamento;
use App\Models\Direccao;
use App\Models\Meu;
use App\Models\User;

/**
 * Regras de negócio da estrutura organizacional (direções, departamentos,
 * coordenadores, chefes). Usado pelo OrganizacaoController e pelo SuperController.
 *
 * Convenções:
 *  - departamentos.coordenador / departamentos.chefe = NULL  => área sem coordenador / chefe
 *  - papéis (Laratrust): 2 director, 3 chefe, 4 coordenador, 5 técnico
 */
trait GereOrganizacao
{
    /** Utilizadores não inativos (tolera o valor antigo ' inativo' com espaço). */
    protected function colaboradoresActivos()
    {
        return User::where(function ($q) {
            $q->whereNull('estado')->orWhereRaw("TRIM(estado) <> 'inativo'");
        })->orderBy('name');
    }

    /** Deixa sem coordenador/chefe os departamentos onde $userId ocupava o lugar (exceto $exceto). */
    protected function libertarArea($campo, $userId, $exceto = [])
    {
        Departamento::where($campo, $userId)
            ->whereNotIn('id', (array) $exceto)
            ->update([$campo => null]);
    }

    /** Cria ou atualiza a linha do colaborador na tabela meus. */
    protected function definirMeu($id, array $dados)
    {
        $meu = Meu::firstOrNew(['colaborador' => $id]);

        if (!$meu->exists) {
            $meu->fill(['departamento' => 0, 'direccao' => 0, 'funcao' => 'tecnico']);
        }

        $meu->fill($dados)->save();
    }

    /** Quem já não coordena / chefia / dirige nada volta a técnico. */
    protected function despromoverSeSemArea($id)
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
            $user->syncRoles([5]);                       // 5 = técnico
            $meu->update(['funcao' => 'tecnico']);
        }
    }

    /**
     * Nomeia (ou retira, com $novoId = null) o coordenador/chefe de um departamento.
     * $campo = 'coordenador' | 'chefe'
     */
    protected function nomearChefia(Departamento $dep, $campo, $novoId)
    {
        $antigoId = $dep->{$campo};
        $outro    = $campo == 'coordenador' ? 'chefe' : 'coordenador';
        $papel    = $campo == 'coordenador' ? [4, 'coordenador'] : [3, 'chefe'];

        if ($novoId) {
            // deixa a chefia que tinha noutras áreas (ficam sem coordenador/chefe)
            Departamento::where($campo, $novoId)->where('id', '!=', $dep->id)->update([$campo => null]);
            Departamento::where($outro, $novoId)->update([$outro => null]);

            $dep->update([$campo => $novoId]);

            User::find($novoId)->syncRoles([$papel[0]]);
            $this->definirMeu($novoId, [
                'funcao'       => $papel[1],
                'departamento' => $dep->id,
                'direccao'     => (int) $dep->direccao,
            ]);
        } else {
            $dep->update([$campo => null]);
        }

        // quem ocupava o lugar continua no departamento, mas como técnico
        if ($antigoId && $antigoId != $novoId) {
            $this->despromoverSeSemArea($antigoId);
        }
    }

    /**
     * Coloca (ou atualiza) um colaborador num departamento. $depId = 0 retira do departamento.
     * Se era coordenador/chefe de OUTRA área, essa área fica sem coordenador/chefe e ele volta a técnico.
     */
    protected function transferirParaDepartamento($id, $depId)
    {
        if (Direccao::where('director', $id)->exists()) {
            return false;                                  // directores não pertencem a departamentos
        }

        $dep    = $depId ? Departamento::find($depId) : null;
        $exceto = $dep ? $dep->id : 0;

        $tinhaArea = Departamento::where('id', '!=', $exceto)
            ->where(function ($q) use ($id) {
                $q->where('coordenador', $id)->orWhere('chefe', $id);
            })->exists();

        $this->libertarArea('coordenador', $id, $exceto);
        $this->libertarArea('chefe', $id, $exceto);

        $this->definirMeu($id, [
            'departamento' => $dep ? $dep->id : 0,
            'direccao'     => $dep ? (int) $dep->direccao : 0,
        ]);

        if ($tinhaArea) {
            $this->despromoverSeSemArea($id);
        }

        return true;
    }

    /** Torna o utilizador director da direção (papel, meus e chefias anteriores). */
    protected function promoverDirector($novoId, Direccao $direccao)
    {
        $this->libertarArea('coordenador', $novoId);
        $this->libertarArea('chefe', $novoId);

        User::find($novoId)->syncRoles([2]);             // 2 = director
        $this->definirMeu($novoId, [
            'funcao'       => 'director',
            'direccao'     => $direccao->id,
            'departamento' => 0,
        ]);
    }

    /** Troca o director de uma direção existente. */
    protected function mudarDirector(Direccao $direccao, $novoId)
    {
        $antigoId = $direccao->director;

        if ($antigoId == $novoId) {
            return;
        }

        $this->promoverDirector($novoId, $direccao);

        // departamentos onde o director antigo ocupava o lugar por omissão passam para o novo
        if ($antigoId) {
            Departamento::where('direccao', $direccao->id)->where('coordenador', $antigoId)
                ->update(['coordenador' => $novoId]);
            Departamento::where('direccao', $direccao->id)->where('chefe', $antigoId)
                ->update(['chefe' => $novoId]);
        }

        $direccao->update(['director' => $novoId]);

        if ($antigoId) {
            $this->despromoverSeSemArea($antigoId);      // o antigo director volta a técnico
        }
    }
}
