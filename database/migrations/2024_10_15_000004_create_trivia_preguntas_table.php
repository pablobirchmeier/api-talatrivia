<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trivia_preguntas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trivia_id');
            $table->unsignedBigInteger('pregunta_id');
            $table->integer('orden')->default(0);
            $table->timestamps();
            $table->unique(['trivia_id', 'pregunta_id']);
            $table->index('trivia_id');
            $table->index('pregunta_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trivia_preguntas');
    }
};
