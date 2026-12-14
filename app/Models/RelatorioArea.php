<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioArea extends Model
{
    protected $table = 'relatorio_areas';

    protected $fillable = ['codigo', 'nome', 'direccao_id', 'departamento_id', 'ordem', 'activo'];

    protected $casts = ['activo' => 'boolean'];

    public function indicadores()
    {
        return $this->hasMany(RelatorioIndicador::class, 'area_id')->orderBy('ordem');
    }

    public function membros()
    {
        return $this->hasMany(RelatorioMembro::class, 'area_id');
    }

    public function direccao()
    {
        return $this->belongsTo(Direccao::class, 'direccao_id');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }
}
