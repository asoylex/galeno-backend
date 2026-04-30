<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipoPago;

class TipoPagosController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipoPagos = TipoPago::get();
        return response()->json($tipoPagos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ]);

        TipoPago::create($validated);

        return response()->json(['message' => 'Tipo de pago creado exitosamente'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tipoPago = TipoPago::findOrFail($id);

        return response()->json($tipoPago);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $tipoPago = TipoPago::findOrFail($id);
        $tipoPago->update($validated);

        return response()->json(['message' => 'Tipo de pago actualizado exitosamente']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipoPago = TipoPago::findOrFail($id);
        $tipoPago->delete();

        return response()->json(['message' => 'Tipo de pago eliminado exitosamente']);
    }
}
