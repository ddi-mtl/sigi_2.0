<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etinerario extends Model
{
    use HasFactory;
    protected $table='etinerarios';

    protected $fillable = [
        'pedido',
        'rota',
        'descricao',
        'status',
    ];
}
