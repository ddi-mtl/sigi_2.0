<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Automacao extends Model
{
    use HasFactory;
    protected $table='automacaos';

    protected $fillable = [
        'processo',
        'tipo',
        'ultima_accao',
    ];
}

