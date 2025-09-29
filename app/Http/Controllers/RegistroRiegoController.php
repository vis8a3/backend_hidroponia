<?php

namespace App\Http\Controllers;

use App\Models\RegistroRiego;
use Illuminate\Http\Request;

class RegistroRiegoController extends Controller
{
    public function index()
    {
        return RegistroRiego::with('cultivo')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cultivo_id' => 'required|exists:cultivos,id',
            'fecha_hora' => 'required|date',
            'tipo' => 'required|string',
            'duracion' => 'required|numeric',
            'cantidad_agua' => 'required|numeric',
        ]);

        $registro = RegistroRiego::create($data);
        return response()->json($registro->load('cultivo'), 201);
    }

    public function update(Request $request, $id)
    {
        $registro = RegistroRiego::findOrFail($id);

        $data = $request->validate([
            'fecha_hora' => 'sometimes|date',
            'tipo' => 'sometimes|string',
            'duracion' => 'sometimes|numeric',
            'cantidad_agua' => 'sometimes|numeric',
        ]);

        $registro->update($data);
        return response()->json($registro->load('cultivo'));
    }

    public function destroy($id)
    {
        $registro = RegistroRiego::findOrFail($id);
        $registro->delete();
        return response()->json(['message' => 'Registro eliminado.']);
    }
}

