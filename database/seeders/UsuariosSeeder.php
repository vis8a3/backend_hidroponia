<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run()
    {
        Usuario::create([
            'nombre' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin',
        ]);

        Usuario::create([
            'nombre' => 'Técnico',
            'email' => 'tecnico@example.com',
            'password' => Hash::make('tecnico123'),
            'rol' => 'tecnico',
        ]);
        Usuario::create([
            'nombre' => 'Usuario',
            'email' => 'usuario@example.com',
            'password' => Hash::make('usuario123'),
            'rol' => 'usuario',
        ]);
    }
}

