<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ferias extends Model
{
    use HasFactory;
    protected $table='ferias';

    protected $fillable = [
        'colaborador',
        'ano',
        'inicio',
        'fim',
        'progress',
        'status',
        'motivo',
       
    ];
}

