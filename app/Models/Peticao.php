<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peticao extends Model
{
    use HasFactory;
    protected $table='peticaos';
    protected $fillable = [
        'solicitante',
        'peticao',
        'descricao',
        'tipo',
        'nivel',
        'area',
        'mes',
        'ano',
        'direccao',
        'departamento',
        'responsavel',
        'director',
        'cto',
        'ceo',
        'progress',
        'status',
        'actual',
        'data_up',  
    ];
}
