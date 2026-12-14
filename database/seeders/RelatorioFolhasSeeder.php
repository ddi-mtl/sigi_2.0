<?php

namespace Database\Seeders;

use App\Models\RelatorioAuditoria;
use App\Models\RelatorioFolhaLinha;
use App\Support\RelatorioFolhas;
use Illuminate\Database\Seeder;

/**
 * Importa as linhas com dados das folhas operacionais do Multitel_SIMCG.xlsx:
 * 05 Méritos (8), 11 Decisões DG (6) e 12 Reconciliação (4).
 * As outras folhas operacionais (DOM NOC, DMN, DAF, DCH, DSQ, Logística,
 * Projectos, Assessores) estão vazias no ficheiro.
 *
 *   php artisan db:seed --class=RelatorioFolhasSeeder
 *
 * Pode correr mais de uma vez: não repete linhas com a mesma referência/ID.
 */
class RelatorioFolhasSeeder extends Seeder
{
    public function run()
    {
        $dados = [
            'meritos' => ['chave' => 'referencia', 'linhas' => [
                ['referencia' => 'MC-71', 'data_entrada' => null, 'area' => 'Projectos', 'objecto' => 'Centro IDA', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Conclusão obras', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'MC-32', 'data_entrada' => null, 'area' => 'DOM', 'objecto' => 'Baterias', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Energia POP', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'MC-72', 'data_entrada' => null, 'area' => 'DOM', 'objecto' => 'A clarificar', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Operação', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'MC-74', 'data_entrada' => null, 'area' => 'DOM', 'objecto' => 'A clarificar', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Operação', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'MC-78', 'data_entrada' => null, 'area' => 'DOM', 'objecto' => 'A clarificar', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Operação', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'MC-79', 'data_entrada' => null, 'area' => 'DOM', 'objecto' => 'A clarificar', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Operação', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'TagoIO', 'data_entrada' => null, 'area' => 'DDI', 'objecto' => 'Serviço TagoIO', 'valor' => 98, 'moeda' => 'USD', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Dashboards', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
                ['referencia' => 'Exames', 'data_entrada' => null, 'area' => 'DCH', 'objecto' => '32 exames', 'valor' => null, 'moeda' => 'Kz', 'estado' => 'Por confirmar', 'criticidade' => 'Alta', 'dependencia' => 'Medicina trabalho', 'prazo' => null, 'responsavel' => 'DAF', 'comprovativo' => null],
            ]],
            'decisoes-dg' => ['chave' => 'id', 'linhas' => [
                ['id' => 'DG-01', 'data' => '2026-11-30', 'instrucao' => 'Fecho programa 90 dias', 'responsavel' => 'Todas áreas', 'prazo_original' => '2026-12-04', 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
                ['id' => 'DG-02', 'data' => '2026-11-30', 'instrucao' => 'Fecho Novembro DNS', 'responsavel' => 'Titulares processos', 'prazo_original' => '2026-12-07', 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
                ['id' => 'DG-03', 'data' => '2026-11-30', 'instrucao' => 'Plano semanal caixa', 'responsavel' => 'DAF', 'prazo_original' => null, 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
                ['id' => 'DG-04', 'data' => '2026-11-30', 'instrucao' => 'Priorizar pagamentos críticos', 'responsavel' => 'DAF / DG', 'prazo_original' => null, 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
                ['id' => 'DG-05', 'data' => '2026-11-30', 'instrucao' => 'Fixar KPI único MRR', 'responsavel' => 'DMN / DAF', 'prazo_original' => null, 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
                ['id' => 'DG-06', 'data' => '2026-11-30', 'instrucao' => 'Decidir energia POP e MPLS', 'responsavel' => 'DOM / CTO / DG', 'prazo_original' => null, 'prazo_revisto' => null, 'estado' => 'Por aprovar', 'evidencia' => null, 'nota' => 'Parecer CEO v9'],
            ]],
            'reconciliacao' => ['chave' => 'id', 'linhas' => [
                ['data' => '2026-11-30', 'id' => 'R01', 'processo' => 'MRR Novembro', 'fonte_a' => 'Gestores', 'valor_a' => 226230, 'fonte_b' => 'B2B', 'valor_b' => 511395.5, 'estado' => 'Aberto', 'responsavel' => 'DMN', 'prazo' => null, 'evidencia' => 'CEO v9; B2B+B2C 761475,50'],
                ['data' => '2026-11-30', 'id' => 'R02', 'processo' => 'Meta recebimentos', 'fonte_a' => 'DAF', 'valor_a' => 156000000, 'fonte_b' => 'DNS', 'valor_b' => 169700000, 'estado' => 'Aberto', 'responsavel' => 'DAF / DMN', 'prazo' => null, 'evidencia' => 'CEO v9'],
                ['data' => '2026-11-30', 'id' => 'R03', 'processo' => 'Pagamento pessoal', 'fonte_a' => 'Quadro 4.1', 'valor_a' => 50460000, 'fonte_b' => 'Quadro 4.2', 'valor_b' => 40460000, 'estado' => 'Aberto', 'responsavel' => 'DAF', 'prazo' => null, 'evidencia' => 'Rubricas a confirmar'],
                ['data' => '2026-11-30', 'id' => 'R04', 'processo' => 'TMRA I&M', 'fonte_a' => 'Desvio reportado', 'valor_a' => -244.66, 'fonte_b' => 'Desvio calculado', 'valor_b' => -241.66, 'estado' => 'Aberto', 'responsavel' => 'DOM', 'prazo' => null, 'evidencia' => 'CEO v9'],
            ]],
        ];

        $criadas = 0;
        foreach ($dados as $slug => $info) {
            $folha = RelatorioFolhas::folha($slug);
            foreach ($info['linhas'] as $valores) {
                $chave = $valores[$info['chave']] ?? null;
                $existe = RelatorioFolhaLinha::withTrashed()->where('folha', $slug)->get()
                    ->contains(fn ($l) => ($l->valores[$info['chave']] ?? null) === $chave);
                if ($existe) {
                    continue;
                }
                $valores = RelatorioFolhas::calcular($slug, $valores);
                $linha = RelatorioFolhaLinha::create([
                    'folha' => $slug,
                    'data' => $valores[$folha['chave_data']] ?? null,
                    'valores' => $valores,
                ]);
                RelatorioAuditoria::registar('importar', 'folha:' . $slug, $linha->id, $linha->data, null, $valores);
                $criadas++;
            }
        }

        $this->command?->info("{$criadas} linha(s) importada(s) das folhas Méritos, Decisões DG e Reconciliação.");
    }
}
