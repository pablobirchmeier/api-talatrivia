<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipacionController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\TriviaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// SIN LOGIN 
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register'); 
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');          
});

// CON LOGIN (necesitas estar autenticado)
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');   
        Route::get('/me', [AuthController::class, 'me'])->name('auth.me');               // Mis datos
    });

    // Jugar trivias
    Route::prefix('participacion')->group(function () {
        Route::get('/mis-trivias', [ParticipacionController::class, 'misTrivias'])       // Mis trivias asignadas
            ->name('participacion.mis-trivias');

        Route::post('/trivias/{trivia}/iniciar', [ParticipacionController::class, 'iniciarTrivia'])  // Empezar a jugar
            ->name('participacion.iniciar');

        Route::post('/trivias/{trivia}/preguntas/{pregunta}/responder', [ParticipacionController::class, 'responderPregunta'])  // Responder pregunta
            ->name('participacion.responder');

        Route::get('/trivias/{trivia}/progreso', [ParticipacionController::class, 'progreso'])  // Ver mi progreso
            ->name('participacion.progreso');
    });

    Route::get('/trivias/{trivia}/ranking', [ParticipacionController::class, 'ranking'])  // Ver ranking
        ->name('trivias.ranking');

    // Ver trivias
    Route::get('/trivias', [TriviaController::class, 'index'])->name('trivias.index');           // Listar todas
    Route::get('/trivias/{trivia}', [TriviaController::class, 'show'])->name('trivias.show');   // Ver una

    // Usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');          // Listar usuarios
    Route::get('/usuarios/{user}', [UserController::class, 'show'])->name('usuarios.show');     // Ver uno
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update'); // Editar

    // ADMIN: Preguntas (crear, editar, borrar)
    Route::apiResource('preguntas', PreguntaController::class);

    // ADMIN: Trivias (crear, editar, borrar)
    Route::apiResource('trivias', TriviaController::class)->except(['index', 'show']);

    // ADMIN: Asignar/quitar usuarios de trivias
    Route::post('/trivias/{trivia}/asignar-usuarios', [TriviaController::class, 'asignarUsuarios'])
        ->name('trivias.asignar-usuarios');

    Route::post('/trivias/{trivia}/remover-usuarios', [TriviaController::class, 'removerUsuarios'])
        ->name('trivias.remover-usuarios');

    // ADMIN: Borrar usuario
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->name('usuarios.destroy');
});
