<?php

require 'vendor/autoload.php';  // Asegúrate de que este archivo existe

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

$server = '192.168.0.24';
$port = 1883;
$clientId = 'test_mqtt_client';

$settings = (new ConnectionSettings)
    ->setKeepAliveInterval(60);

$mqtt = new MqttClient($server, $port, $clientId);

try {
    echo "🚀 Intentando conectar a MQTT en $server:$port...\n";
    $mqtt->connect($settings, true);
    echo "✅ Conectado a MQTT correctamente.\n";
    $mqtt->disconnect();
} catch (\Exception $e) {
    echo "❌ Error conectando a MQTT: " . $e->getMessage() . "\n";
}
