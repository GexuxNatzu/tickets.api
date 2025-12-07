<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TipoRecurso;
use App\Models\Sucursal;

class Recurso extends Model
{
    use HasFactory;

    protected $table = 'recursos';

    protected $fillable = [
        'id_tipo_recurso',
        'id_sucursal',
    ];

    public function tipo(){
        return $this->belongsTo(TipoRecurso::class, 'id_tipo_recurso');
    }

    public function sucursal(){
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }
}
