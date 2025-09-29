<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MqttService;

class MqttSubscribe extends Command
{
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Suscribe a los mensajes MQTT';

    public function handle()
    {
        $mqttService = new MqttService();

        \Log::info("📡 Intentando suscribirse a MQTT...");

        $mqttService->subscribeToTopics();

    }
}

