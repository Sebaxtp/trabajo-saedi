<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo RespuestaPregunta
 * 
 * Representa la respuesta individual a una pregunta específica
 * dentro de un intento de respuesta a una encuesta.
 * El campo 'valor' almacena:
 * - Para 'multiple': la opción seleccionada (texto)
 * - Para 'likert': valor numérico 1-5
 * - Para 'abierta': texto libre del encuestado
 * 
 * Relaciones:
 * - belongsTo RespuestaEncuesta
 * - belongsTo Pregunta
 */
class RespuestaPregunta extends Model
{
    use HasFactory;

    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'respuestas_pregunta';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'respuesta_encuesta_id',
        'pregunta_id',
        'valor',
    ];

    // ─── Relaciones ────────────────────────────────────────────────

    /**
     * Respuesta de encuesta (intento) al que pertenece.
     */
    public function respuestaEncuesta()
    {
        return $this->belongsTo(RespuestaEncuesta::class);
    }

    /**
     * Pregunta a la que responde.
     */
    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }
}