<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alerta;

class AlertaController extends Controller
{
    // 📌 Obtener todas las alertas
    public function index()
    {
        $alertas = Alerta::with('sensor')->get();
        return response()->json($alertas, 200);
    }

    // 📌 Obtener solo alertas activas (no resueltas)
    public function alertasActivas()
    {
        $alertas = Alerta::where('resuelta', false)->with('sensor')->get();
        return response()->json($alertas, 200);
    }

    // 📌 Marcar una alerta como resuelta
    public function resolverAlerta($id)
{
    $alerta = Alerta::find($id);

    if (!$alerta) {
        return response()->json(['message' => 'Alerta no encontrada'], 404);
    }

    if ($alerta->resuelta) {
        return response()->json(['message' => 'La alerta ya ha sido resuelta'], 400);
    }

    $alerta->resuelta = true;
    $alerta->save();

    return response()->json(['message' => 'Alerta marcada como resuelta'], 200);
}
}
