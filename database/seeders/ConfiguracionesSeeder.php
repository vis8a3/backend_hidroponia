<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Configuracion;

class ConfiguracionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Configuracion::create(['parametro' => 'temperatura', 'valor_minimo' => 18.00, 'valor_maximo' => 30.00, 'unidad' => '°C', 'descripcion' => 'Temperatura mínima permitida en el invernadero.',]);
        Configuracion::create(['parametro' => 'humedad', 'valor_minimo' => 40.00, 'valor_maximo' => 70.00, 'unidad' => '%', 'descripcion' => 'Humedad mínima permitida en el invernadero.',]);
        Configuracion::create(['parametro' => 'ph', 'valor_minimo' => 5.50, 'valor_maximo' => 6.50, 'unidad' => 'pH', 'descripcion' => 'Valor ideal de pH para el sistema hidropónico.', ]);
    }
}
