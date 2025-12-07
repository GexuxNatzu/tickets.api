<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Empleado;
use App\Models\Servicio;

class TicketsController extends Controller
{
    public function index(Request $request)
    {
        $tickets = Ticket::where('id_cliente', $request->user()->id)
                    ->with(['sucursal', 'servicio', 'empleado']) 
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($tickets);
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::where('id', $id)
                        ->where('id_cliente', $request->user()->id)
                        ->first();

        if (!$ticket) {
            return response()->json(['message' => 'Ticket no encontrado o no autorizado'], 404);
        }

        $request->validate([
            'estado' => 'required|in:En_Proceso,Finalizado,Cancelado',
            'costo'  => 'required_if:estado,Finalizado|numeric|min:0'
        ]);

        $ticket->estado = $request->estado;

        if ($request->estado === 'Finalizado') {
            $ticket->costo = $request->costo;
        }

        $ticket->save();

        return response()->json([
            'message' => 'Ticket actualizado correctamente',
            'ticket'  => $ticket
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'id_sucursal'  => 'required|exists:sucursales,id',
            'id_servicio'  => 'required|exists:servicios,id',
            'fecha_visita' => 'required|date|after_or_equal:today',
            'hora_visita'  => 'required', 
            'descripcion'  => 'required|string|max:1000',
        ]);

        try {
            $ticket = new Ticket();

            $ticket->id_cliente   = $request->user()->id;
            $ticket->id_sucursal  = $request->id_sucursal;
            $ticket->id_servicio  = $request->id_servicio;
            $ticket->descripcion  = $request->descripcion;
            $ticket->fecha_visita = $request->fecha_visita;
            $ticket->hora_visita  = $request->hora_visita;
            $ticket->estado       = 'Agendado';
            $ticket->costo        = 0;

        
            $servicio = Servicio::find($request->id_servicio);
            
            $ocupacionBuscada = $servicio->nombre;

            $empleado = Empleado::where('id_sucursal', $request->id_sucursal)
                                ->where('estado', 'Activo')
                                ->where('ocupacion', 'LIKE', "%{$ocupacionBuscada}%")
                                ->inRandomOrder()
                                ->first();
            $ticket->id_empleado = $empleado ? $empleado->id : null;

            $ticket->save();

            $mensajeTecnico = $empleado 
                ? "Técnico asignado: {$empleado->nombre} {$empleado->apellido}" 
                : "Pendiente de asignación de técnico";

            return response()->json([
                'message' => "El servicio ha sido agendado correctamente. $mensajeTecnico",
                'ticket'  => $ticket
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error con tu cita',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(Request $request, $id){
        $ticket = Ticket::where('id', $id)
                        ->where('id_cliente', $request->user()->id)
                        ->with(['sucursal', 'servicio'])
                        ->first();

        if(!$ticket){
            return response()->json(['message', 'Ticket No encontrado'], 404);
        }

        return response()->json($ticket);
    }

    public function pay(Request $request, $id){
        $ticket = Ticket::where('id', $id)
                        ->where('id_cliente', $request->user()->id)
                        ->first();

        if(!$ticket){
            return response()->json(['message', 'Error al procesar el pago'], 404);
        }

        if($ticket->estado !== 'Finalizado'){
            return response()->json(['message', 'Este ticket no esta listo para su pago o ya fue pagado']);
        }

        $ticket->estado = 'Pagado';
        $ticket->metodo_pago = $request -> metodo_pago;
        $ticket->save();

        return response()->json([
            'message' => '¡Pago realizado con Exito!',
            'ticket' => $ticket
        ]);
    }
}