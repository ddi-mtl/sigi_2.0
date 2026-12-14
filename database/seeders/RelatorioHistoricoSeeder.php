<?php

namespace Database\Seeders;

use App\Models\RelatorioAuditoria;
use App\Models\RelatorioIndicador;
use App\Models\RelatorioRegisto;
use Illuminate\Database\Seeder;

/**
 * Importa os valores da folha "13 Histórico" do Multitel_SIMCG.xlsx (fecho de 30/11/2026).
 * Correr DEPOIS do RelatorioSeeder:
 *
 *   php artisan db:seed --class=RelatorioHistoricoSeeder
 *
 * - Percentagens convertidas para pontos percentuais (0,9979 -> 99,79).
 * - Entram como "Por validar" (submetido), tal como estão no ficheiro, para o GGA validar.
 * - Se já existir registo para o mesmo indicador e data, não é alterado.
 */
class RelatorioHistoricoSeeder extends Seeder
{
    public function run()
    {
        // data, código, meta, realizado, fonte, nota
        $linhas = [
            ['2026-11-30', 'K01', 156000000, 71600000, 'CEO v9 / 30-11', 'Data de corte não indicada'],
            ['2026-11-30', 'K02', 49660000, 2020000, 'CEO v9 / 30-11', 'Confirmar definição e reconciliação'],
            ['2026-11-30', 'K03', 99.99, 99.79, 'CEO v9 / 30-11', 'Confirmar janela'],
            ['2026-11-30', 'K04', 2, 5.983333, 'CEO v9 / 30-11', 'Confirmar janela'],
            ['2026-11-30', 'K05', 70.0, 65.0, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K06', 125, 33, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K07', 13, 4, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K08', 4, 4, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K09', 99.99, 99.8, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K10', null, 365, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K18', null, 0.92, 'CEO v9 / 30-11', null],
            ['2026-11-30', 'K19', null, 18, 'CEO v9 / 30-11', null],
        ];

        $criados = 0;
        foreach ($linhas as [$data, $codigo, $meta, $realizado, $fonte, $nota]) {
            $ind = RelatorioIndicador::where('codigo', $codigo)->first();
            if (! $ind || RelatorioRegisto::where('indicador_id', $ind->id)->whereDate('data', $data)->exists()) {
                continue;
            }
            $reg = RelatorioRegisto::create([
                'data' => $data,
                'indicador_id' => $ind->id,
                'meta' => $meta,
                'realizado' => $realizado,
                'fonte' => $fonte,
                'nota' => $nota,
                'estado' => 'submetido',
                'submetido_em' => now(),
            ]);
            RelatorioAuditoria::registar('importar', 'registo', $reg->id, $data, null,
                $reg->paraAuditoria() + ['origem' => 'Multitel_SIMCG.xlsx / 13 Histórico']);
            $criados++;
        }

        $this->command?->info("{$criados} registo(s) importado(s) do Histórico.");
    }
}
