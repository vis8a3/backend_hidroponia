<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alerta;

class AlertasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alerta::create([
            'sensor_id' => 1, // Suponiendo que ya tienes un sensor de temperatura con ID 1
            'tipo' => 'Temperatura',
            'mensaje' => 'La temperatura ha superado el límite permitido.',
            'resuelta' => false,
            'fecha_hora' => now(),
        ]);

        Alerta::create([
            'sensor_id' => 2, // Suponiendo un sensor de humedad con ID 2
            'tipo' => 'Humedad',
            'mensaje' => 'La humedad está por debajo del rango óptimo.',
            'resuelta' => false,
            'fecha_hora' => now(),
        ]);
    }
}
