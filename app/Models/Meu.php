<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meu extends Model
{
    use HasFactory;
    protected $table='meus';

    protected $fillable = [
        'colaborador',
        'departamento',
        'direccao',
        'funcao',
        
    ];
}

