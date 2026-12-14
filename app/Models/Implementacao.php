<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Implementacao extends Model
{
    use HasFactory;
    protected $table='implementacaos';

    protected $fillable = [
        'solucao',
        'item',
        'duracao',
        'total'
       
    ];
}
