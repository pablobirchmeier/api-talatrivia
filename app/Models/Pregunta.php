<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pregunta extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'preguntas';

    protected $fillable = [
        'texto_pregunta',
        'dificultad',
        'puntos',
    ];

    protected $casts = [
        'puntos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function opciones()
    {
        return $this->hasMany(OpcionPregunta::class, 'pregunta_id');
    }

    public function trivias()
    {
        return $this->belongsToMany(Trivia::class, 'trivia_preguntas', 'pregunta_id', 'trivia_id')
            ->withPivot('orden')
            ->withTimestamps()
            ->orderBy('trivia_preguntas.orden');
    }

    public function respuestasUsuarios()
    {
        return $this->hasMany(RespuestaUsuario::class, 'pregunta_id');
    }

    public function opcionCorrecta()
    {
        return $this->hasOne(OpcionPregunta::class, 'pregunta_id')->where('es_correcta', true);
    }
}
