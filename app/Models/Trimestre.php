<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trimestre extends Model
{
    use HasFactory;
    protected $table='trimestres';

    protected $fillable = [
        'ano',
        'trimestre',
        'status',
        'supervisor',
        'comportamento',
        'objectivo',
        'inicio',
        'fim',
        'missao',
        'visao',
        'valores',
        'orientacao',
        'configuracao',
        'introducao',
    ];
}
