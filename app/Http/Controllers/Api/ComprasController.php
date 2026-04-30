<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Carrito;
use App\Models\TipoPago;
use App\Models\Producto;

class ComprasController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function getByUsuario($usuario_id)
    {
        $compras = Compra::with('carrito.items.producto', 'tipoPago', 'carrito.estado')->whereHas('carrito', function ($query) use ($usuario_id) {
            $query->where('user_id', $usuario_id);
        })->get();
        return response()->json($compras);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $carrito = Carrito::with('items.producto')->where('id', $request->carrito_id)->first();

        if (!$carrito) {
            return response()->json(['message' => 'Carrito no encontrado'], 404);
        }else{
            $compra = Compra::create([
                'carrito_id' => $carrito->id,
                'tipo_pagos_id' => $request->tipo_pago_id,
                
            ]);

            $carrito->estado_id = 2; // Cambia el estado a "pagado"
            $carrito->items->each(function ($item) {
                $producto = Producto::find($item->producto_id);
                if ($producto) {
                    $producto->decrement('stock', $item->cantidad);
                }
            });
            $carrito->save();

            return response()->json($compra, 201);
        }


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
