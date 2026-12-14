<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agregado extends Model
{
    use HasFactory;
    protected $table='agregados';

    protected $fillable = [
        'colaborador',
        'agregado',
        'idade',
        'grau',
        'anexo',
        'status',
    ];
}
