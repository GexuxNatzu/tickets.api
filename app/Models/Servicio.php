<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'detalles',
        'imagen'
    ];

    protected $casts = [
        'detalles' => 'array',
    ];

    protected $appends = ['imagen_url'];

    public function getImagenUrlAttribute()
    {
        $ruta = $this->imagen ? 'storage/' . $this->imagen : null;

        if (!$ruta || !file_exists(public_path($ruta))) {
            return asset('storage/imagenes/servicios/default.png');
        }

        return asset($ruta);
    }
}