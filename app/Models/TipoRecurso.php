<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Recurso;

class TipoRecurso extends Model
{
    use HasFactory;

    protected $table = 'tipos_recursos';

    protected $fillable = [
        'nombre',
        'tipo_recurso',
        'existencia',
        'fecha_compra'
    ];

    public function recursos(){
        return $this->hasMany(Recurso::class, 'id_tipo_recurso');
    }
}
