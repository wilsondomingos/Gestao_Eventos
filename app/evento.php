<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class evento extends Model
{
    protected $fillable = [
        'data_aluguer','hora_aluguer','data_entrega',
        'hora_entrega','descricao','estado',
        'primeira_parcela','segunda_parcela','user_id',
        'pacote_id','cliente_id','tipo_id','endereco_id',
        'quantidade_de_crianca',
        'nome_contemplado',
        'tema_evento',
        'item_id'
    ];
}
