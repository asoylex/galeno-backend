<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['nombre', 'descripcion'])]
class TipoPago extends Model
{
    public function compras()
    {
        return $this->hasMany(Compra::class, 'tipo_pagos_id');
    }
}
