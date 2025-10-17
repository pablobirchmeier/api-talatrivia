<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Cada respuesta que da un usuario a una pregunta
class RespuestaUsuario extends Model
{
    use HasFactory;

    protected $table = 'respuestas_usuarios';

    protected $fillable = [
        'trivia_usuario_id',     // A qué partida pertenece
        'pregunta_id',           // Qué pregunta respondió
        'opcion_pregunta_id',    // Qué opción eligió
        'es_correcta',           // ¿Acertó?
        'puntos_obtenidos',      // Cuántos puntos ganó
    ];

    protected $casts = [
        'trivia_usuario_id' => 'integer',
        'pregunta_id' => 'integer',
        'opcion_pregunta_id' => 'integer',
        'es_correcta' => 'boolean',
        'puntos_obtenidos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // A qué partida pertenece esta respuesta
    public function triviaUsuario()
    {
        return $this->belongsTo(TriviaUsuario::class, 'trivia_usuario_id');
    }

    // Qué pregunta respondió
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    // Qué opción eligió
    public function opcionPregunta()
    {
        return $this->belongsTo(OpcionPregunta::class, 'opcion_pregunta_id');
    }
}
