<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class endereco_cliente extends Model
{
    protected $fillable = [
        'casa_cliente','bairro_cliente','cidade_cliente','provincia_id','rua_cliente'
    ];
}
