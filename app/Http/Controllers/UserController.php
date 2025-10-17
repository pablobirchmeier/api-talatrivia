<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Manejo de usuarios del sistema
 * Admins pueden hacer todo, jugadores solo editar su propio perfil
 */
class UserController extends Controller
{
    // Lista todos los usuarios con filtro opcional por rol
    public function index(Request $request): JsonResponse
    {
        $query = User::query();

        // Filtrar por rol si se pide (admin o jugador)
        if ($request->has('rol')) {
            $query->where('rol', $request->rol);
        }

        $usuarios = $query->paginate(15);

        return response()->json([
            'mensaje' => 'Lista de usuarios recuperada exitosamente',
            'usuarios' => UserResource::collection($usuarios),
            'paginacion' => [
                'total' => $usuarios->total(),
                'por_pagina' => $usuarios->perPage(),
                'pagina_actual' => $usuarios->currentPage(),
                'ultima_pagina' => $usuarios->lastPage(),
            ],
        ]);
    }

    // Muestra los datos de un usuario específico
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'mensaje' => 'Usuario recuperado exitosamente',
            'usuario' => new UserResource($user),
        ]);
    }

    // Actualiza los datos de un usuario
    // Solo admins pueden editar cualquier usuario, los demás solo pueden editarse a sí mismos
    public function update(Request $request, User $user): JsonResponse
    {
        // Si no eres admin y no eres tú mismo, no puedes editar
        if (!$request->user()->esAdmin() && $request->user()->id !== $user->id) {
            return response()->json([
                'mensaje' => 'No tienes permisos para actualizar este usuario',
            ], 403);
        }

        $validated = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $user->id],
            'rol' => ['sometimes', 'in:admin,jugador'],
        ]);

        // Los jugadores no pueden cambiar su propio rol (solo admins)
        if (isset($validated['rol']) && !$request->user()->esAdmin()) {
            unset($validated['rol']);
        }

        $user->update($validated);

        return response()->json([
            'mensaje' => 'Usuario actualizado exitosamente',
            'usuario' => new UserResource($user),
        ]);
    }

    // Elimina un usuario (solo admins)
    public function destroy(Request $request, User $user): JsonResponse
    {
        if (!$request->user()->esAdmin()) {
            return response()->json([
                'mensaje' => 'No tienes permisos para eliminar usuarios',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'mensaje' => 'Usuario eliminado exitosamente',
        ]);
    }
}
