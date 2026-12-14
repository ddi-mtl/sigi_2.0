<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Despesa extends Model
{

    use HasFactory;
    public $guarded = [];


    public function itens()
    {
        return $this->hasMany(ItemDespesa::class);
    }
}
