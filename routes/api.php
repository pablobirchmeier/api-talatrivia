<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipacionController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\TriviaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// RUTAS PÚBLICAS (Sin autenticación)

// Autenticación
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

// Auth
Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('auth.me');
    });

    // RUTAS DE JUGADORES

    Route::prefix('participacion')->group(function () {
        Route::get('/mis-trivias', [ParticipacionController::class, 'misTrivias'])
            ->name('participacion.mis-trivias');

        Route::post('/trivias/{trivia}/iniciar', [ParticipacionController::class, 'iniciarTrivia'])
            ->name('participacion.iniciar');

        Route::post('/trivias/{trivia}/preguntas/{pregunta}/responder', [ParticipacionController::class, 'responderPregunta'])
            ->name('participacion.responder');

        Route::get('/trivias/{trivia}/progreso', [ParticipacionController::class, 'progreso'])
            ->name('participacion.progreso');
    });

    // Rankings
    Route::get('/trivias/{trivia}/ranking', [ParticipacionController::class, 'ranking'])
        ->name('trivias.ranking');

    // Trivias
    Route::get('/trivias', [TriviaController::class, 'index'])->name('trivias.index');
    Route::get('/trivias/{trivia}', [TriviaController::class, 'show'])->name('trivias.show');

    // Usuarios - Lectura y actualización propia
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/{user}', [UserController::class, 'show'])->name('usuarios.show');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update');

    // RUTAS DE ADMINISTRADOR
    Route::apiResource('preguntas', PreguntaController::class);
    Route::apiResource('trivias', TriviaController::class)->except(['index', 'show']);

    Route::post('/trivias/{trivia}/asignar-usuarios', [TriviaController::class, 'asignarUsuarios'])
        ->name('trivias.asignar-usuarios');

    Route::post('/trivias/{trivia}/remover-usuarios', [TriviaController::class, 'removerUsuarios'])
        ->name('trivias.remover-usuarios');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->name('usuarios.destroy');
});
