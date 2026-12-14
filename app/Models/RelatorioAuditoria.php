<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioAuditoria extends Model
{
    protected $table = 'relatorio_auditoria';

    public $timestamps = false;

    protected $fillable = ['user_id', 'accao', 'entidade', 'entidade_id', 'data_ref', 'antes', 'depois', 'ip', 'created_at'];

    protected $casts = [
        'antes' => 'array',
        'depois' => 'array',
        'data_ref' => 'date',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Regista uma acção. Nunca altera linhas antigas. */
    public static function registar(string $accao, string $entidade, $entidadeId = null, $dataRef = null, $antes = null, $depois = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'accao' => $accao,
            'entidade' => $entidade,
            'entidade_id' => $entidadeId,
            'data_ref' => $dataRef,
            'antes' => $antes,
            'depois' => $depois,
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
