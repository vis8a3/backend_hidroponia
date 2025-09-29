<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensores;

class ResumenController extends Controller
{
    public function index()
    {
        $tipos = ['temperatura', 'humedad', 'ph']; // Agregá más si tenés otros
        $datos = [];

        foreach ($tipos as $tipo) {
            $sensor = Sensores::where('tipo', $tipo)->first();

            if ($sensor) {
                $lectura = $sensor->lecturas()->latest('fecha_lectura')->first();

                if ($lectura) {
                    $datos[$tipo] = [
                        'valor' => $lectura->valor,
                        'unidad' => $lectura->unidad,
                        'fecha_lectura' => $lectura->fecha_lectura,
                    ];
                } else {
                    $datos[$tipo] = ['mensaje' => 'Sin lecturas aún'];
                }
            } else {
                $datos[$tipo] = ['mensaje' => 'Sensor no encontrado'];
            }
        }

        return response()->json($datos);
    }
}
