<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cultivo;

class CultivosSeeder extends Seeder
{
    public function run()
    {
        Cultivo::create([
            'nombre' => 'Lechuga Hidropónica',
            'descripcion' => 'Cultivo de lechuga en sistema NFT',
            'fecha_siembra' => now()->subDays(10),
            'fecha_cosecha' => now()->addDays(20),
            'estado' => 'activo',
            'observaciones' => 'Creciendo de forma saludable.',
        ]);

        Cultivo::create([
            'nombre' => 'Tomate Cherry',
            'descripcion' => 'Cultivo de tomates bajo invernadero',
            'fecha_siembra' => now()->subDays(30),
            'fecha_cosecha' => now()->addDays(40),
            'estado' => 'activo',
            'observaciones' => 'Necesita revisión de nutrientes.',
        ]);
    }
}
