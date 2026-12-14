<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
    use HasFactory;
    protected $table = 'salas';
    protected $fillable = [
        'codigo',
        'descricao',
        'localizacao',
        'capacidade',
        'status',
    ];

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'sala', 'id');
    }
}
