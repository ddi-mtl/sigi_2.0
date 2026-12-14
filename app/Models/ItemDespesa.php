<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemDespesa extends Model
{
    use HasFactory;
    public $guarded = [];

    public function Despesa()
    {
        return $this->belongsTo(Despesa::class);
    }
}
