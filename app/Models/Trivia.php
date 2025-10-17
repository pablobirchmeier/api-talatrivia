<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Una trivia = un juego con varias preguntas
class Trivia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'trivias';

    protected $fillable = [
        'nombre',            // "Trivia de Geografía"
        'descripcion',       // Descripción opcional
        'activa',            // true = se puede jugar, false = desactivada
    ];

    protected $casts = [
        'activa' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Todas las preguntas de esta trivia (en orden)
    public function preguntas()
    {
        return $this->belongsToMany(Pregunta::class, 'trivia_preguntas', 'trivia_id', 'pregunta_id')
            ->withPivot('orden')
            ->withTimestamps()
            ->orderBy('trivia_preguntas.orden');
    }

    // Qué usuarios tienen asignada esta trivia
    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'trivia_usuarios', 'trivia_id', 'user_id')
            ->withPivot('puntaje', 'completada', 'iniciada_en', 'completada_en')
            ->withTimestamps();
    }

    // Todas las participaciones (jugadas)
    public function participaciones()
    {
        return $this->hasMany(TriviaUsuario::class, 'trivia_id');
    }

    // El ranking de esta trivia (solo los que terminaron)
    public function ranking()
    {
        return $this->hasMany(TriviaUsuario::class, 'trivia_id')
            ->where('completada', true)
            ->orderBy('puntaje', 'desc')
            ->orderBy('completada_en', 'asc');
    }
}
