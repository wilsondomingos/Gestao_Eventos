<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class item extends Model
{

    protected $table = 'items';
    protected $fillable = [
        'nome_item','quantidade','imagem','preco_pacote'
    ];

    public function pacote(){
        return $this->belongsToMany(pacote::class,'pacote_items');
    }
}
