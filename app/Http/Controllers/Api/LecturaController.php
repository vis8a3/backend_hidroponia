<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lectura;

class LecturaController extends Controller
{
    public function index(Request $request)
    {
        $lecturas = Lectura::with('sensor')
        ->orderBy('fecha_lectura', 'desc')
        ->get()
        ->groupBy(function ($lectura) {
            return $lectura->sensor->tipo; // tipo puede ser "temperatura", "humedad", etc.
        });

    $resultado = [];

    foreach ($lecturas as $tipo => $items) {
        $history = $items->take(10)->reverse()->values()->map(function ($item) {
            return [
                'valor' => $item->valor,
                'fecha_lectura' => $item->fecha_lectura,
            ];
        });

        $ultima = $items->first();

        $resultado[$tipo] = [
            'valor' => $ultima->valor,
            'unidad' => $ultima->unidad,
            'fecha_lectura' => $ultima->fecha_lectura,
            'history' => $history,
        ];
    }

    return response()->json($resultado);

    }
}
