<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equip extends Model
{
    use HasFactory;
    protected $table='equips';

    protected $fillable = [
        'solucao',
        'equipamento',
        'unidade',
        'margem_lucro',
        'descricao'
    ];
}

