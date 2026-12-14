<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revisao extends Model
{
    use HasFactory;
    protected $table='revisaos';

    protected $fillable = [
        'colaborador',
        'trimestre',
        'comportamento',
        'objectivo',
        'media',
        'motivo',
        
    ];
}

