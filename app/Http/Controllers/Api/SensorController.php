<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sensores;
use App\Models\Lectura;
use App\Models\Alerta;
use Illuminate\Support\Facades\Storage;

class SensorController extends Controller
{
    // 1️⃣ Obtener todos los sensores con sus lecturas
    public function index()
    {
        $sensores = Sensores::with('lecturas')->get()->map(function($s) {
            $s->imagen_url = $s->imagen_path ? asset('storage/sensores/' . basename($s->imagen_path)) : null;
            return $s;
        });

        return response()->json($sensores, 200);
    }

    // 2️⃣ Obtener lecturas de un tipo de sensor específico
    public function show($tipo)
    {
        $sensores = Sensores::where('tipo', $tipo)->with('lecturas')->get();

        if ($sensores->isEmpty()) {
            return response()->json(['message' => 'No hay datos para este tipo de sensor'], 404);
        }

        $sensores = $sensores->map(function($s) {
            $s->imagen_url = $s->imagen_path ? asset('storage/sensores/' . basename($s->imagen_path)) : null;
            return $s;
        });

        return response()->json($sensores, 200);
    }

    // 3️⃣ Crear un nuevo sensor (con opción de imagen)
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100',
            'tipo'        => 'required|string|max:255',
            'valor_min'   => 'nullable|numeric',
            'valor_max'   => 'nullable|numeric',
            'ubicacion'   => 'required|string|max:100',
            'estado'      => 'nullable|boolean',
            'imagen'      => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nombre','tipo','valor_min','valor_max','ubicacion','estado']);

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('sensores', 'public');
            $data['imagen_path'] = $path;
        }

        $sensor = Sensores::create($data);
        $sensor->imagen_url = $sensor->imagen_path ? Storage::url($sensor->imagen_path) : null;

        return response()->json([
            'message' => 'Sensor creado exitosamente',
            'data'    => $sensor
        ], 201);
    }

    // 4️⃣ Actualizar un sensor (y su imagen)
    public function update(Request $request, $id)
    {
        $sensor = Sensores::find($id);
        if (! $sensor) {
            return response()->json(['message' => 'Sensor no encontrado'], 404);
        }

        $request->validate([
            'nombre'      => 'required|string|max:100',
            'tipo'        => 'required|string|max:255',
            'valor_min'   => 'nullable|numeric',
            'valor_max'   => 'nullable|numeric',
            'ubicacion'   => 'required|string|max:100',
            'estado'      => 'nullable|boolean',
            'imagen'      => 'nullable|image|max:2048',
            'remove_image'=> 'boolean',  // si se quiere eliminar la imagen actual
        ]);

        $data = $request->only(['nombre','tipo','valor_min','valor_max','ubicacion','estado']);

        // Eliminar imagen actual si se indica
        if ($request->boolean('remove_image') && $sensor->imagen_path) {
            Storage::disk('public')->delete($sensor->imagen_path);
            $data['imagen_path'] = null;
        }

        // Subir nueva imagen si llega
        if ($request->hasFile('imagen')) {
            if ($sensor->imagen_path) {
                Storage::disk('public')->delete($sensor->imagen_path);
            }
            $path = $request->file('imagen')->store('sensores', 'public');
            $data['imagen_path'] = $path;
        }

        $sensor->update($data);
        $sensor->imagen_url = $sensor->imagen_path ? Storage::url($sensor->imagen_path) : null;

        return response()->json([
            'message' => 'Sensor actualizado exitosamente',
            'data'    => $sensor
        ], 200);
    }

    // 5️⃣ Eliminar un sensor (y su imagen si existe)
    public function destroy($id)
    {
        $sensor = Sensores::find($id);
        if (! $sensor) {
            return response()->json(['message' => 'Sensor no encontrado'], 404);
        }

        if ($sensor->imagen_path) {
            Storage::disk('public')->delete($sensor->imagen_path);
        }

        $sensor->delete();

        return response()->json(['message' => 'Sensor eliminado correctamente'], 200);
    }

    // 6️⃣ Registrar una nueva lectura
    public function storeLectura(Request $request)
    {
        $request->validate([
            'sensor_id' => 'required|exists:sensores,id',
            'valor'     => 'required|numeric',
            'unidad'    => 'string|max:10',
        ]);

        $sensor = Sensores::find($request->sensor_id);

        $lectura = Lectura::create([
            'sensor_id'    => $sensor->id,
            'valor'        => $request->valor,
            'unidad'       => $request->unidad ?? 'N/A',
            'fecha_lectura'=> now(),
        ]);

        if (
            ($sensor->valor_min !== null && $request->valor < $sensor->valor_min) ||
            ($sensor->valor_max !== null && $request->valor > $sensor->valor_max)
        ) {
            Alerta::create([
                'sensor_id' => $sensor->id,
                'tipo'      => $sensor->tipo,
                'mensaje'   => "Valor fuera del rango permitido ({$sensor->valor_min} - {$sensor->valor_max} {$request->unidad}). Lectura recibida: {$request->valor} {$request->unidad}",
                'resuelta'  => false,
            ]);
        }

        return response()->json([
            'message' => 'Lectura registrada',
            'data'    => $lectura,
        ], 201);
    }

    // 7️⃣ Obtener todas las lecturas
    public function getLecturas()
    {
        $lecturas = Lectura::with('sensor')->get();
        return response()->json($lecturas, 200);
    }
}
