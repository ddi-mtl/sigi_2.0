<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reuniao_evidencia extends Model
{
    use HasFactory;
    protected $table='reuniao_evidencias';

    protected $fillable = [
        'titulo', 
        'tipo_anexo',
        'reuniao',
        'anexo',
        'elaborado',  
    ];
}

