<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['carrito_id', 'tipo_pagos_id'])]
class Compra extends Model
{
    public function carrito()
    {
        return $this->belongsTo(Carrito::class);
    }


    public function tipoPago()
    {
        return $this->belongsTo(TipoPago::class, 'tipo_pagos_id');
    }
}
