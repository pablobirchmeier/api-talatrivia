<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo TriviaUsuario
 *
 * Tabla pivote que relaciona trivias con usuarios.
 * Almacena el progreso y puntaje de cada usuario en cada trivia.
 */
class TriviaUsuario extends Model
{
    use HasFactory;

    protected $table = 'trivia_usuarios';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'trivia_id',
        'user_id',
        'puntaje',
        'completada',
        'iniciada_en',
        'completada_en',
    ];

    /**
     * Los atributos que deben ser casteados.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'trivia_id' => 'integer',
        'user_id' => 'integer',
        'puntaje' => 'integer',
        'completada' => 'boolean',
        'iniciada_en' => 'datetime',
        'completada_en' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una participación pertenece a una trivia
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function trivia()
    {
        return $this->belongsTo(Trivia::class, 'trivia_id');
    }

    /**
     * Relación: Una participación pertenece a un usuario
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación: Una participación tiene muchas respuestas
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function respuestas()
    {
        return $this->hasMany(RespuestaUsuario::class, 'trivia_usuario_id');
    }
}
