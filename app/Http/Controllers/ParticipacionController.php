<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitRespuestaRequest;
use App\Http\Resources\ParticipacionResource;
use App\Http\Resources\PreguntaResource;
use App\Http\Resources\RankingResource;
use App\Http\Resources\RespuestaResource;
use App\Models\OpcionPregunta;
use App\Models\Pregunta;
use App\Models\RespuestaUsuario;
use App\Models\Trivia;
use App\Models\TriviaUsuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Aquí pasa toda la magia del juego
 * Los jugadores inician trivias, responden preguntas y ven sus resultados
 */
class ParticipacionController extends Controller
{
    // Muestra todas las trivias asignadas al usuario actual
    public function misTrivias(Request $request): JsonResponse
    {
        $participaciones = TriviaUsuario::with(['trivia.preguntas'])
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json([
            'mensaje' => 'Trivias asignadas recuperadas exitosamente',
            'participaciones' => ParticipacionResource::collection($participaciones),
        ]);
    }

    // Inicia una trivia para el usuario
    // Si ya la empezó antes, no la vuelve a iniciar
    public function iniciarTrivia(Request $request, Trivia $trivia): JsonResponse
    {
        $usuario = $request->user();

        // Verificamos que la trivia esté activa
        if (!$trivia->activa) {
            return response()->json([
                'mensaje' => 'Esta trivia no está activa',
            ], 403);
        }

        // Buscamos o creamos la participación
        $participacion = TriviaUsuario::firstOrCreate(
            [
                'trivia_id' => $trivia->id,
                'user_id' => $usuario->id,
            ],
            [
                'iniciada_en' => now(),
            ]
        );

        // Si ya la completaste, no puedes volver a jugarla
        if ($participacion->completada) {
            return response()->json([
                'mensaje' => 'Ya has completado esta trivia',
                'participacion' => new ParticipacionResource($participacion->load('trivia')),
            ], 400);
        }

        // Si por alguna razón no tiene fecha de inicio, se la ponemos
        if (!$participacion->iniciada_en) {
            $participacion->update(['iniciada_en' => now()]);
        }

        $trivia->load(['preguntas.opciones']);

        return response()->json([
            'mensaje' => 'Trivia iniciada exitosamente',
            'participacion' => new ParticipacionResource($participacion->load('trivia')),
            'preguntas' => PreguntaResource::collection($trivia->preguntas),
        ]);
    }

    // Registra la respuesta del usuario a una pregunta
    // Calcula si es correcta, suma puntos y verifica si completó la trivia
    public function responderPregunta(
        SubmitRespuestaRequest $request,
        Trivia $trivia,
        Pregunta $pregunta
    ): JsonResponse {
        $usuario = $request->user();

        // Buscamos la participación del usuario en esta trivia
        $participacion = TriviaUsuario::where('trivia_id', $trivia->id)
            ->where('user_id', $usuario->id)
            ->first();

        if (!$participacion) {
            return response()->json([
                'mensaje' => 'No tienes una participación activa en esta trivia',
            ], 403);
        }

        if ($participacion->completada) {
            return response()->json([
                'mensaje' => 'Ya has completado esta trivia',
            ], 400);
        }

        // Verificamos que la pregunta pertenezca a esta trivia
        if (!$trivia->preguntas()->where('pregunta_id', $pregunta->id)->exists()) {
            return response()->json([
                'mensaje' => 'Esta pregunta no pertenece a la trivia',
            ], 400);
        }

        // No puedes responder dos veces la misma pregunta
        $respuestaExistente = RespuestaUsuario::where('trivia_usuario_id', $participacion->id)
            ->where('pregunta_id', $pregunta->id)
            ->first();

        if ($respuestaExistente) {
            return response()->json([
                'mensaje' => 'Ya has respondido esta pregunta',
                'respuesta' => new RespuestaResource($respuestaExistente),
            ], 400);
        }

        $opcionSeleccionada = OpcionPregunta::find($request->opcion_pregunta_id);

        // Verificamos que la opción sea de esta pregunta
        if (!$opcionSeleccionada || $opcionSeleccionada->pregunta_id !== $pregunta->id) {
            return response()->json([
                'mensaje' => 'La opción seleccionada no pertenece a esta pregunta',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Verificamos si la respuesta es correcta y calculamos puntos
            $esCorrecta = $opcionSeleccionada->es_correcta;
            $puntosObtenidos = $esCorrecta ? $pregunta->puntos : 0;

            // Guardamos la respuesta
            $respuesta = RespuestaUsuario::create([
                'trivia_usuario_id' => $participacion->id,
                'pregunta_id' => $pregunta->id,
                'opcion_pregunta_id' => $opcionSeleccionada->id,
                'es_correcta' => $esCorrecta,
                'puntos_obtenidos' => $puntosObtenidos,
            ]);

            // Sumamos los puntos al puntaje total
            $participacion->increment('puntaje', $puntosObtenidos);

            // Revisamos si ya completó todas las preguntas
            $totalPreguntas = $trivia->preguntas()->count();
            $preguntasRespondidas = RespuestaUsuario::where('trivia_usuario_id', $participacion->id)->count();

            if ($preguntasRespondidas >= $totalPreguntas) {
                $participacion->update([
                    'completada' => true,
                    'completada_en' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'mensaje' => 'Respuesta registrada exitosamente',
                'respuesta' => new RespuestaResource($respuesta),
                'puntaje_actual' => $participacion->puntaje,
                'trivia_completada' => $participacion->completada,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'mensaje' => 'Error al registrar la respuesta',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Muestra el ranking de una trivia
    // Ordenado por puntaje (más alto primero) y tiempo (más rápido primero si hay empate)
    public function ranking(Trivia $trivia): JsonResponse
    {
        $ranking = TriviaUsuario::with('usuario')
            ->where('trivia_id', $trivia->id)
            ->where('completada', true)
            ->orderBy('puntaje', 'desc')
            ->orderBy('completada_en', 'asc')
            ->get();

        // Le agregamos la posición a cada uno
        $rankingConPosicion = $ranking->map(function ($item, $index) {
            $item->additional = ['posicion' => $index + 1];
            return $item;
        });

        return response()->json([
            'mensaje' => 'Ranking recuperado exitosamente',
            'trivia' => [
                'id' => $trivia->id,
                'nombre' => $trivia->nombre,
            ],
            'ranking' => RankingResource::collection($rankingConPosicion),
        ]);
    }

    // Muestra el progreso del usuario en una trivia específica
    public function progreso(Request $request, Trivia $trivia): JsonResponse
    {
        $participacion = TriviaUsuario::with(['respuestas', 'trivia.preguntas'])
            ->where('trivia_id', $trivia->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$participacion) {
            return response()->json([
                'mensaje' => 'No tienes una participación en esta trivia',
            ], 404);
        }

        $totalPreguntas = $trivia->preguntas()->count();
        $preguntasRespondidas = $participacion->respuestas()->count();

        return response()->json([
            'mensaje' => 'Progreso recuperado exitosamente',
            'participacion' => new ParticipacionResource($participacion),
            'progreso' => [
                'total_preguntas' => $totalPreguntas,
                'preguntas_respondidas' => $preguntasRespondidas,
                'preguntas_pendientes' => $totalPreguntas - $preguntasRespondidas,
                'porcentaje_completado' => $totalPreguntas > 0 ? round(($preguntasRespondidas / $totalPreguntas) * 100, 2) : 0,
            ],
        ]);
    }
}
