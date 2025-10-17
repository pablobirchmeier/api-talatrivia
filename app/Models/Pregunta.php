<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Una pregunta de trivia con sus opciones
class Pregunta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'preguntas';

    protected $fillable = [
        'texto_pregunta',    
        'dificultad',        // facil, medio, dificil
        'puntos',            // 1, 2 o 3 puntos
    ];

    protected $casts = [
        'puntos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Las opciones de respuesta (A, B, C, D)
    public function opciones()
    {
        return $this->hasMany(OpcionPregunta::class, 'pregunta_id');
    }

    // En qué trivias está esta pregunta
    public function trivias()
    {
        return $this->belongsToMany(Trivia::class, 'trivia_preguntas', 'pregunta_id', 'trivia_id')
            ->withPivot('orden')
            ->withTimestamps()
            ->orderBy('trivia_preguntas.orden');
    }

    // Todas las respuestas que han dado los usuarios
    public function respuestasUsuarios()
    {
        return $this->hasMany(RespuestaUsuario::class, 'pregunta_id');
    }

    // Cual es la opción correcta
    public function opcionCorrecta()
    {
        return $this->hasOne(OpcionPregunta::class, 'pregunta_id')->where('es_correcta', true);
    }
}
