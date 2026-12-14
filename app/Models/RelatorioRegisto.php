<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioRegisto extends Model
{
    protected $table = 'relatorio_registos';

    protected $fillable = [
        'data', 'indicador_id', 'meta', 'realizado', 'fonte', 'nota',
        'evidencia', 'evidencia_nome', 'estado', 'responsavel_id', 'submetido_em',
        'validado_por', 'validado_em', 'comentario_validacao',
    ];

    protected $casts = [
        'data' => 'date',
        'meta' => 'float',
        'realizado' => 'float',
        'submetido_em' => 'datetime',
        'validado_em' => 'datetime',
    ];

    public const ESTADOS = [
        'rascunho' => 'Rascunho',
        'submetido' => 'Por validar',
        'validado' => 'Validado',
        'devolvido' => 'Devolvido',
    ];

    public function indicador()
    {
        return $this->belongsTo(RelatorioIndicador::class, 'indicador_id');
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function validador()
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    /** Pode ainda ser alterado pelo responsável? */
    public function editavel(): bool
    {
        return in_array($this->estado, ['rascunho', 'devolvido', 'submetido'], true);
    }

    /** Campos que entram no histórico de alterações. */
    public function paraAuditoria(): array
    {
        return [
            'meta' => $this->meta,
            'realizado' => $this->realizado,
            'fonte' => $this->fonte,
            'nota' => $this->nota,
            'evidencia' => $this->evidencia_nome,
            'estado' => $this->estado,
            'comentario_validacao' => $this->comentario_validacao,
        ];
    }
}
