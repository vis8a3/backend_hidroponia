<?php

namespace App\Http\Controllers;

use App\Models\ProgramacionRiego;
use Illuminate\Http\Request;

class ProgramacionRiegoController extends Controller
{
    public function index()
    {
        return ProgramacionRiego::with('cultivo')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cultivo_id' => 'required|exists:cultivos,id',
            'fecha_programacion' => 'sometimes|date',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i',
            'duracion' => 'required|numeric',
            'activo' => 'required|boolean'
        ]);

        $programacion = ProgramacionRiego::create($data);
        return response()->json($programacion->load('cultivo'), 201);
    }

    public function update(Request $request, $id)
    {
        $programacion = ProgramacionRiego::findOrFail($id);

        $data = $request->validate([
            'fecha_programacion' =>'sometimes|date',
            'hora_inicio' => 'sometimes|date_format:H:i',
            'hora_fin' => 'sometimes|date_format:H:i',
            'duracion' => 'sometimes|numeric',
            'activo' => 'sometimes|boolean'
        ]);

        $programacion->update($data);
        return response()->json($programacion->load('cultivo'));
    }

    public function destroy($id)
    {
        $programacion = ProgramacionRiego::findOrFail($id);
        $programacion->delete();
        return response()->json(['message' => 'Programación eliminada.']);
    }
}
