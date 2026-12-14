<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reuniao extends Model
{
    use HasFactory;
    protected $table = 'reuniaos';

    protected $fillable = [
        'titulo',
        'objectivo',
        'mes',
        'ano',
        'departamento',
        'direccao',
        'data_inicio',
        'data_fim',
        'local',
        'nivel',
        'acta',
        'relatorio',
        'lista',
        'convidado',
        'anfitreao',
        'status',
        'code',

    ];

    public function participantes()
    {
        return $this->hasMany(Participante::class, 'reuniao', 'id');
    }
}
