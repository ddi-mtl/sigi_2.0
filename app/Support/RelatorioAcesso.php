<?php

namespace App\Support;

use App\Models\Departamento;
use App\Models\RelatorioArea;
use App\Models\RelatorioMembro;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Regras de acesso do módulo Relatório, num só sítio.
 *
 *  - Administrador: perfil "supervisor". Vê e configura tudo.
 *  - Responsável de área: membro "responsavel" da área, OU director da direcção
 *    ligada à área, OU coordenador/chefe do departamento ligado à área.
 *    Só vê e edita os indicadores das suas áreas.
 *  - Aprovador (GGA): membro "aprovador", OU coordenador/chefe do departamento GGA.
 *    Valida ou devolve registos e faz o fecho diário.
 *  - Consulta (Direcção): perfil "director" ou membro "consulta". Só lê o dashboard e o histórico.
 */
class RelatorioAcesso
{
    public const SIGLA_GGA = 'GGA';

    private User $user;
    private ?Collection $areasCache = null;
    private ?bool $aprovadorCache = null;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public static function para(?User $user = null): self
    {
        return new self($user ?? auth()->user());
    }

    public function admin(): bool
    {
        return $this->user->hasRole('supervisor');
    }

    /** IDs das áreas em que o utilizador pode preencher. */
    public function areasResponsavel(): Collection
    {
        if ($this->areasCache !== null) {
            return $this->areasCache;
        }

        $uid = $this->user->id;

        $explicitas = RelatorioMembro::where('user_id', $uid)
            ->where('papel', 'responsavel')
            ->whereNotNull('area_id')
            ->pluck('area_id');

        $departamentos = Departamento::where('coordenador', $uid)->orWhere('chefe', $uid)->pluck('id');
        $direccoes = \App\Models\Direccao::where('director', $uid)->pluck('id');

        $automaticas = RelatorioArea::where('activo', true)
            ->where(function ($q) use ($departamentos, $direccoes) {
                $q->whereIn('departamento_id', $departamentos)->orWhereIn('direccao_id', $direccoes);
            })
            ->pluck('id');

        return $this->areasCache = $explicitas->merge($automaticas)->unique()->values();
    }

    public function responsavelDe(int $areaId): bool
    {
        return $this->admin() || $this->areasResponsavel()->contains($areaId);
    }

    public function aprovador(): bool
    {
        if ($this->aprovadorCache !== null) {
            return $this->aprovadorCache;
        }
        if ($this->admin()) {
            return $this->aprovadorCache = true;
        }
        $uid = $this->user->id;

        $membro = RelatorioMembro::where('user_id', $uid)->where('papel', 'aprovador')->exists();
        $gga = Departamento::where('sigla', self::SIGLA_GGA)
            ->where(function ($q) use ($uid) {
                $q->where('coordenador', $uid)->orWhere('chefe', $uid);
            })->exists();

        return $this->aprovadorCache = ($membro || $gga);
    }

    public function consulta(): bool
    {
        return $this->admin()
            || $this->aprovador()
            || $this->user->hasRole('director')
            || RelatorioMembro::where('user_id', $this->user->id)->where('papel', 'consulta')->exists();
    }

    public function preenche(): bool
    {
        return $this->admin() || $this->areasResponsavel()->isNotEmpty();
    }

    /** Tem acesso a alguma parte do módulo? (usado para mostrar o link no menu) */
    public function temAcesso(): bool
    {
        return $this->preenche() || $this->consulta();
    }
}
