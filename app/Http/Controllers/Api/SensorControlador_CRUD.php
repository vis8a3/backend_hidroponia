<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sensores;

class SensorController extends Controller
{
    // 📌 Obtener todos los sensores
    public function index()
    {
        $sensores = Sensores::all();
        return response()->json($sensores, 200);
    }

    // 📌 Obtener un sensor por ID
    public function show($id)
    {
        $sensor = Sensores::find($id);

        if (!$sensor) {
            return response()->json(['message' => 'Sensor no encontrado'], 404);
        }

        return response()->json($sensor, 200);
    }

    // 📌 Crear un nuevo sensor
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'require|string|max:100',
            'tipo' => 'required|string|max:255',
            'valor_min' => 'nullable|numeric',
            'valor_max' => 'nullable|numeric',
            'ubicacion' => 'require|string|100',
        ]);

        $sensor = Sensores::create($request->all());

        return response()->json([
            'message' => 'Sensor creado exitosamente',
            'data' => $sensor
        ], 201);
    }

    // 📌 Actualizar un sensor
    public function update(Request $request, $id)
    {
        $sensor = Sensores::find($id);

        if (!$sensor) {
            return response()->json(['message' => 'Sensor no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'require|string|max:100',
            'tipo' => 'required|string|max:255',
            'valor_min' => 'nullable|numeric',
            'valor_max' => 'nullable|numeric',
            'ubicacion' => 'require|string|100',
        ]);

        $sensor->update($request->all());

        return response()->json([
            'message' => 'Sensor actualizado exitosamente',
            'data' => $sensor
        ], 200);
    }

    // 📌 Eliminar un sensor
    public function destroy($id)
    {
        $sensor = Sensores::find($id);

        if (!$sensor) {
            return response()->json(['message' => 'Sensor no encontrado'], 404);
        }

        $sensor->delete();

        return response()->json(['message' => 'Sensor eliminado correctamente'], 200);
    }
}
