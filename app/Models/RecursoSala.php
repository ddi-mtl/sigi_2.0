<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursoSala extends Model
{
    use HasFactory;
    protected $table = 'recurso_salas';
    protected $fillable = [
        'sala',
        'recurso',
    ];
}
