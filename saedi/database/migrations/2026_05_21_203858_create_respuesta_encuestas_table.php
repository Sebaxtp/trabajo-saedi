<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla respuestas_encuesta
 * 
 * Registra cada intento de respuesta a una encuesta.
 * La restricción UNIQUE en (encuesta_id, ip_address) previene
 * que la misma persona/IP responda dos veces la misma encuesta.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas_encuesta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained()->onDelete('cascade');
            $table->string('ip_address', 45);
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();

            $table->unique(['encuesta_id', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_encuesta');
    }
};