<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicador extends Model
{
    use HasFactory;
    protected $table='indicadors';

    protected $fillable = [
        'indicador',
        'ano',
        'departamento',
        'direccao',
        'status',
        'tipo'
        
    ];
}
