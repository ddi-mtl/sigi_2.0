<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viatura extends Model
{
    use HasFactory;
    protected $table='viaturas';

    protected $fillable = [
        'matricula',
        'marca',
        'modelo',
        'capacidade',
        'descricao',
        'status',
    ];
}
