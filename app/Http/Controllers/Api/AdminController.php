<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Administrador;

class AdminController extends Controller
{
    public function index(){
        $administradores = Administrador::All()->map(function($administrador){
            $imagen_ruta = $administrador->imagen ? 'storage/' . $administrador->imagen : null;

            if(!$imagen_ruta || !file_exists(public_path($imagen_ruta))){
                $administrador->imagen_url = asset('storage/imagenes/administradores/default.png');
            }else{
                $administrador->imagen_url = asset($imagen_ruta);
            }
            return $administrador;
        });
        return response()->json($administrador);
    }

    public function show($id){
        $administrador = Administrador::find($id);
        if(!$administrador){
            return response()->json(['error'=> 'Administrador No encontrado', 404]);
        }
            return response()->json($administrador);
    }

}
