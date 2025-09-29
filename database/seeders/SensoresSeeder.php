<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
//use App\Models\Sensor2;
use App\Models\Sensores;

class SensoresSeeder extends Seeder
{
    public function run(): void
    {
        Sensores::create(['nombre' => 'Sensor de Temperatura', 'tipo' => 'temperatura', 'ubicacion' => 'Invernadero A']);
        Sensores::create(['nombre' => 'Sensor de Humedad', 'tipo' => 'humedad', 'ubicacion' => 'Invernadero A']);
        Sensores::create(['nombre' => 'Sensor de pH', 'tipo' => 'ph', 'ubicacion' => 'Tanque de Nutrientes']);
        Sensores::create(['nombre' => 'Sensor de TDS', 'tipo' => 'tds', 'ubicacion' => 'Tanque de Nutrientes']);
        Sensores::create(['nombre' => 'Sensor de Temperatura de agua', 'tipo' => 'temp_agua', 'ubicacion' => 'Tanque de Nutrientes']);
        Sensores::create(['nombre' => 'Sensor de MQ-7', 'tipo' => 'mq7', 'ubicacion' => 'Invernadero A']);
        Sensores::create(['nombre' => 'Sensor de MQ-2', 'tipo' => 'mq2', 'ubicacion' => 'Invernadero A']);
        Sensores::create(['nombre' => 'Sensor Nivel de agua', 'tipo' => 'nivel_agua', 'ubicacion' => 'Invernadero A']);
        Sensores::create(['nombre' => 'Sensor Nivel de Nutrientes', 'tipo' => 'nivel_nutrientes', 'ubicacion' => 'Invernadero A']);




    }
}
