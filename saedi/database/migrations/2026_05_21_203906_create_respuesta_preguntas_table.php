
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla respuestas_pregunta
 * 
 * Almacena la respuesta individual a cada pregunta dentro de un intento.
 * El campo 'valor' guarda el texto de respuesta abierta, la opción
 * seleccionada o el valor numérico de la escala Likert.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas_pregunta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respuesta_encuesta_id')->constrained('respuestas_encuesta')->onDelete('cascade');
            $table->foreignId('pregunta_id')->constrained()->onDelete('cascade');
            $table->text('valor');
            $table->timestamps();

            $table->unique(['respuesta_encuesta_id', 'pregunta_id'], 'unique_respuesta_pregunta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_pregunta');
    }
};