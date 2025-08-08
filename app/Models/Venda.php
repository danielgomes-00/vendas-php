<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $fillable = ['carro_id', 'quantidade', 'preco_unitario', 'preco_total'];

    public function carro()
    {
        return $this->belongsTo(Carro::class);
    }
}
