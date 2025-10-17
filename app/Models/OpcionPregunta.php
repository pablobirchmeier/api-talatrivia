<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Una opción es una respuesta posible para una pregunta (A, B, C, D...)
class OpcionPregunta extends Model
{
    use HasFactory;

    protected $table = 'opciones_pregunta';

    protected $fillable = [
        'pregunta_id',
        'texto_opcion',      // El texto de la opción
        'es_correcta',       // true = es la respuesta correcta
    ];

    protected $casts = [
        'pregunta_id' => 'integer',
        'es_correcta' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }

    // Qué usuarios eligieron esta opción
    public function respuestasUsuarios()
    {
        return $this->hasMany(RespuestaUsuario::class, 'opcion_pregunta_id');
    }
}
