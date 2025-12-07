<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Servicio;

class ServicesController extends Controller
{

    public function index(){
        $servicios = Servicio::all();

        return response()->json($servicios);
    }
    
    public function show($id)
{
    $servicio = Servicio::findOrFail($id);

    return response()->json([
        'id' => $servicio->id,
        'nombre' => $servicio->nombre,
        'descripcion' => $servicio->descripcion,
        'detalles' => $servicio->detalles,
        'estado' => $servicio->estado
    ]);
}
    public function img(){
        $data = [
            'puerta' => asset('storage/imagenes/imgs/puerta_dañada.webp'),
            'cables' => asset('storage/imagenes/imgs/cables_sueltos.webp'),
            'tuberia' => asset('storage/imagenes/imgs/tuberia_rota.webp'),
        ];

        return response()->json($data);
    }
}


