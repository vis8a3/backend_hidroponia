<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Actuador;

class ActuadoresSeeder extends Seeder
{
    public function run(): void
    {
        Actuador::create(['nombre' => 'Bomba de Riego', 'tipo' => 'bomba', 'estado' => false]);
        Actuador::create(['nombre' => 'Ventilador Principal', 'tipo' => 'ventilador', 'estado' => false]);
        Actuador::create(['nombre' => 'Luz de Crecimiento', 'tipo' => 'luz', 'estado' => false]);
    }
}
