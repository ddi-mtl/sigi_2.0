<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remanescente extends Model
{
    use HasFactory;
    protected $table='remanescentes';

    protected $fillable = [
        'colaborador',
        'ano',
        'dias',
        'horas',  
    ];
}
