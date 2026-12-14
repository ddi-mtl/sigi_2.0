<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referenciamento extends Model
{
    use HasFactory;
    protected $table='referenciamentos';

    protected $fillable = [
        'referencia',
        'descricao',
        'preco',
        'datasheet',
        'equipamento',
       
    ];
}

