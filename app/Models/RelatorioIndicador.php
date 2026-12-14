<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioIndicador extends Model
{
    protected $table = 'relatorio_indicadores';

    protected $fillable = [
        'codigo', 'area_id', 'indicador', 'periodo', 'unidade',
        'meta', 'sentido', 'observacao', 'ordem', 'activo',
    ];

    protected $casts = ['activo' => 'boolean', 'meta' => 'float'];

    public function area()
    {
        return $this->belongsTo(RelatorioArea::class, 'area_id');
    }

    public function registos()
    {
        return $this->hasMany(RelatorioRegisto::class, 'indicador_id');
    }
}
