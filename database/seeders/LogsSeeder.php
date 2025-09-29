<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Log;

class LogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Log::create([
            'usuario_id' => 1, // Suponiendo un usuario existente con ID 1
            'accion' => 'Inicio de sesión',
            'descripcion' => 'El usuario accedió al sistema.',
            'ip' => '192.168.1.100',
        ]);

        Log::create([
            'usuario_id' => 1,
            'accion' => 'Actualización de datos',
            'descripcion' => 'El usuario modificó la configuración del invernadero.',
            'ip' => '192.168.1.100',
        ]);
    }
}
