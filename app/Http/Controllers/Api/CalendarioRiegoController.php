<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramacionRiego;
use App\Models\RegistroRiego;
use Carbon\Carbon;

class CalendarioRiegoController extends Controller
{
    public function index()
{
    $programaciones = ProgramacionRiego::all();
    $registros = RegistroRiego::all();

    $eventos = [];

    foreach ($programaciones as $p) {
        $fecha = Carbon::parse($p->hora_inicio)->toDateString();
        $eventos[$fecha]['programado'] = true;
        $eventos[$fecha]['hora_inicio'] = $p->hora_inicio;
        $eventos[$fecha]['hora_fin'] = $p->hora_fin;
        $eventos[$fecha]['duracion'] = $p->duracion;
        $eventos[$fecha]['activo'] = $p->activo ? 1 : 0;
        $eventos[$fecha]['id_programacion'] = $p->id;
    }

    foreach ($registros as $r) {
        $fecha = Carbon::parse($r->fecha_hora)->toDateString();
        $eventos[$fecha]['realizado'] = true;
        $eventos[$fecha]['id_registro'] = $r->id;
    }

    $resultado = [];
    foreach ($eventos as $fecha => $valores) {
        $resultado[] = [
            'fecha' => $fecha,
            'programado' => $valores['programado'] ?? false,
            'realizado' => $valores['realizado'] ?? false,
            'hora_inicio' => $valores['hora_inicio'] ?? null,
            'hora_fin' => $valores['hora_fin'] ?? null,
            'duracion' => $valores['duracion'] ?? null,
            'activo' => $valores['activo'] ?? 0,
            'id_programacion' => $valores['id_programacion'] ?? null,
            'id_registro' => $valores['id_registro'] ?? null,
        ];
    }

    return response()->json($resultado);
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'programado' => 'required|boolean',
            'realizado' => 'required|boolean',
        ]);

        // Guardar o actualizar en base a la fecha
        $fecha = Carbon::parse($validated['fecha'])->startOfDay();

        // Simulación de lógica: crea entradas dummy en ambas tablas
        if ($validated['programado']) {
            ProgramacionRiego::updateOrCreate(
                ['hora_inicio' => $fecha],
                [
                    'cultivo_id' => 1,
                    'hora_inicio' => $fecha,
                    'hora_fin' => $fecha->copy()->addHours(1),
                    'duracion' => 60,
                    'activo' => true,
                ]
            );
        }

        if ($validated['realizado']) {
            RegistroRiego::updateOrCreate(
                ['fecha_hora' => $fecha],
                [
                    'cultivo_id' => 1,
                    'tipo' => 'manual',
                    'duracion' => 60,
                    'cantidad_agua' => 20,
                ]
            );
        }

        return response()->json(['message' => 'Datos guardados correctamente']);
    }


    public function destroy($id, Request $request)
    {
        $tipo = $request->query('tipo'); // puede ser 'programacion' o 'registro'

        if ($tipo === 'programacion') {
            $programacion = ProgramacionRiego::find($id);
            if ($programacion) {
                $programacion->delete();
                return response()->json(['message' => 'Programación de riego eliminada correctamente']);
            }
            return response()->json(['message' => 'Programación no encontrada'], 404);
        }

        if ($tipo === 'registro') {
            $registro = RegistroRiego::find($id);
            if ($registro) {
                $registro->delete();
                return response()->json(['message' => 'Registro de riego eliminado correctamente']);
            }
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        return response()->json(['message' => 'Tipo no especificado o inválido'], 400);
    }

}
