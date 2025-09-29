<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RegistroRiego;

class RegistrosRiegoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RegistroRiego::create([
            'cultivo_id' => 1, // Suponiendo un cultivo existente con ID 1
            'fecha_hora' => now(),
            'tipo' => 'automatico',
            'duracion' => 30,
            'cantidad_agua' => 10.5,
        ]);

        RegistroRiego::create([
            'cultivo_id' => 2, // Suponiendo un cultivo existente con ID 2
            'fecha_hora' => now(),
            'tipo' => 'manual',
            'duracion' => 20,
            'cantidad_agua' => 8.0,
        ]);
    }
}
