<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla encuestas
 * 
 * Almacena las encuestas del sistema con su título, descripción,
 * fechas de apertura/cierre y estado (borrador, activa, cerrada).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encuestas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_apertura');
            $table->dateTime('fecha_cierre');
            $table->enum('estado', ['borrador', 'activa', 'cerrada'])->default('borrador');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encuestas');
    }
};