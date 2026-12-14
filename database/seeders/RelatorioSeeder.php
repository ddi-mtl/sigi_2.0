<?php

namespace Database\Seeders;

use App\Models\Departamento;
use App\Models\Direccao;
use App\Models\RelatorioArea;
use App\Models\RelatorioIndicador;
use Illuminate\Database\Seeder;

/**
 * Carrega as áreas e os 22 indicadores da folha "14 Configuração" do
 * ficheiro Multitel_SIMCG.xlsx. Pode ser corrido mais de uma vez:
 * actualiza pelo código e não apaga nada.
 *
 *   php artisan db:seed --class=RelatorioSeeder
 *
 * Percentagens ficam guardadas em pontos percentuais (99,99 e não 0,9999).
 */
class RelatorioSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            // codigo, nome, sigla de direcção a ligar, sigla de departamento a ligar
            ['DG', 'Direcção-Geral', null, null],
            ['DAF', 'Direcção Administrativa e Financeira', 'DAF', null],
            ['DMN', 'DMN (Comercial / Negócio)', null, null],
            ['DOM', 'Direcção de Operações Técnicas', 'DOM', null],
            ['DDI', 'Direcção Desenho e Inovação', 'DDI', null],
            ['DCH', 'Capital Humano', null, 'DCH'],
            ['DSQ', 'Sistemas e Qualidade', null, null],
            ['LOG', 'Logística', null, null],
            ['CTO', 'Direcção Geral CTO', 'CTO', null],
            ['ASS', 'Assessores', null, null],
            ['PRJ', 'Projectos', null, null],
            ['GGA', 'Gabinete Geral de Apoio', null, 'GGA'],
        ];

        $mapa = [];
        foreach ($areas as $i => [$codigo, $nome, $dirSigla, $depSigla]) {
            $direccaoId = $dirSigla ? optional(Direccao::where('sigla', $dirSigla)->first())->id : null;
            $departamentoId = $depSigla ? optional(Departamento::where('sigla', $depSigla)->first())->id : null;

            $area = RelatorioArea::firstOrCreate(['codigo' => $codigo], [
                'nome' => $nome,
                'direccao_id' => $direccaoId,
                'departamento_id' => $departamentoId,
                'ordem' => $i + 1,
                'activo' => true,
            ]);
            $mapa[$codigo] = $area->id;
        }

        $indicadores = [
            ['K01', 'DAF', 'Recebimentos', 'Mês', 'Kz', 156000000, '>=', 'Data de corte não indicada'],
            ['K02', 'DMN', 'Novo MRR trimestre', 'Trimestre', 'Kz/mês', 49660000, '>=', 'Confirmar definição e reconciliação'],
            ['K03', 'DOM', 'Disponibilidade global', 'Período reportado', '%', 99.99, '>=', 'Confirmar janela'],
            ['K04', 'DOM', 'TMRA NOC', 'Período reportado', 'h', 2, '<=', 'Confirmar janela'],
            ['K05', 'DDI', 'Cumprimento semanal', 'Semana', '%', 70, '>=', null],
            ['K06', 'DCH', 'Formação semanal', 'Semana', 'h', 125, '>=', null],
            ['K07', 'DSQ', 'Processos com redução custos', 'Trimestre', 'nº', 13, '>=', null],
            ['K08', 'DSQ', 'Reuniões', 'Trimestre', 'nº', 4, '>=', null],
            ['K09', 'DOM', 'Disponibilidade acesso', 'Período reportado', '%', 99.99, '>=', null],
            ['K10', 'DOM', 'Clientes afectados', 'Período reportado', 'nº', null, '<=', null],
            ['K11', 'DAF', 'Facturação', 'Dia', 'Kz', null, '>=', null],
            ['K12', 'DAF', 'Pagamentos', 'Dia', 'Kz', null, '<=', null],
            ['K13', 'DAF', 'Saldo disponível', 'Dia', 'Kz', null, '>=', null],
            ['K14', 'DMN', 'Churn', 'Mês', '%', null, '<=', null],
            ['K15', 'DOM', 'Tickets pendentes', 'Dia', 'nº', null, '<=', null],
            ['K16', 'LOG', 'Stock crítico em ruptura', 'Dia', 'nº', 0, '<=', 'Proposta'],
            ['K17', 'CTO', 'Cobertura CMDB', 'Semana', '%', null, '>=', null],
            ['K18', 'DCH', 'Absentismo', 'Semana', '%', null, '<=', null],
            ['K19', 'DSQ', 'Riscos altos ou muito altos', 'Semana', 'nº', null, '<=', null],
            ['K20', 'DMN', 'Novo MRR mensal', 'Mês', 'Kz/mês', null, '>=', 'Valores contraditórios no parecer'],
            ['K21', 'ASS', 'Resultados financeiros', 'Semana', 'Kz', null, '>=', null],
            ['K22', 'GGA', 'Reportes em falta', 'Dia', 'nº', 0, '<=', 'Proposta'],
        ];

        foreach ($indicadores as $i => [$codigo, $area, $nome, $periodo, $unidade, $meta, $sentido, $obs]) {
            RelatorioIndicador::firstOrCreate(['codigo' => $codigo], [
                'area_id' => $mapa[$area],
                'indicador' => $nome,
                'periodo' => $periodo,
                'unidade' => $unidade,
                'meta' => $meta,
                'sentido' => $sentido,
                'observacao' => $obs,
                'ordem' => $i + 1,
                'activo' => true,
            ]);
        }
    }
}
