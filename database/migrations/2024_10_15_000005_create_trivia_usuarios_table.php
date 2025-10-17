<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trivia_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trivia_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('puntaje')->default(0);
            $table->boolean('completada')->default(false);
            $table->timestamp('iniciada_en')->nullable();
            $table->timestamp('completada_en')->nullable();
            $table->timestamps();

            $table->unique(['trivia_id', 'user_id']);
            $table->index('trivia_id');
            $table->index('user_id');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('trivia_usuarios');
    }
};
