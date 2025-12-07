<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class ClientController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user(); 

        $request->validate([
            'nombre'    => 'required|string|max:50',
            'apellido'  => 'required|string|max:50',
            'telefono'  => 'required|string|max:20',
            'direccion' => 'required|string|max:150',
            'correo'    => ['required', 'email', 'max:100', Rule::unique('clientes')->ignore($user->id)],
            'imagen'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:20048',
            'current_password' => 'nullable|required_with:password|string',
            'password'         => 'nullable|string|min:8|confirmed', 
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->contrasena)) {
                return response()->json([
                    'message' => 'La contraseña actual no es correcta.',
                    'errors'  => ['current_password' => ['La contraseña actual es incorrecta.']]
                ], 422);
            }
            $user->contrasena = Hash::make($request->password);
        }

        if ($request->hasFile('imagen')) {
            if ($user->imagen && Storage::disk('public')->exists($user->imagen)) {
                Storage::disk('public')->delete($user->imagen);
            }

            $path = $request->file('imagen')->store('imagenes/clientes', 'public');
            $user->imagen = $path;
        }

        $user->nombre    = $request->nombre;
        $user->apellido  = $request->apellido;
        $user->correo    = $request->correo;
        $user->telefono  = $request->telefono;
        $user->direccion = $request->direccion;

        $user->save();

        return response()->json([
            'message' => 'Perfil actualizado correctamente.',
            'user'    => $user
        ]);
    }
}
