<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recibo extends Model
{
    protected $table='recibos';

    protected $fillable = [
        'colaborador',
        'recibo',
        'ano',
        'mes',
        'status'
    ];

    public function month()
{
    return $this->belongsTo(Meses::class, 'mes');
}
}
