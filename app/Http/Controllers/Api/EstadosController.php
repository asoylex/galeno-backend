<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estado;

class EstadosController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estados = Estado::get();

        return response()->json($estados);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        Estado::create($validated);

        return response()->json(['message' => 'Estado creado exitosamente'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $estado = Estado::findOrFail($id);

        return response()->json($estado);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        $estado = Estado::findOrFail($id);
        $estado->update($validated);

        return response()->json(['message' => 'Estado actualizado exitosamente']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $estado = Estado::findOrFail($id);
        $estado->delete();

        return response()->json(['message' => 'Estado eliminado exitosamente']);
    }
}
