<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class endereco extends Model
{
    protected $fillable = [
        'casa_evento','bairro_evento','cidade_evento'
    ];
}
