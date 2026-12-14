<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatorioMembro extends Model
{
    protected $table = 'relatorio_membros';

    protected $fillable = ['user_id', 'area_id', 'papel'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function area()
    {
        return $this->belongsTo(RelatorioArea::class, 'area_id');
    }
}
