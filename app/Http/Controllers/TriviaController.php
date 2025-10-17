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

class TriviaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Trivia::with(['preguntas', 'usuarios']);

        if (!$request->user()->esAdmin()) {
            $query->where('activa', true);
        }

        if ($request->has('activa')) {
            $query->where('activa', $request->boolean('activa'));
        }

        $trivias = $query->paginate(15);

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

    public function store(StoreTriviaRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $trivia = Trivia::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'activa' => $request->activa ?? true,
            ]);

            $preguntas = [];
            foreach ($request->preguntas as $index => $preguntaId) {
                $preguntas[$preguntaId] = ['orden' => $index + 1];
            }
            $trivia->preguntas()->attach($preguntas);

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

    public function show(Request $request, Trivia $trivia): JsonResponse
    {
        $trivia->load(['preguntas.opciones', 'usuarios']);

        $resource = $request->user()->esAdmin()
            ? new TriviaAdminResource($trivia)
            : new TriviaResource($trivia);

        return response()->json([
            'mensaje' => 'Trivia recuperada exitosamente',
            'trivia' => $resource,
        ]);
    }

    public function update(UpdateTriviaRequest $request, Trivia $trivia): JsonResponse
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            $trivia->update([
                'nombre' => $validated['nombre'] ?? $trivia->nombre,
                'descripcion' => $validated['descripcion'] ?? $trivia->descripcion,
                'activa' => $validated['activa'] ?? $trivia->activa,
            ]);

            if (isset($validated['preguntas'])) {
                $preguntas = [];
                foreach ($validated['preguntas'] as $index => $preguntaId) {
                    $preguntas[$preguntaId] = ['orden' => $index + 1];
                }
                $trivia->preguntas()->sync($preguntas);
            }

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

    public function destroy(Trivia $trivia): JsonResponse
    {
        $trivia->delete();

        return response()->json([
            'mensaje' => 'Trivia eliminada exitosamente',
        ]);
    }

    public function asignarUsuarios(Request $request, Trivia $trivia): JsonResponse
    {
        $validated = $request->validate([
            'usuarios' => ['required', 'array', 'min:1'],
            'usuarios.*' => ['required', 'integer', 'exists:users,id'],
        ]);

        $trivia->usuarios()->syncWithoutDetaching($validated['usuarios']);

        $trivia->load('usuarios');

        return response()->json([
            'mensaje' => 'Usuarios asignados exitosamente',
            'trivia' => new TriviaAdminResource($trivia),
        ]);
    }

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
