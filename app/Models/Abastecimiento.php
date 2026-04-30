<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['producto_id', 'cantidad'])]
class Abastecimiento extends Model
{



    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
    
}
