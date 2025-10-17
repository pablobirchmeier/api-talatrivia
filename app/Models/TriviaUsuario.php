<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Cuando un usuario juega una trivia, se guarda aquí su progreso
class TriviaUsuario extends Model
{
    use HasFactory;

    protected $table = 'trivia_usuarios';

    protected $fillable = [
        'trivia_id',
        'user_id',
        'puntaje',           // Puntos acumulados
        'completada',        // ¿Ya terminó de responder todo?
        'iniciada_en',       // Cuándo empezó
        'completada_en',     // Cuándo terminó
    ];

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

    // Qué trivia está jugando
    public function trivia()
    {
        return $this->belongsTo(Trivia::class, 'trivia_id');
    }

    // Quién está jugando
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Todas las respuestas que dio en esta partida
    public function respuestas()
    {
        return $this->hasMany(RespuestaUsuario::class, 'trivia_usuario_id');
    }
}
