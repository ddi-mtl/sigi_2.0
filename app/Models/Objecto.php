<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Objecto extends Model
{
    use HasFactory;
    protected $table='objectos';

    protected $fillable = [
        'colaborador',
        'objectivo',
        'trimestre',
        'nota',
        
    ];
}

