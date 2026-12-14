<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Ferias;
use App\Models\User;
use App\Models\Automacao;
use App\Models\Departamento;
use App\Models\Direccao;
use Carbon\Carbon;
use App\Mail\CorporateEmail;
use Illuminate\Support\Facades\Mail;

class AprovarFeriasAutomaticamente implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        // Recuperar todas as solicitações de férias em processo de aprovação com mais de 24 horas de inatividade
        
        
        $automacao = Automacao::where('tipo', 'ferias')
    ->where(function ($query) {
        $query->where('ultima_accao', '<', Carbon::now()->subHours(24))
              ->whereRaw('WEEKDAY(ultima_accao) NOT IN (5, 6)') // Ignora sábado (5) e domingo (6)
              ->orWhere(function ($subQuery) {
                  // Caso seja sábado ou domingo, ajusta o cálculo
                  $subQuery->whereRaw('WEEKDAY(ultima_accao) = 5') // Sábado
                           ->where('ultima_accao', '<', Carbon::now()->subHours(24)->subDays(1))
                           ->orWhereRaw('WEEKDAY(ultima_accao) = 6') // Domingo
                           ->where('ultima_accao', '<', Carbon::now()->subHours(24)->subDays(2));
              });
    })
    ->pluck('processo');

            
        $solicitacoes = Ferias::where('progress', '<', 80)
            ->whereIn('id', $automacao)
            ->get();

        foreach ($solicitacoes as $solicitacao) {
            $user = User::find($solicitacao->colaborador);
            $departamento = Departamento::find($user->meu->departamento);
            $progress = $solicitacao->progress;
            $status = $solicitacao->status;
            $responsavel = null;

            // Verifica o status e decide o próximo responsável e progresso
            if ($status == 'tecnico') {
                if ($departamento->chefe != 63) {
                    // Se tiver chefe, vai para o coordenador com progress = 40
                    $progress = 40;
                    $responsavel = User::find($departamento->coordenador);
                    $status = 'coordenador';
                } else {
                    // Se não tiver chefe, vai para o coordenador com progress = 60
                    $progress = 60;
                    $responsavel = User::find($departamento->coordenador);
                    $status = 'coordenador';
                }
            } elseif ($status == 'coordenador') {
                if ($departamento->chefe == 63 || $departamento->chefe == 94) {
                    // Passa para o diretor com progress = 60
                    $progress = 60;
                    $direccao = Direccao::find($user->meu->direccao);
                    $responsavel = $direccao ? User::find($direccao->director) : null;
                    $status = 'coordenador';
                } else {
                    // Caso contrário, vai para o chefe com progress = 40
                    $progress = 40;
                    $responsavel = User::find($departamento->chefe);
                    $status = 'chefe';
                }
            } elseif ($status == 'chefe') {
                // Passa para o diretor com progress = 60
                $progress = 60;
                $direccao = Direccao::find($user->meu->direccao);
                $responsavel = $direccao ? User::find($direccao->director) : null;
                $status = 'director';
            } elseif ($status == 'director') {
                // Aprovação final
                $progress = 80;
                $status = 'director';
            }

            // Atualizar progresso e status
            $solicitacao->update([
                'progress' => $progress,
                'status' => $status,
            ]);

            // Atualizar a automação com a nova data de última ação
            $automation = Automacao::where('processo', $solicitacao->id)
                ->where('tipo', 'ferias')
                ->first();

            if ($automation) {
                $automation->update(['ultima_accao' => Carbon::now()]);
            }

            // Enviar email ao próximo responsável ou ao técnico no caso de aprovação final
            if ($responsavel) {
                if($responsavel->email != 'kussi.bernardo@multitel.co.ao')
                {
                    $mensagem = 'A solicitação de férias do colaborador ' . $user->name . ' está aguardando sua aprovação.';
                Mail::to($responsavel->email)->send(new CorporateEmail([$mensagem]));

                }
                
            } else {
                $mensagem = 'Sua solicitação de férias foi aprovada automaticamente. Aproveite suas férias!';
                Mail::to($user->email)->send(new CorporateEmail([$mensagem]));
            }
        }
    }
}
