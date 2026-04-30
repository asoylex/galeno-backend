<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carrito;
use App\Models\Item;
use App\Models\Producto;

class CarritosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carritos = Carrito::get();
        return response()->json($carritos);
    }


    public function getByUsuario($usuario_id)
    {
        $carritos = Carrito::with('items.producto', 'estado')->where('user_id', $usuario_id,)->where('estado_id', 1)->first();
        return response()->json($carritos);
    }

    //1 en proceso, 2 pagado
    public function addProductToCarrito($user_id, $producto_id)
    {
        $existingCarrito = Carrito::with('items.producto')->where('user_id', $user_id)->whereHas('estado', function ($query) {
            $query->where('id', 1);
        })->first();

        if (!$existingCarrito) {
            $existingCarrito = Carrito::create([
                'user_id' => $user_id,
                'estado_id' => 1, // Asumiendo que el estado "pendiente" tiene ID 1
            ]);

            $existingCarrito->items()->create([
                'producto_id' => $producto_id,
                'cantidad' => 1,
            ]);
        }else{
            $item = $existingCarrito->items()->where('producto_id', $producto_id)->first();

            if ($item) {
                $item->increment('cantidad');
                //$item->producto->decrement('stock');
            } else {
                $existingCarrito->items()->create([
                    'producto_id' => $producto_id,
                    'cantidad' => 1,
                ]);
            }




        }
        return response()->json($existingCarrito->items());
    }



    public function removeCarritoItem($user_id, $producto_id)
    {

        $existingCarrito = Carrito::with('items.producto')->where('user_id', $user_id)->whereHas('estado', function ($query) {
            $query->where('id', 1);
        })->first();

        if ($existingCarrito) {
            $item = $existingCarrito->items()->where('producto_id', $producto_id)->first();
            if ($item) {
                if ($item->cantidad > 1) {
                    $item->decrement('cantidad');
                    //$item->producto->increment('stock');
                } else {
                    
                    $item->delete();

                }
            }


        }

        return response()->json($existingCarrito->items());
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
