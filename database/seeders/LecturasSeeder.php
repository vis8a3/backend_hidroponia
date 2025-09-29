<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lectura;
use App\Models\Sensores;

class LecturasSeeder extends Seeder
{
    public function run(): void
    {
        $sensor = Sensores::first(); // Toma el primer sensor disponible

       // if ($sensor) {
       //     Lectura::create([
       //         'sensor_id' => $sensor->id,
       //         'valor' => 25.5,
       //         'unidad' => '°C',
       //     ]);
//
       //     Lectura::create([
       //         'sensor_id' => $sensor->id,
       //         'valor' => 60,
       //         'unidad' => '%',
       //     ]);
        }
    //}
}
