<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioFecho extends Model
{
    protected $table = 'relatorio_fechos';

    protected $fillable = ['data', 'fechado_por', 'fechado_em', 'snapshot'];

    protected $casts = [
        'data' => 'date',
        'fechado_em' => 'datetime',
        'snapshot' => 'array',
    ];

    public function utilizador()
    {
        return $this->belongsTo(User::class, 'fechado_por');
    }
}
