<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Obtener todos los usuarios
    public function index()
    {
        return Usuario::all();  // Asegúrate de usar Usuario en lugar de User
    }

    // Crear un nuevo usuario
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios',  // Asegúrate de usar 'usuarios' para la tabla
            'password' => 'required|string|min:8',
            'rol' => 'required|string|max:255',
        ]);

        // Cifrar la contraseña antes de guardar
        $validated['password'] = bcrypt($validated['password']);

        return Usuario::create($validated);
    }

    // Obtener un usuario por ID
    public function show($id)
    {
        return Usuario::findOrFail($id);
    }

    // Actualizar un usuario
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios,email,' . $id,  // Asegúrate de usar 'usuarios' para la tabla
            'password' => 'nullable|string|min:8',  // La contraseña es opcional al editar
            'rol' => 'required|string|max:255',
        ]);

        $usuario = Usuario::findOrFail($id);

        $usuario->update($validated);

        // Si la contraseña fue proporcionada, la ciframos
        if ($request->has('password') && $validated['password']) {
            $usuario->password = bcrypt($validated['password']);
            $usuario->save();
        }

        return $usuario;
    }

    // Eliminar un usuario
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
