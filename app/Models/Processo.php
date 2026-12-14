<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Processo extends Model
{
    use HasFactory;
    protected $table='processos';

    protected $fillable = [
        'anexo',
        'titulo',
        'direccao',
        'elaboracao',
        'verificacao',
        'aprovacao',
        'progress',
        'status',
        'revisao',
        'orientation'
    ];
}
