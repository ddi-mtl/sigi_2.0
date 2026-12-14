<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Falta;
use App\Models\User;
use App\Models\Automacao;
use App\Models\Departamento;
use App\Models\Direccao;
use Carbon\Carbon;
use App\Mail\CorporateEmail;
use Illuminate\Support\Facades\Mail;

class AprovarFaltasAutomaticamente implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        // Recuperar todas as solicitações de faltas em aprovação com mais de 24 horas de inatividade
        $automacao = Automacao::where('tipo', 'falta')
            ->where(function ($query) {
                $query->where('ultima_accao', '<', Carbon::now()->subHours(24))
                      ->whereRaw('WEEKDAY(ultima_accao) NOT IN (5, 6)')
                      ->orWhere(function ($subQuery) {
                          $subQuery->whereRaw('WEEKDAY(ultima_accao) = 5')
                                   ->where('ultima_accao', '<', Carbon::now()->subHours(24)->subDays(1))
                                   ->orWhereRaw('WEEKDAY(ultima_accao) = 6')
                                   ->where('ultima_accao', '<', Carbon::now()->subHours(24)->subDays(2));
                      });
            })
            ->pluck('processo');

        $solicitacoes = Falta::where('progress', '<', 80)
            ->whereIn('id', $automacao)
            ->get();

        foreach ($solicitacoes as $solicitacao) {
            $user = User::find($solicitacao->colaborador);
            $departamento = Departamento::find($user->meu->departamento);
            $progress = $solicitacao->progress;
            $status = $solicitacao->status;
            $responsavel = null;

            // Fluxo de aprovação baseado no status atual
            if ($status == 'tecnico') {
                $progress = 40;
                $responsavel = User::find($departamento->coordenador);
                $status = 'coordenador';
            } elseif ($status == 'coordenador') {
                $progress = 60;
                $direccao = Direccao::find($user->meu->direccao);
                $responsavel = $direccao ? User::find($direccao->director) : null;
                $status = 'director';
            } elseif ($status == 'director') {
                $progress = 80;
                $status = 'aprovado';
            }

            // Atualizar progresso e status
            $solicitacao->update([
                'progress' => $progress,
                'status' => $status,
            ]);

            // Atualizar automação
            $automation = Automacao::where('processo', $solicitacao->id)
                ->where('tipo', 'falta')
                ->first();

            if ($automation) {
                $automation->update(['ultima_accao' => Carbon::now()]);
            }

            // Enviar e-mail para o próximo responsável ou para o colaborador no caso de aprovação final
            if ($responsavel) {
                $mensagem = 'A solicitação de falta do colaborador ' . $user->name . ' está aguardando sua aprovação.';
                Mail::to($responsavel->email)->send(new CorporateEmail([$mensagem]));
            } else {
                $mensagem = 'Sua solicitação de falta foi aprovada automaticamente.';
                Mail::to($user->email)->send(new CorporateEmail([$mensagem]));
            }
        }
    }
}
