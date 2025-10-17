<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTriviaRequest;
use App\Http\Requests\UpdateTriviaRequest;
use App\Http\Resources\TriviaAdminResource;
use App\Http\Resources\TriviaResource;
use App\Models\Trivia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Gestiona las trivias - crear, editar, listar y asignar usuarios
 */
class TriviaController extends Controller
{
    // Obtiene el listado de trivias
    // Los jugadores solo ven las activas, los admins ven todas
    public function index(Request $request): JsonResponse
    {
        $query = Trivia::with(['preguntas', 'usuarios']);

        // Si no eres admin, solo ves las trivias activas
        if (!$request->user()->esAdmin()) {
            $query->where('activa', true);
        }

        // Filtro opcional por estado activa/inactiva
        if ($request->has('activa')) {
            $query->where('activa', $request->boolean('activa'));
        }

        $trivias = $query->paginate(15);

        // Los admins ven más info que los jugadores
        $resourceClass = $request->user()->esAdmin() ? TriviaAdminResource::class : TriviaResource::class;

        return response()->json([
            'mensaje' => 'Lista de trivias recuperada exitosamente',
            'trivias' => $resourceClass::collection($trivias),
            'paginacion' => [
                'total' => $trivias->total(),
                'por_pagina' => $trivias->perPage(),
                'pagina_actual' => $trivias->currentPage(),
                'ultima_pagina' => $trivias->lastPage(),
            ],
        ]);
    }

    // Crea una nueva trivia con sus preguntas y usuarios asignados
    public function store(StoreTriviaRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            // Primero creamos la trivia básica
            $trivia = Trivia::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'activa' => $request->activa ?? true,
            ]);

            // Luego le pegamos las preguntas con su orden
            $preguntas = [];
            foreach ($request->preguntas as $index => $preguntaId) {
                $preguntas[$preguntaId] = ['orden' => $index + 1];
            }
            $trivia->preguntas()->attach($preguntas);

            // Y si mandaron usuarios, se los asignamos
            if ($request->has('usuarios')) {
                $trivia->usuarios()->attach($request->usuarios);
            }

            DB::commit();

            $trivia->load(['preguntas', 'usuarios']);

            return response()->json([
                'mensaje' => 'Trivia creada exitosamente',
                'trivia' => new TriviaAdminResource($trivia),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al crear la trivia',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Muestra una trivia específica con todas sus preguntas y opciones
    public function show(Request $request, Trivia $trivia): JsonResponse
    {
        $trivia->load(['preguntas.opciones', 'usuarios']);

        // Dependiendo del rol, mostramos más o menos información
        $resource = $request->user()->esAdmin()
            ? new TriviaAdminResource($trivia)
            : new TriviaResource($trivia);

        return response()->json([
            'mensaje' => 'Trivia recuperada exitosamente',
            'trivia' => $resource,
        ]);
    }

    // Actualiza los datos de una trivia
    public function update(UpdateTriviaRequest $request, Trivia $trivia): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            // Actualizamos solo lo que venga en el request
            $trivia->update([
                'nombre' => $validated['nombre'] ?? $trivia->nombre,
                'descripcion' => $validated['descripcion'] ?? $trivia->descripcion,
                'activa' => $validated['activa'] ?? $trivia->activa,
            ]);

            // Si mandaron preguntas nuevas, reemplazamos todas
            if (isset($validated['preguntas'])) {
                $preguntas = [];
                foreach ($validated['preguntas'] as $index => $preguntaId) {
                    $preguntas[$preguntaId] = ['orden' => $index + 1];
                }
                $trivia->preguntas()->sync($preguntas);
            }

            // Mismo con usuarios
            if (isset($validated['usuarios'])) {
                $trivia->usuarios()->sync($validated['usuarios']);
            }

            DB::commit();

            $trivia->load(['preguntas', 'usuarios']);

            return response()->json([
                'mensaje' => 'Trivia actualizada exitosamente',
                'trivia' => new TriviaAdminResource($trivia),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al actualizar la trivia',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Elimina una trivia (soft delete, no se borra de verdad)
    public function destroy(Trivia $trivia): JsonResponse
    {
        $trivia->delete();

        return response()->json([
            'mensaje' => 'Trivia eliminada exitosamente',
        ]);
    }

    // Agrega usuarios a una trivia sin borrar los que ya tenía
    public function asignarUsuarios(Request $request, Trivia $trivia): JsonResponse
    {
        $validated = $request->validate([
            'usuarios' => ['required', 'array', 'min:1'],
            'usuarios.*' => ['required', 'integer', 'exists:users,id'],
        ]);

        // syncWithoutDetaching = añade sin borrar los existentes
        $trivia->usuarios()->syncWithoutDetaching($validated['usuarios']);

        $trivia->load('usuarios');

        return response()->json([
            'mensaje' => 'Usuarios asignados exitosamente',
            'trivia' => new TriviaAdminResource($trivia),
        ]);
    }

    // Quita usuarios de una trivia
    public function removerUsuarios(Request $request, Trivia $trivia): JsonResponse
    {
        $validated = $request->validate([
            'usuarios' => ['required', 'array', 'min:1'],
            'usuarios.*' => ['required', 'integer', 'exists:users,id'],
        ]);

        $trivia->usuarios()->detach($validated['usuarios']);

        $trivia->load('usuarios');

        return response()->json([
            'mensaje' => 'Usuarios removidos exitosamente',
            'trivia' => new TriviaAdminResource($trivia),
        ]);
    }
}
