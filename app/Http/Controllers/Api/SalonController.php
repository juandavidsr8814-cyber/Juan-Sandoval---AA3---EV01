<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use Illuminate\Http\Request;

class SalonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salones = Salon::with('anfitrion:id,name')
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Listado de salones obtenido correctamente',
            'data' => $salones,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Comprobar que el usuario sea anfitrión
        if ($request->user()->rol !== 'anfitrion') {
            return response()->json([
                'mensaje' => 'No tienes permisos para registrar salones',
            ], 403);
        }

        // Validar la información recibida
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'direccion' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'precio_por_hora' => 'required|numeric|min:0',
        ]);

        // Registrar el salón asociado al anfitrión autenticado
        $salon = $request->user()->salones()->create($datos);

        // Devolver la respuesta
        return response()->json([
            'mensaje' => 'Salón registrado correctamente',
            'data' => $salon,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Buscar el salón por su identificador
        $salon = Salon::with('anfitrion:id,name')
            ->where('activo', true)
            ->findOrFail($id);

        // Devolver la información del salón
        return response()->json([
            'mensaje' => 'Salón encontrado correctamente',
            'data' => $salon,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Obtener el usuario autenticado
        $usuario = $request->user();

        // 2. Comprobar que sea anfitrión
        if ($usuario->rol !== 'anfitrion') {
            return response()->json([
                'mensaje' => 'No tienes permisos para modificar salones',
            ], 403);
        }

        // 3. Buscar el salón entre los que pertenecen al anfitrión
        $salon = $usuario->salones()->findOrFail($id);

        // 4. Validar los datos que se desean modificar
        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:150',
            'descripcion' => 'sometimes|nullable|string',
            'direccion' => 'sometimes|required|string|max:255',
            'capacidad' => 'sometimes|required|integer|min:1',
            'precio_por_hora' => 'sometimes|required|numeric|min:0',
            'activo' => 'sometimes|required|boolean',
        ]);

        // 5. Comprobar que se haya enviado algún dato
        if (empty($datos)) {
            return response()->json([
                'mensaje' => 'Debes enviar al menos un dato para actualizar',
            ], 422);
        }

        // 6. Actualizar el salón
        $salon->update($datos);

        // 7. Devolver la respuesta
        return response()->json([
            'mensaje' => 'Salón actualizado correctamente',
            'data' => $salon,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        // 1. Obtener el usuario autenticado
        $usuario = $request->user();

        // 2. Comprobar que sea anfitrión
        if ($usuario->rol !== 'anfitrion') {
            return response()->json([
                'mensaje' => 'No tienes permisos para eliminar salones',
            ], 403);
        }

        // 3. Buscar el salón entre los que pertenecen al anfitrión
        $salon = $usuario->salones()->findOrFail($id);

        // 4. Desactivar el salón
        $salon->update([
            'activo' => false,
        ]);

        // 5. Devolver la respuesta
        return response()->json([
            'mensaje' => 'Salón desactivado correctamente',
            'data' => $salon,
        ], 200);
    }
}
