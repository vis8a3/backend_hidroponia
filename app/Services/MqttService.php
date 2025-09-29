<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\Log;
use App\Models\Lectura;
use App\Models\Sensores;
use App\Models\Alerta;

class MqttService
{
    protected $mqtt;

    public function __construct()
    {
        Log::info("🚀 Intentando conectar a MQTT en 192.168.0.27:1883");

        $server = env('MQTT_HOST', '192.168.0.27');
        $port = env('MQTT_PORT', 1883);
        $clientId = 'laravel_mqtt_client_' . uniqid();

        $settings = (new ConnectionSettings)
            ->setUsername(env('MQTT_USERNAME', ''))
            ->setPassword(env('MQTT_PASSWORD', ''))
            ->setKeepAliveInterval(60);

        $this->mqtt = new MqttClient($server, $port, $clientId);

        try {
            $this->mqtt->connect($settings, true);
            Log::info("✅ Conectado a MQTT correctamente.");
        } catch (\Exception $e) {
            Log::error("❌ Error conectando a MQTT: " . $e->getMessage());
            throw new \Exception("No se pudo conectar al broker MQTT");
        }
    }

    public function subscribeToTopics()
    {
        if (!$this->mqtt->isConnected()) {
            Log::error("❌ No se puede suscribir: No hay conexión con MQTT.");
            return;
        }

        Log::info("📡 Iniciando suscripción a tópicos MQTT...");

        $topics = [
            'invernadero/sensores/esp1' => 'esp1',
            'invernadero/sensores/esp2' => 'esp2'
        ];

        foreach ($topics as $topic => $esp) {
            Log::info("🟢 Suscribiéndose a: " . $topic);

            $this->mqtt->subscribe($topic, function ($topic, $message) use ($esp) {
                Log::info("📩 Mensaje recibido en $topic: $message");
                echo "📩 Mensaje recibido en $topic: $message\n";
                $this->procesarJson($message);
            }, 0);
        }

        Log::info("🔄 Iniciando loop de suscripción MQTT...");

        while ($this->mqtt->isConnected()) {
            $this->mqtt->loop();
            usleep(500000); // Evita sobrecarga de CPU (0.5s)
        }
    }

    private function procesarJson($message)
    {
        $datos = json_decode($message, true);

        if (!$datos) {
            Log::error("❌ Error al decodificar JSON: " . json_last_error_msg());
            return;
        }

        foreach ($datos as $tipo => $info) {
            if (isset($info['valor']) && isset($info['unidad'])) {
                $this->guardarEnBD($tipo, $info['valor'], $info['unidad']);
            }
        }
    }

    private function guardarEnBD($tipo, $valor, $unidad)
    {
        Log::info("🛠 Iniciando proceso de guardar en BD para tipo: $tipo");

        $sensor = Sensores::where('tipo', $tipo)->first();

        if ($sensor) {
            Log::info("🛠 Sensor encontrado: ID {$sensor->id}, tipo: $tipo");

            try {
                $lectura = Lectura::create([
                    'sensor_id' => $sensor->id,
                    'valor' => $valor,
                    'unidad' => $unidad,
                    'fecha_lectura' => now(),
                ]);

                Log::info("✅ Lectura guardada correctamente: " . json_encode($lectura));

                // Verificar si se debe generar una alerta
                $this->verificarAlerta($sensor, $tipo, $valor, $unidad);

            } catch (\Exception $e) {
                Log::error("❌ Error al guardar en BD: " . $e->getMessage());
            }
        } else {
            Log::error("❌ No se encontró un sensor con tipo: $tipo");
        }
    }

    private function verificarAlerta($sensor, $tipo, $valor, $unidad)
    {
        if ($sensor->min_valor === null || $sensor->max_valor === null) {
            Log::warning("⚠️ No hay umbrales configurados para el sensor: $tipo");
            return;
        }

        $min = $sensor->min_valor;
        $max = $sensor->max_valor;

        if ($valor < $min || $valor > $max) {
            $mensaje = "⚠️ Alerta: $tipo fuera de rango ($valor $unidad). Rango permitido: $min - $max $unidad.";

            Alerta::create([
                'sensor_id' => $sensor->id,
                'tipo' => $tipo,
                'mensaje' => $mensaje,
                'resuelta' => false,
                'fecha_hora' => now(),
            ]);

            Log::warning("🚨 Alerta generada: " . $mensaje);
        }
    }

    public function publish($topic, $message)
    {
        if (!$this->mqtt->isConnected()) {
            Log::error("❌ No se puede publicar, no hay conexión con MQTT.");
            return;
        }

        $this->mqtt->publish($topic, $message);
        Log::info("📤 Mensaje publicado en $topic: $message");
    }
}
