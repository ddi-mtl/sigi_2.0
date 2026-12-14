<?php

namespace App\Support;

use App\Models\RelatorioFecho;
use App\Models\RelatorioIndicador;
use App\Models\RelatorioRegisto;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Todos os cálculos do Dashboard ficam aqui, no servidor.
 * Os utilizadores só preenchem os valores de entrada; não há fórmulas que possam apagar.
 * Reproduz a lógica da folha "00 Dashboard" do Multitel_SIMCG.xlsx.
 */
class RelatorioCalculo
{
    /** Desvio favorável: positivo = melhor do que a meta, conforme o sentido. */
    public static function desvio(?float $meta, ?float $realizado, string $sentido): ?float
    {
        if ($meta === null || $realizado === null) {
            return null;
        }
        return $sentido === '<=' ? $meta - $realizado : $realizado - $meta;
    }

    public static function estado(?float $meta, ?float $realizado, string $sentido): string
    {
        if ($realizado === null) {
            return 'Sem dados';
        }
        if ($meta === null) {
            return 'Sem meta';
        }
        return self::desvio($meta, $realizado, $sentido) >= 0 ? 'Na meta' : 'Desvio';
    }

    /**
     * Linhas do dashboard para uma data.
     * Rascunhos não contam: só o que foi submetido (por validar), validado ou devolvido.
     */
    public static function linhas(string $data, bool $soValidados = false): Collection
    {
        $registos = RelatorioRegisto::whereDate('data', $data)
            ->where('estado', '!=', 'rascunho')
            ->when($soValidados, fn ($q) => $q->where('estado', 'validado'))
            ->get()
            ->keyBy('indicador_id');

        return RelatorioIndicador::with('area')
            ->where('activo', true)
            ->get()
            ->sortBy(fn ($i) => sprintf('%05d-%05d', optional($i->area)->ordem, $i->ordem))
            ->map(function ($ind) use ($registos) {
                $r = $registos->get($ind->id);
                $meta = $r && $r->meta !== null ? $r->meta : $ind->meta;
                $realizado = $r ? $r->realizado : null;

                return (object) [
                    'indicador_id' => $ind->id,
                    'codigo' => $ind->codigo,
                    'area' => optional($ind->area)->codigo,
                    'area_nome' => optional($ind->area)->nome,
                    'indicador' => $ind->indicador,
                    'periodo' => $ind->periodo,
                    'unidade' => $ind->unidade,
                    'sentido' => $ind->sentido,
                    'meta' => $meta,
                    'realizado' => $realizado,
                    'desvio' => self::desvio($meta, $realizado, $ind->sentido),
                    'estado' => self::estado($meta, $realizado, $ind->sentido),
                    'validacao' => $r ? (RelatorioRegisto::ESTADOS[$r->estado] ?? $r->estado) : 'Sem dados',
                    'registo_id' => $r ? $r->id : null,
                    'fonte' => $r ? $r->fonte : null,
                    'nota' => $r ? $r->nota : null,
                ];
            })
            ->values();
    }

    /** Linhas de um dia fechado (congeladas) ou calculadas na hora. */
    public static function linhasDoDia(string $data, bool $soValidados = false): Collection
    {
        $fecho = RelatorioFecho::whereDate('data', $data)->first();
        if ($fecho && is_array($fecho->snapshot) && ! $soValidados) {
            return collect($fecho->snapshot)->map(fn ($l) => (object) $l);
        }
        return self::linhas($data, $soValidados);
    }

    public static function resumo(Collection $linhas): array
    {
        $total = $linhas->count();
        $comDados = $linhas->whereNotIn('estado', ['Sem dados'])->count();
        $avaliaveis = $linhas->whereIn('estado', ['Na meta', 'Desvio'])->count();
        $naMeta = $linhas->where('estado', 'Na meta')->count();

        return [
            'total' => $total,
            'com_dados' => $comDados,
            'em_falta' => $total - $comDados,
            'na_meta' => $naMeta,
            'desvio' => $linhas->where('estado', 'Desvio')->count(),
            'validados' => $linhas->where('validacao', 'Validado')->count(),
            'por_validar' => $linhas->where('validacao', 'Por validar')->count(),
            'devolvidos' => $linhas->where('validacao', 'Devolvido')->count(),
            'pct_meta' => $avaliaveis ? round($naMeta / $avaliaveis * 100) : null,
            'pct_reporte' => $total ? round($comDados / $total * 100) : null,
        ];
    }

    /** % na meta por área, para o gráfico. */
    public static function porArea(Collection $linhas): Collection
    {
        return $linhas->groupBy('area')->map(function ($g, $area) {
            $aval = $g->whereIn('estado', ['Na meta', 'Desvio'])->count();
            return [
                'area' => $area,
                'total' => $g->count(),
                'reportados' => $g->where('estado', '!=', 'Sem dados')->count(),
                'na_meta' => $g->where('estado', 'Na meta')->count(),
                'desvio' => $g->where('estado', 'Desvio')->count(),
                'pct_meta' => $aval ? round($g->where('estado', 'Na meta')->count() / $aval * 100) : null,
            ];
        })->values();
    }

    /** Formata um valor conforme a unidade (pt-AO: 1 234 567,89). */
    public static function fmt($valor, ?string $unidade = null): string
    {
        if ($valor === null || $valor === '') {
            return '—';
        }
        $valor = (float) $valor;
        $casas = in_array($unidade, ['%', 'h'], true) ? 2 : (abs($valor - round($valor)) > 0.00001 ? 2 : 0);
        $txt = number_format($valor, $casas, ',', ' ');
        if ($unidade === '%') {
            return $txt . ' %';
        }
        return $unidade && $unidade !== 'nº' ? $txt . ' ' . $unidade : $txt;
    }

    /** Aceita "1 234,5", "1.234,5" ou "1234.5" e devolve float (ou null se vazio). */
    public static function numero($texto): ?float
    {
        if ($texto === null) {
            return null;
        }
        $t = trim(str_replace(["\u{00A0}", ' ', 'Kz', '%'], '', (string) $texto));
        if ($t === '') {
            return null;
        }
        if (str_contains($t, ',')) {
            $t = str_replace('.', '', $t);   // pontos de milhar
            $t = str_replace(',', '.', $t);  // vírgula decimal
        } elseif (substr_count($t, '.') > 1) {
            $t = str_replace('.', '', $t);   // 1.234.567
        }
        return is_numeric($t) ? (float) $t : null;
    }

    public static function dataValida(?string $data): string
    {
        try {
            return $data ? Carbon::parse($data)->toDateString() : now()->toDateString();
        } catch (\Throwable $e) {
            return now()->toDateString();
        }
    }
}
