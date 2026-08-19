<?php

namespace App\Modulos\CiclosPrueba\Http\Controladores;

use App\Modulos\Core\Http\Controladores\Controller;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\ActividadCicloModelo;
use App\Modulos\CiclosPrueba\Infraestructura\Modelos\CicloPruebaModelo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActividadCicloController extends Controller
{
    public function index(int $cicloId): JsonResponse
    {
        $actividades = ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)
            ->orderBy('orden', 'asc')
            ->get();

        return response()->json([
            'mensaje' => 'Actividades obtenidas correctamente.',
            'datos' => $actividades
        ], 200);
    }

    public function store(Request $request, int $cicloId): JsonResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'tipo' => 'nullable|string|max:50',
            'resultado' => 'nullable|string|max:30',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
            'observaciones' => 'nullable|string',
        ]);

        $ciclo = CicloPruebaModelo::findOrFail($cicloId);

        $ultimoOrden = ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)->max('orden') ?? 0;

        $actividad = new ActividadCicloModelo();
        $actividad->ciclo_prueba_id = $cicloId;
        $actividad->orden = $ultimoOrden + 1;
        $actividad->titulo = $request->input('titulo');
        $actividad->descripcion = $request->input('descripcion');
        $actividad->tipo = $request->input('tipo');
        $actividad->resultado = $request->input('resultado');
        $actividad->fecha_inicio = $request->input('fecha_inicio');
        $actividad->fecha_fin = $request->input('fecha_fin');
        $actividad->observaciones = $request->input('observaciones');
        $actividad->save();

        return response()->json([
            'mensaje' => 'Actividad creada correctamente.',
            'datos' => $actividad
        ], 201);
    }

    public function update(Request $request, int $cicloId, int $id): JsonResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'tipo' => 'nullable|string|max:50',
            'resultado' => 'nullable|string|max:30',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
            'observaciones' => 'nullable|string',
        ]);

        $actividad = ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)->findOrFail($id);

        $actividad->titulo = $request->input('titulo');
        $actividad->descripcion = $request->input('descripcion');
        $actividad->tipo = $request->input('tipo');
        $actividad->resultado = $request->input('resultado');
        $actividad->fecha_inicio = $request->input('fecha_inicio');
        $actividad->fecha_fin = $request->input('fecha_fin');
        $actividad->observaciones = $request->input('observaciones');
        $actividad->save();

        return response()->json([
            'mensaje' => 'Actividad actualizada correctamente.',
            'datos' => $actividad
        ], 200);
    }

    public function destroy(int $cicloId, int $id): JsonResponse
    {
        DB::transaction(function () use ($cicloId, $id) {
            $actividad = ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)->findOrFail($id);
            $ordenEliminado = $actividad->orden;
            
            $actividad->delete();

            // Reorganizar las siguientes actividades
            ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)
                ->where('orden', '>', $ordenEliminado)
                ->decrement('orden');
        });

        return response()->json([
            'mensaje' => 'Actividad eliminada correctamente.'
        ], 200);
    }

    public function reordenar(Request $request, int $cicloId): JsonResponse
    {
        $request->validate([
            'nuevo_orden' => 'required|array',
            'nuevo_orden.*' => 'required|integer|exists:actividades_ciclo,id'
        ]);

        $nuevoOrden = $request->input('nuevo_orden');

        DB::transaction(function () use ($cicloId, $nuevoOrden) {
            // Check that all IDs belong to this cycle
            $count = ActividadCicloModelo::where('ciclo_prueba_id', $cicloId)
                ->whereIn('id', $nuevoOrden)
                ->count();
                
            if ($count !== count($nuevoOrden)) {
                throw new \Exception("Algunos IDs proporcionados no pertenecen a este ciclo.");
            }

            // Para evitar conflictos de Unique constraint en la base de datos (ciclo_prueba_id, orden),
            // primero ponemos los ordenes en negativo o un offset grande
            $offset = 10000;
            foreach ($nuevoOrden as $index => $id) {
                ActividadCicloModelo::where('id', $id)->update(['orden' => $index + 1 + $offset]);
            }

            // Luego los regresamos a sus valores reales
            foreach ($nuevoOrden as $index => $id) {
                ActividadCicloModelo::where('id', $id)->update(['orden' => $index + 1]);
            }
        });

        return response()->json([
            'mensaje' => 'Actividades reordenadas correctamente.'
        ], 200);
    }
}
