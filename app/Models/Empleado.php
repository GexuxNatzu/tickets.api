<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Sucursal;
use App\Models\Ticket;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'direccion',
        'rol', 
        'ocupacion',
        'estado',
        'id_sucursal',
        'imagen',
    ];

    protected $appends = ['imagen_url'];

    public function getImagenUrlAttribute(){
        $ruta = $this->imagen ? 'storage/' . $this->imagen : null;

        if(!$ruta || !file_exists(public_path($ruta))){
            return asset('storage/imagenes/empleados/default.png');
        }

        return asset($ruta);
    }

    public function sucursal(){
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function tickets(){
        return $this->hasMany(Ticket::class, 'id_empleado');
    }

}