<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indice extends Model
{
    use HasFactory;
    protected $table='indices';

    protected $fillable = [
        'indicador',
        'meta',
        'realizado',
        'desvio',
        'data',
        'status',
        
    ];
}

