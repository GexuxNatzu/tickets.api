<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Empleado;
use App\Models\Administrador;
use App\Models\Ticket;
use App\Models\Recursos;
use App\Models\Servicio;


class Sucursal extends Model
{
    use HasFactory;

    protected $table = 'sucursales';

    protected $fillable = [
        'direccion',
        'telefono',
        'correo',
        'contrasena',
        'estado',
        'id_administrador'
        
    ];

    protected $casts = [
        'id_administrador' => 'integer',
    ];

    public function empleados(){
        return $this->hasMany(Empleado::class, 'id_sucursal');
    }

    public function administradores(){
        return $this->hasMany(Administrador::class, 'id_sucursal');
    }

    public function tickets(){
        return $this->hasMany(Ticket::class, 'id_sucursal');
    }

    public function recursos(){
        return $this->hasMany(Recursos::class, 'id_sucursal');
    }

    public function administadorResponsable(){
        return $this->belongsTo(Administrador::class, 'id_administrador');
    }

    public function servicios()
    {
        return $this->belongsToMany(
            Servicio::class,       // El modelo con el que se relaciona
            'sucursal_servicio',   // El nombre de la tabla intermedia (tu tabla SQL)
            'id_sucursal',         // La llave foránea del modelo actual (Sucursal) en la tabla intermedia
            'id_servicio'          // La llave foránea del otro modelo (Servicio) en la tabla intermedia
        );
    }
}
