<?php

namespace Database\Seeders;

use App\Models\Trivia;
use App\Models\Pregunta;
use App\Models\User;
use Illuminate\Database\Seeder;

class TriviaSeeder extends Seeder
{
    public function run(): void
    {
        $trivia1 = Trivia::create([
            'nombre' => 'Fundamentos de Recursos Humanos',
            'descripcion' => 'Una trivia básica sobre conceptos fundamentales de recursos humanos. Ideal para principiantes.',
            'activa' => true,
        ]);
        $preguntasFaciles = Pregunta::where('dificultad', 'facil')->take(3)->get();
        $preguntasMedias = Pregunta::where('dificultad', 'medio')->take(2)->get();

        $orden = 1;
        foreach ($preguntasFaciles as $pregunta) {
            $trivia1->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }
        foreach ($preguntasMedias as $pregunta) {
            $trivia1->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }

        $jugadores = User::where('rol', 'jugador')->take(4)->get();
        foreach ($jugadores as $jugador) {
            $trivia1->usuarios()->attach($jugador->id);
        }

        $trivia2 = Trivia::create([
            'nombre' => 'Gestión de Talento Intermedio',
            'descripcion' => 'Profundiza en conceptos de gestión de talento y evaluación de desempeño.',
            'activa' => true,
        ]);

        $preguntasMedias = Pregunta::where('dificultad', 'medio')->skip(2)->take(3)->get();
        $preguntasDificiles = Pregunta::where('dificultad', 'dificil')->take(2)->get();

        $orden = 1;
        foreach ($preguntasMedias as $pregunta) {
            $trivia2->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }
        foreach ($preguntasDificiles as $pregunta) {
            $trivia2->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }

        $jugadores = User::where('rol', 'jugador')->skip(3)->take(4)->get();
        foreach ($jugadores as $jugador) {
            $trivia2->usuarios()->attach($jugador->id);
        }

        $trivia3 = Trivia::create([
            'nombre' => 'Experto en Recursos Humanos',
            'descripcion' => 'El desafío definitivo para expertos en RRHH. Incluye teorías avanzadas y mejores prácticas.',
            'activa' => true,
        ]);

        $preguntasFaciles = Pregunta::where('dificultad', 'facil')->skip(3)->take(2)->get();
        $preguntasMedias = Pregunta::where('dificultad', 'medio')->skip(3)->take(2)->get();
        $preguntasDificiles = Pregunta::where('dificultad', 'dificil')->skip(2)->take(3)->get();

        $orden = 1;
        foreach ($preguntasFaciles as $pregunta) {
            $trivia3->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }
        foreach ($preguntasMedias as $pregunta) {
            $trivia3->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }
        foreach ($preguntasDificiles as $pregunta) {
            $trivia3->preguntas()->attach($pregunta->id, ['orden' => $orden++]);
        }

        $jugadores = User::where('rol', 'jugador')->get();
        foreach ($jugadores as $jugador) {
            $trivia3->usuarios()->attach($jugador->id);
        }
    }
}
