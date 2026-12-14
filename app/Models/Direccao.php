<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Direccao extends Model
{
    use HasFactory;
    protected $table='direccaos';

    protected $fillable = [
        'direccao',
        'sigla',
        'enquadramento',
        'director',
        'avatar'
    ];
}

