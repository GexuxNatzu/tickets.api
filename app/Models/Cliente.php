<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Importamos los modelos relacionados
use App\Models\Ticket;

class Cliente extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'contrasena',
        'direccion',
        'telefono',
        'imagen',
        'estado',
        'imagen',
    ];

    protected $hidden = [
        'contrasena', 
        'remember_token',
    ];

    protected $appends = ['imagen_url'];
    
    public function getImagenUrlAttribute()
    {
        $ruta = $this->imagen ? '/storage' . $this->imagen : null;

        if(!$ruta || !file_exists(public_path($ruta))){
            return asset('storage/imagenes/clientes/default.png');
        }
        return asset($ruta);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'id_cliente');
    }


    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}