<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = ['nome', 'email', 'telefone'];

    public function carros()
    {
        return $this->belongsToMany(Carro::class, 'carro_cliente')
                    ->withPivot('quantidade', 'preco_unitario', 'preco_total', 'data_venda')
                    ->withTimestamps();
    }
}
