<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trivia_usuario_id');
            $table->unsignedBigInteger('pregunta_id');
            $table->unsignedBigInteger('opcion_pregunta_id');
            $table->boolean('es_correcta')->default(false);
            $table->integer('puntos_obtenidos')->default(0);
            $table->timestamps();
            $table->unique(['trivia_usuario_id', 'pregunta_id']);
            $table->index('trivia_usuario_id');
            $table->index('pregunta_id');
            $table->index('opcion_pregunta_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_usuarios');
    }
};
