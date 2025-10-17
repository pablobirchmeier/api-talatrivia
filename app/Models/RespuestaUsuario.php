<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo RespuestaUsuario
 *
 * Almacena las respuestas de los usuarios a las preguntas de una trivia.
 * Registra si la respuesta fue correcta y los puntos obtenidos.
 */
class RespuestaUsuario extends Model
{
    use HasFactory;

    protected $table = 'respuestas_usuarios';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'trivia_usuario_id',
        'pregunta_id',
        'opcion_pregunta_id',
        'es_correcta',
        'puntos_obtenidos',
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'trivia_usuario_id' => 'integer',
        'pregunta_id' => 'integer',
        'opcion_pregunta_id' => 'integer',
        'es_correcta' => 'boolean',
        'puntos_obtenidos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una respuesta pertenece a una participación de usuario en trivia
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function triviaUsuario()
    {
        return $this->belongsTo(TriviaUsuario::class, 'trivia_usuario_id');
    }

    /**
     * Relación: Una respuesta pertenece a una pregunta
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    /**
     * Relación: Una respuesta pertenece a una opción de pregunta
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function opcionPregunta()
    {
        return $this->belongsTo(OpcionPregunta::class, 'opcion_pregunta_id');
    }
}
