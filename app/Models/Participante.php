<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participante extends Model
{
    use HasFactory;
    protected $table = 'participantes';

    protected $fillable = [
        'participante',
        'reuniao',
        'local',
        'status',

    ];
    public function reuniao()
    {
        return $this->belongsTo(Reuniao::class, 'reuniao', 'id');
    }
}
