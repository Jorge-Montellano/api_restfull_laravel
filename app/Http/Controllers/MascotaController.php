<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          return response()->json(Mascota::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'especie' => 'required|max:50',
            'raza' => 'required|max:50',
            'edad' => 'required|integer|min:0',
            'peso' => 'required|numeric|min:0'
        ]);

        $mascota = Mascota::create([
            'nombre' => $request->nombre,
            'especie' => $request->especie,
            'raza' => $request->raza,
            'edad' => $request->edad,
            'peso' => $request->peso
        ]);

        return response()->json([
            'mensaje' => 'Mascota registrada correctamente',
            'mascota' => $mascota
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }

        return response()->json($mascota, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }

            $request->validate([
                'nombre' => 'required|max:100',
                'especie' => 'required|max:50',
                'raza' => 'required|max:50',
                'edad' => 'required|integer|min:0',
                'peso' => 'required|numeric|min:0'
            ]);


        $mascota->update([
            'nombre' => $request->nombre,
            'especie' => $request->especie,
            'raza' => $request->raza,
            'edad' => $request->edad,
            'peso' => $request->peso
        ]);

        return response()->json([
            'mensaje' => 'Mascota actualizada correctamente',
            'mascota' => $mascota
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mascota = Mascota::find($id);

        if (!$mascota) {
            return response()->json([
                'mensaje' => 'Mascota no encontrada'
            ], 404);
        }

        $mascota->delete();

        return response()->json([
            'mensaje' => 'Mascota eliminada correctamente'
        ], 200);
    }
}
