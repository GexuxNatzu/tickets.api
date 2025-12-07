<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\Cliente;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:255',
            'apellido'   => 'required|string|max:255',
            'correo'     => 'required|string|email|max:255|unique:clientes,correo',
            'contrasena' => 'required|string|min:8|confirmed',
            'direccion'  => 'required|string|max:500',
            'telefono'   => 'required|string|max:15',
            'imagen'     => 'nullable|image|mimes:png,jpg,jpeg,webp|max:20048',
        ]);

        return DB::transaction(function () use ($request) {
            $data = [
                'nombre'     => $request->nombre,
                'apellido'   => $request->apellido,
                'correo'     => $request->correo,
                'contrasena' => Hash::make($request->contrasena),
                'direccion'  => $request->direccion,
                'telefono'   => $request->telefono,
                'estado'     => 'Activo',
            ];

            $cliente = Cliente::create($data);

            if ($request->hasFile('imagen')) {
                $imagen = $request->file('imagen');
                $extension = $imagen->extension();
                $nuevoNombre = "Cliente_{$cliente->id}_" . time() . "." . $extension;

                $ruta = $imagen->storeAs('imagenes/clientes', $nuevoNombre, 'public');
                $cliente->update(['imagen' => $ruta]);
            }

            $token = $cliente->createToken('auth_token')->plainTextToken;

            return response()->json([
                'cliente' => $cliente,  
                'token'   => $token,
            ], 201);
        }, 3); 
    }

    public function login(Request $request){
        $request->validate([
            'correo'     => 'required|string|email',
            'contrasena' => 'required|string',
        ]);

        $cliente = Cliente::where('correo', $request->correo)->first();

        if(!$cliente || !Hash::check($request->contrasena, $cliente->contrasena)){
            throw ValidationException::withMessages([
                'correo' => ['Las credenciales no son correctas'],
            ]);
        }

        $token = $cliente->createToken('auth_token')->plainTextToken;

        return response()->json([
            'cliente' => $cliente,
            'token' => $token,
        ]);
    }

    public function logout(Request $request){
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Sesion cerrada correctamente']);
    }
}