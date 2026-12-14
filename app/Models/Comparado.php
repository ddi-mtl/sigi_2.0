<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comparado extends Model
{
    use HasFactory;
    protected $fillable = [
        'requerido',
        'factura_proforma',
        'status', 
    ];
}
