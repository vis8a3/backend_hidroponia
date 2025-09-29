<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MqttService;

class ActuadorController extends Controller
{
    protected $mqtt;

    public function __construct(MqttService $mqtt)
    {
        $this->mqtt = $mqtt;
    }

    public function activarActuador(Request $request)
    {
        $request->validate([
            'actuador' => 'required|string',
            'estado' => 'required|in:on,off',
        ]);

        $actuadores = [
            'bomba' => 'invernadero/actuadores/bomba',
            'ventilador' => 'invernadero/actuadores/ventilador',
            'luz' => 'invernadero/actuadores/luz',
            'valvula' => 'invernadero/actuadores/valvula',
        ];

        if (!isset($actuadores[$request->actuador])) {
            return response()->json(['error' => 'Actuador no válido'], 400);
        }

        $this->mqtt->publish($actuadores[$request->actuador], $request->estado);

        return response()->json(['message' => 'Comando enviado con éxito']);
    }
}
