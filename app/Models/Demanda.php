<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demanda extends Model
{
    use HasFactory;
    protected $fillable = [
        'peticao',
        'designacao',
        'grupo',
        'preco_unitario',
        'quantidade',
        'justificacao',
        'fornecedor',
        'nif_fornecedor',
        'factura_proforma',
        'fundamentacao',
        'status',  
    ];
}
