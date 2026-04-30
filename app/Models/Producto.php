<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['nombre', 'descripcion', 'precio', 'stock'])]
class Producto extends Model
{

    public function items()
    {
        return $this->belongsTo(Item::class);
    }

    

}
