<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CamaraController extends Controller{
    public function store(Request $request)
{
    // Verifica que el archivo de imagen esté presente
    if ($request->hasFile('image')) {
        $image = $request->file('image');

        // Imprime la información del archivo recibido para depuración
        \Log::info('Archivo recibido: ' . $image->getClientOriginalName());
        \Log::info('Tamaño: ' . $image->getSize());

        // Guarda la imagen (cambia el directorio si es necesario)
        $path = $image->store('capturas', 'public');

        return response()->json(['message' => 'Imagen recibida y almacenada correctamente', 'path' => $path], 200);
    }

    return response()->json(['message' => 'No se recibió imagen'], 400);
}
}
