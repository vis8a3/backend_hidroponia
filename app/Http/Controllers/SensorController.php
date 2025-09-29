<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Sensor::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'temperatura_dht' => 'required|numeric|min:-50|max:100',
            'humedad_dht' => 'required|numeric|min:0|max:100',
            'temperatura_ds18b20' => 'required|numeric|min:-50|max:125',
            'ph' => 'required|numeric|min:0|max:14',
        ]);

        Log::info("Datos recividos:", $request->all());

        $sensor = Sensor::create($request->all());
        return response()->json($sensor, 201);
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sensor = Sensor::find($id);
        if (!$sensor) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }
        return response()->json($sensor, 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'temperatura_dht' => 'required|numeric|min:-50|max:100',
            'humedad_dht' => 'required|numeric|min:0|max:100',
            'temperatura_ds18b20' => 'required|numeric|min:-50|max:125',
            'ph' => 'required|numeric|min:0|max:14',
        ]);

        $sensor = Sensor::find($id);
        if (!$sensor) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $sensor->update($request->all());
        return response()->json($sensor, 200);
    }

    public function destroy($id)
    {
        $sensor = Sensor::find($id);
        if (!$sensor) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $sensor->delete();
        return response()->json(['message' => 'Registro eliminado'], 200);
    }
}
