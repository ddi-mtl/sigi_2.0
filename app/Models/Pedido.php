<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    protected $table='pedidos';

    protected $fillable = [
        'solicitante',
        'viatura',
        'partida',
        'chegada',
        'motorista',
        'tipo_pedido',
        'ano',
        'mes',
        'direccao',
        'departamento',
        'progress',
        'status',
    ];
}
