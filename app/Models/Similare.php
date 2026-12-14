<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Similare extends Model
{
    use HasFactory;
    protected $fillable = [
        'demanda',
        'factura_proforma',
        'status', 
    ];
}
