<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 
use App\Models\Sucursal;

class Administrador extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'administradores';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'correo',
        'direccion',
        'imagen',
        'contrasena',
        'estado',
        'id_sucursal',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    protected $appends = ['imagen_url'];

    public function getImagenUrlAttribute()
    {
        $ruta = $this->imagen ? 'storage/' . $this->imagen : null;

        if (!$ruta || !file_exists(public_path($ruta))) {
            return asset('storage/imagenes/administradores/default.png');
        }

        return asset($ruta);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function getAuthPassword()
    {
    return $this->contrasena;
    }
}