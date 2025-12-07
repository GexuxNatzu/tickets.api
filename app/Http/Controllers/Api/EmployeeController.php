<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\Empleado;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{

    public function empleados(){
        $empleados = Empleado::all();
        return response()->json($empleados);
    }

    public function empleado($id){
        $empleado = Empleado::find($id);
        if(!$empleado){
            return response()->json(['error' => 'Empleado no encontrado'], 404);
        }

        return response()->json($empleado);
    }

    public function update(Request $request, $id){
        $empleado = Empleado::find($id);
        if(!$empleado){
            return response()->json(['error' => 'Empleado no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'apellido' => 'sometimes|string|max:100',
            'correo' => ['sometimes','email','max:150', Rule::unique('empleados')->ignore($empleado->id)],
            'telefono' => 'sometimes|string|max:12',
            'direccion' => 'sometimes|string|max:200',
            'rol' => 'sometimes|string|max:50',
            'ocupacion' => 'sometimes|string|max:100',
            'estado' => 'sometimes|in:Activo,Inactivo',
            'id_sucursal' => 'sometimes|integer|exists:sucursales,id',
            'imagen' => 'sometimes|image|max:10048',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'nombre',
                'apellido',
                'correo',
                'telefono',
                'direccion',
                'rol',
                'ocupacion',
                'estado',
                'id_sucursal',
            ]);

            if($request->hasFile('imagen')){
                $imagen = $request->file('imagen');
                $extension = $imagen->extension();
                $nuevoNombre = "Empleado_{$id}_" .time() . "." . $extension;
                $ruta = $imagen->storeAs('imagenes/empleados', $nuevoNombre, 'public');
                $data['imagen'] = $ruta;

                if($empleado->imagen && $empleado->imagen !== 'imagenes/empleados/default.png'){
                    $rutaAnterior = storage_path('app/public/' . $empleado->imagen);
                    if(file_exists($rutaAnterior)){
                        unlink($rutaAnterior);
                    }
                }
            }
            $empleado->update($data);
            DB::commit();
            return response()->json(['message' => 'Empleado Actualizado correctamente']);
        }catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al actualizar el empleado', 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request){
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:empleados,correo',
            'telefono' => 'required|string|max:12',
            'direccion' => 'required|string|max:200',
            'rol' => 'required|string|max:50',
            'ocupacion' => 'required|string|max:100',
            'estado' => 'required|in:Activo,Inactivo',
            'id_sucursal' => 'required|integer|exists:sucursales,id',
            'imagen' => 'sometimes|image|max:10048',
        ]);

        DB::beginTrasaction();
        try{
            $data = $request->only([
                'nombre',
                'apellido',
                'correo',
                'telefono',
                'direccion',
                'rol',
                'ocupacion',
                'estado',
                'id_sucursal',
            ]);
            $empleado = Empleado::create($data);
            if($request->hasFile('imagen')){
                $imagen = $request->file('imagen');
                $extension = $imagen->extension();
                $nuevoNombre = "Empleado_{$empleado->id}_" . time() . "." . $extension;
                $ruta = $imagen->storeAs('imagenes/empleados', $nuevoNombre, 'public');
                $empleado->update(['imagen' => $ruta]);
            }
            DB::commit();
            return response()->json(['message' => 'Empleado creado correctamente']);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json(['error' => 'Error al crear el empleado', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id){
        $empleado = Empleado::find($id);

        if(!$empleado){
            return response()->json(['error' => 'Empleado no encontrado'], 404);
        }

        DB::beginTransaction();
        try{
            if($empleado->imagen && $empleado->imagen !== 'imagenes/empleados/default.png'){
                $ruta = storage_path('app/public/' . $empleado->imagen);
                if(file_exists($ruta)){
                    unlink($ruta);
                }
            }

            $empleado->delete();
            DB::commit();
            return response()->json(['message' => 'Empleado eliminado correctamente']);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json(['error' => 'Error al eliminar el empleado', 'message' => $e->getMessage()], 500);
        }
    }
}
