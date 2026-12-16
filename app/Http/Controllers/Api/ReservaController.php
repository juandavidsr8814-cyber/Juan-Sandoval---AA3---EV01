<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use App\Models\Salon;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Identificar al usuario autenticado
        $usuario = $request->user();

        // 2. Preparar la consulta incluyendo información relacionada
        $consulta = Reserva::with([
            'salon:id,nombre,direccion',
            'cliente:id,name,email',
        ]);

        // 3. Si es cliente, mostrar únicamente sus reservas
        if ($usuario->rol === 'cliente') {

            $consulta->where('cliente_id', $usuario->id);

            // 4. Si es anfitrión, mostrar las reservas de sus salones
        } elseif ($usuario->rol === 'anfitrion') {

            $consulta->whereHas('salon', function ($query) use ($usuario) {
                $query->where('anfitrion_id', $usuario->id);
            });

        } else {

            return response()->json([
                'mensaje' => 'No tienes permisos para consultar reservas',
            ], 403);
        }

        // 5. Obtener las reservas ordenadas por fecha de creación
        $reservas = $consulta->orderByDesc('created_at')->get();

        // 6. Devolver la respuesta
        return response()->json([
            'mensaje' => 'Reservas consultadas correctamente',
            'data' => $reservas,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Identificar al usuario autenticado
        $usuario = $request->user();

        // 2. Comprobar que sea un cliente
        if ($usuario->rol !== 'cliente') {
            return response()->json([
                'mensaje' => 'Solo los clientes pueden solicitar reservas',
            ], 403);
        }

        // 3. Validar los datos recibidos
        $datos = $request->validate([
            'salon_id' => 'required|integer|exists:salons,id',
            'fecha_hora_inicio' => 'required|date|after:now',
            'fecha_hora_fin' => 'required|date|after:fecha_hora_inicio',
        ]);

        // 4. Buscar el salón y comprobar que esté activo
        $salon = Salon::where('activo', true)
            ->find($datos['salon_id']);

        if (! $salon) {
            return response()->json([
                'mensaje' => 'El salón no existe o no está disponible',
            ], 422);
        }

        // 5. Comprobar si existe otra reserva en ese periodo
        $hayCruce = Reserva::where('salon_id', $salon->id)
            ->whereIn('estado', ['pendiente', 'aprobada'])
            ->where('fecha_hora_inicio', '<', $datos['fecha_hora_fin'])
            ->where('fecha_hora_fin', '>', $datos['fecha_hora_inicio'])
            ->exists();

        if ($hayCruce) {
            return response()->json([
                'mensaje' => 'El salón ya tiene una reserva en ese periodo',
            ], 409);
        }

        // 6. Calcular la duración de la reserva
        $inicio = Carbon::parse($datos['fecha_hora_inicio']);
        $fin = Carbon::parse($datos['fecha_hora_fin']);

        $duracionMinutos = $inicio->diffInMinutes($fin);

        // 7. Calcular el precio total
        $precioPorHora = (float) $salon->precio_por_hora;

        $total = round(
            ($duracionMinutos / 60) * $precioPorHora,
            2
        );

        // 8. Crear la reserva
        $reserva = new Reserva;

        $reserva->salon_id = $salon->id;
        $reserva->cliente_id = $usuario->id;
        $reserva->fecha_hora_inicio = $datos['fecha_hora_inicio'];
        $reserva->fecha_hora_fin = $datos['fecha_hora_fin'];
        $reserva->estado = 'pendiente';
        $reserva->precio_por_hora = $precioPorHora;
        $reserva->total = $total;

        $reserva->save();

        // 9. Devolver la respuesta
        return response()->json([
            'mensaje' => 'Solicitud de reserva registrada correctamente',
            'data' => $reserva,
        ], 201);
    }

    /**
     * Aprobar o rechazar una solicitud de reserva.
     */
    public function cambiarEstado(Request $request, string $id)
    {
        // 1. Identificar al usuario autenticado
        $usuario = $request->user();

        // 2. Comprobar que sea anfitrión
        if ($usuario->rol !== 'anfitrion') {
            return response()->json([
                'mensaje' => 'Solo los anfitriones pueden gestionar reservas',
            ], 403);
        }

        // 3. Validar el nuevo estado
        $datos = $request->validate([
            'estado' => 'required|in:aprobada,rechazada',
        ]);

        // 4. Buscar la reserva entre las de sus propios salones
        $reserva = Reserva::whereHas('salon', function ($query) use ($usuario) {
            $query->where('anfitrion_id', $usuario->id);
        })
            ->with(['salon:id,nombre', 'cliente:id,name,email'])
            ->findOrFail($id);

        // 5. Comprobar que la solicitud siga pendiente
        if ($reserva->estado !== 'pendiente') {
            return response()->json([
                'mensaje' => 'Esta reserva ya fue gestionada anteriormente',
            ], 409);
        }

        // 6. Actualizar el estado
        $reserva->estado = $datos['estado'];
        $reserva->save();

        // 7. Devolver la respuesta
        return response()->json([
            'mensaje' => 'Estado de la reserva actualizado correctamente',
            'data' => $reserva,
        ], 200);
    }
}
