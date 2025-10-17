<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePreguntaRequest;
use App\Http\Requests\UpdatePreguntaRequest;
use App\Http\Resources\PreguntaAdminResource;
use App\Models\OpcionPregunta;
use App\Models\Pregunta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreguntaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Pregunta::with('opciones');

        if ($request->has('dificultad')) {
            $query->where('dificultad', $request->dificultad);
        }

        $preguntas = $query->get();

        return response()->json([
            'mensaje' => 'Lista de preguntas recuperada exitosamente',
            'preguntas' => PreguntaAdminResource::collection($preguntas),
        ]);
    }

    public function store(StorePreguntaRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $puntos = match($request->dificultad) {
                'facil' => 1,
                'medio' => 2,
                'dificil' => 3,
                default => 1,
            };

            $pregunta = Pregunta::create([
                'texto_pregunta' => $request->texto_pregunta,
                'dificultad' => $request->dificultad,
                'puntos' => $puntos,
            ]);

            foreach ($request->opciones as $opcionData) {
                OpcionPregunta::create([
                    'pregunta_id' => $pregunta->id,
                    'texto_opcion' => $opcionData['texto_opcion'],
                    'es_correcta' => $opcionData['es_correcta'],
                ]);
            }

            DB::commit();

            $pregunta->load('opciones');

            return response()->json([
                'mensaje' => 'Pregunta creada exitosamente',
                'pregunta' => new PreguntaAdminResource($pregunta),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al crear la pregunta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Pregunta $pregunta): JsonResponse
    {
        $pregunta->load('opciones');

        return response()->json([
            'mensaje' => 'Pregunta recuperada exitosamente',
            'pregunta' => new PreguntaAdminResource($pregunta),
        ]);
    }

    public function update(UpdatePreguntaRequest $request, Pregunta $pregunta): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            if (isset($validated['dificultad'])) {
                $validated['puntos'] = match($validated['dificultad']) {
                    'facil' => 1,
                    'medio' => 2,
                    'dificil' => 3,
                    default => $pregunta->puntos,
                };
            }

            $pregunta->update([
                'texto_pregunta' => $validated['texto_pregunta'] ?? $pregunta->texto_pregunta,
                'dificultad' => $validated['dificultad'] ?? $pregunta->dificultad,
                'puntos' => $validated['puntos'] ?? $pregunta->puntos,
            ]);

            if (isset($validated['opciones'])) {
                $pregunta->opciones()->delete();

                foreach ($validated['opciones'] as $opcionData) {
                    OpcionPregunta::create([
                        'pregunta_id' => $pregunta->id,
                        'texto_opcion' => $opcionData['texto_opcion'],
                        'es_correcta' => $opcionData['es_correcta'],
                    ]);
                }
            }

            DB::commit();

            $pregunta->load('opciones');

            return response()->json([
                'mensaje' => 'Pregunta actualizada exitosamente',
                'pregunta' => new PreguntaAdminResource($pregunta),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al actualizar la pregunta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Pregunta $pregunta): JsonResponse
    {
        DB::beginTransaction();
        try {
            $pregunta->opciones()->delete();
            $pregunta->delete();

            DB::commit();

            return response()->json([
                'mensaje' => 'Pregunta eliminada exitosamente',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al eliminar la pregunta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
