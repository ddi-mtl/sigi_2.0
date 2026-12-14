<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solucao extends Model
{
    use HasFactory;
    protected $table='solucaos';

    protected $fillable = [
        'nome_contacto',
        'empresa',
        'email',
        'telefone',
        'tipo',
        'descricao',
        'status',
        'descricao_status',
        'hectares',
        'proforma',
        'gestor',
        'tempo_fidelizacao',
        'modalidade_suporte',
        
    ];
}
