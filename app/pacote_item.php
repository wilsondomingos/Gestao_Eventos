<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class pacote_item extends Model
{
    protected $table = "pacote_items";
    protected $fillable = [
        'item_id',  'pacote_id'
    ];
}
