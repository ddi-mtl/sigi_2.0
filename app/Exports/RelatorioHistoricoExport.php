<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RelatorioHistoricoExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    private Collection $registos;

    public function __construct(Collection $registos)
    {
        $this->registos = $registos;
    }

    public function headings(): array
    {
        return ['Data reporte', 'Código', 'Área', 'Indicador', 'Unidade', 'Meta', 'Realizado',
            'Desvio favorável', 'Estado', 'Validação', 'Fonte / corte', 'Responsável', 'Validado por', 'Nota'];
    }

    public function collection()
    {
        return $this->registos->map(function ($r) {
            $ind = $r->indicador;
            $desvio = \App\Support\RelatorioCalculo::desvio($r->meta, $r->realizado, $ind->sentido);
            return [
                $r->data->format('Y-m-d'),
                $ind->codigo,
                optional($ind->area)->codigo,
                $ind->indicador,
                $ind->unidade,
                $r->meta,
                $r->realizado,
                $desvio,
                \App\Support\RelatorioCalculo::estado($r->meta, $r->realizado, $ind->sentido),
                \App\Models\RelatorioRegisto::ESTADOS[$r->estado] ?? $r->estado,
                $r->fonte,
                optional($r->responsavel)->name,
                optional($r->validador)->name,
                $r->nota,
            ];
        });
    }
}
