<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RelatorioFolhaLinha extends Model
{
    use SoftDeletes;

    protected $table = 'relatorio_folha_linhas';

    protected $fillable = ['folha', 'data', 'valores', 'criado_por', 'actualizado_por'];

    protected $casts = [
        'data' => 'date',
        'valores' => 'array',
    ];

    /** Guarda acentos legíveis no JSON (permite pesquisar "Concluído"). */
    protected function asJson($value)
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }
}
