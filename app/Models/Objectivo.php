<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Objectivo extends Model
{
    use HasFactory;
    protected $table='objectivos';

    protected $fillable = [
        'trimestre',
        'direccao',
        'departamento',
        'estrategia',
        'objectivo',
        'estado',
        'padrao',
        'prazo',
        'indicador'
        
    ];
}



