<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProgramacionRiego;

class ProgramacionRiegoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProgramacionRiego::create([
            'cultivo_id' => 1, // Suponiendo un cultivo existente con ID 1
            'fecha_programacion' => now(),
            'hora_inicio' => '06:00:00',
            'hora_fin' => '06:30:00',
            'duracion' => 30,
            'activo' => true,
        ]);

        ProgramacionRiego::create([
            'cultivo_id' => 2, // Suponiendo un cultivo existente con ID 2
            'fecha_programacion' => now(),
            'hora_inicio' => '18:00:00',
            'hora_fin' => '18:20:00',
            'duracion' => 20,
            'activo' => true,
        ]);
    }
}
