<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol',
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

    public function trivias()
    {
        return $this->belongsToMany(Trivia::class, 'trivia_usuarios', 'user_id', 'trivia_id')
            ->withPivot('puntaje', 'completada', 'iniciada_en', 'completada_en')
            ->withTimestamps();
    }

    public function participaciones()
    {
        return $this->hasMany(TriviaUsuario::class, 'user_id');
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function esJugador(): bool
    {
        return $this->rol === 'jugador';
    }
}
