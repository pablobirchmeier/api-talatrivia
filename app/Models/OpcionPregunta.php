<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo OpcionPregunta
 *
 * Representa una opción de respuesta para una pregunta.
 * Solo una opción puede ser marcada como correcta por pregunta.
 */
class OpcionPregunta extends Model
{
    use HasFactory;

    protected $table = 'opciones_pregunta';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pregunta_id',
        'texto_opcion',
        'es_correcta',
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'pregunta_id' => 'integer',
        'es_correcta' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una opción pertenece a una pregunta
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    /**
     * Relación: Una opción puede tener muchas respuestas de usuarios
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function respuestasUsuarios()
    {
        return $this->hasMany(RespuestaUsuario::class, 'opcion_pregunta_id');
    }
}
