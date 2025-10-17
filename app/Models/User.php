<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// Los usuarios del sistema (pueden ser admin o jugador)
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',              // 'admin' o 'jugador'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Trivias que tiene asignadas
    public function trivias()
    {
        return $this->belongsToMany(Trivia::class, 'trivia_usuarios', 'user_id', 'trivia_id')
            ->withPivot('puntaje', 'completada', 'iniciada_en', 'completada_en')
            ->withTimestamps();
    }

    // Todas sus partidas
    public function participaciones()
    {
        return $this->hasMany(TriviaUsuario::class, 'user_id');
    }

    // ¿Es administrador?
    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    // ¿Es jugador?
    public function esJugador(): bool
    {
        return $this->rol === 'jugador';
    }
}
