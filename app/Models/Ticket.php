<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Sucursal;
use App\Models\Servicio;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'id_cliente',
        'id_sucursal',
        'id_servicio',
        'id_empleado', 
        'descripcion',
        'estado',      
        'fecha_visita',
        'hora_visita',
        'costo',
        'metodo_pago'
    ];

    
    protected $casts = [
        'fecha_visita' => 'date:Y-m-d', 
        'costo'        => 'decimal:2',  
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }

    public function scopeActivos($query)
    {
        return $query->whereIn('estado', ['Agendado', 'En_Proceso', 'Finalizado']);
    }

    public function scopeHistorial($query)
    {
        return $query->whereIn('estado', ['Pagado', 'Cancelado']);
    }
}