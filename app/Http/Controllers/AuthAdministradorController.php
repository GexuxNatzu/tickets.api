<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Administrador;

class AuthAdministradorController extends Controller
{
    public function login(Request $request){
        $rules = [
            'correo'=> 'required|email',
            'contrasena'=> 'required|string|min:8'
        ];

        $validator = Validator::make($request->all(), $rules);

        if($validator->fails()){
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        $admin = Administrador::where('correo', $request->correo)->where('estado', 'Activo')->first();

        if(!$admin){
            return response()->json(['error'=>'No se encontró el administrador o está inactivo'], 400);
        }

        if(!$request->contrasena && $admin->contrasena){
            return response()->json(['error'=>'Contraseña incorrecta'], 400);
        }

        $token = $admin->createToken('admin_token')->plainTextToken;

        return response()->json([
            'success'=>true,
            'token'=>$token,
            'data'=>$admin,
        ],200);
    }

        public function logout(Request $request){
            $request->user()->tokens()->delete();

            return response()->json([
                'success'=>true,
                'message'=>'Sesion cerrada Exitosamente',
            ],200);
        }

        public function perfil(Request $request){
            return response()->json([
                'success'=>true,
                'data'=>$request->user()
            ],200);
        }
    }

