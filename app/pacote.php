<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class pacote extends Model
{

    protected $table = 'pacotes';

    protected $fillable = [
        'nome_pacote', 'preco_pacote'
    ];

     public function item(){
        return $this->belongsToMany(item::class,'pacote_items');
    }
}
