<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use Illuminate\Http\Request;

class AlertaController extends Controller
{
    // Método para obtener las alertas no resueltas
    public function index()
    {
        // Obtiene las alertas no resueltas
        $alertas = Alerta::where('resuelta', false)
                         ->orderByDesc('fecha_hora')
                         ->take(5) // Puedes modificar el número de alertas a mostrar
                         ->get();

        return response()->json($alertas);
    }

    // Método para marcar una alerta como resuelta
    public function resolver($id)
    {
        $alerta = Alerta::find($id);

        if (!$alerta) {
            return response()->json(['message' => 'Alerta no encontrada'], 404);
        }

        // Cambiar el estado de la alerta a resuelta
        $alerta->resuelta = true;
        $alerta->save();

        return response()->json(['message' => 'Alerta marcada como resuelta']);
    }
}
