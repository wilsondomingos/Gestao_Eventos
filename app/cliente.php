<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class cliente extends Model
{
    protected $fillable = [
        'nome_cliente',
        'email_cliente',
        'telefone_cliente',
        'bi_cliente',
        'endereco_cliente_id',

        'nacionalidade_cliente',
        'estado_civil_cliente',
        'Profissao_cliente'
    ];
}
