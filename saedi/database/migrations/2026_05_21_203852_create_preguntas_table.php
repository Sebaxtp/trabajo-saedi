<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla preguntas
 * 
 * Almacena las preguntas de cada encuesta.
 * Tipos: multiple (opción múltiple), likert (escala 1-5), abierta (texto libre).
 * El campo 'opciones' (JSON) guarda las alternativas para preguntas de tipo multiple.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained()->onDelete('cascade');
            $table->string('enunciado');
            $table->enum('tipo', ['multiple', 'likert', 'abierta']);
            $table->json('opciones')->nullable();
            $table->integer('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
};