<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HistorialEvento;

class HistorialEventosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HistorialEvento::create([
            'tipo' => 'Sensor',
            'usuario_id' => 1, // Suponiendo que el usuario admin tiene ID 1
            'descripcion' => 'El sensor de temperatura registró un valor fuera de rango.',
            'fecha_hora' => now(),
        ]);

        HistorialEvento::create([
            'tipo' => 'Sistema',
            'usuario_id' => 1,
            'descripcion' => 'Se realizó un reinicio del sistema.',
            'fecha_hora' => now(),
        ]);
    }
}
