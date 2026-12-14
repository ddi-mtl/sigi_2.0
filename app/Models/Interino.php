<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interino extends Model
{
    use HasFactory;
    protected $table='interinos';

    protected $fillable = [
        'interinado',
        'interino',
        'direccao',
        'departamento',
        'data_retorno',
        'cargo_interinado',
        'motivo_interinacao'
       
    ];
}