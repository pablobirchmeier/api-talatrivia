<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trivia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'trivias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activa',
    ];

    protected $casts = [
        'activa' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function preguntas()
    {
        return $this->belongsToMany(Pregunta::class, 'trivia_preguntas', 'trivia_id', 'pregunta_id')
            ->withPivot('orden')
            ->withTimestamps()
            ->orderBy('trivia_preguntas.orden');
    }

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'trivia_usuarios', 'trivia_id', 'user_id')
            ->withPivot('puntaje', 'completada', 'iniciada_en', 'completada_en')
            ->withTimestamps();
    }

    public function participaciones()
    {
        return $this->hasMany(TriviaUsuario::class, 'trivia_id');
    }

    public function ranking()
    {
        return $this->hasMany(TriviaUsuario::class, 'trivia_id')
            ->where('completada', true)
            ->orderBy('puntaje', 'desc')
            ->orderBy('completada_en', 'asc');
    }
}
