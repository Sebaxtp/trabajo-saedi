<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Pregunta
 * 
 * Representa una pregunta dentro de una encuesta.
 * Tipos soportados:
 * - 'multiple': Opción múltiple (requiere opciones en JSON)
 * - 'likert': Escala Likert de 1 a 5
 * - 'abierta': Respuesta de texto libre
 * 
 * Relaciones:
 * - belongsTo Encuesta
 * - hasMany RespuestaPregunta
 */
class Pregunta extends Model
{
    use HasFactory;

    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'preguntas';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'encuesta_id',
        'enunciado',
        'tipo',
        'opciones',
        'orden',
    ];

    /**
     * Casting de atributos.
     */
    protected $casts = [
        'opciones' => 'array',
        'orden'    => 'integer',
    ];

    // ─── Relaciones ────────────────────────────────────────────────

    /**
     * Encuesta a la que pertenece esta pregunta.
     */
    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    /**
     * Respuestas individuales a esta pregunta.
     */
    public function respuestasPregunta()
    {
        return $this->hasMany(RespuestaPregunta::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────

    /**
     * Filtrar por tipo de pregunta.
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // ─── Helpers ───────────────────────────────────────────────────

    /**
     * Etiquetas legibles para los tipos de pregunta.
     */
    public static function tiposDisponibles(): array
    {
        return [
            'multiple' => 'Opción Múltiple',
            'likert'   => 'Escala Likert',
            'abierta'  => 'Respuesta Abierta',
        ];
    }

    /**
     * Etiquetas de la escala Likert.
     */
    public static function escalaLikert(): array
    {
        return [
            1 => 'Totalmente en desacuerdo',
            2 => 'En desacuerdo',
            3 => 'Neutral',
            4 => 'De acuerdo',
            5 => 'Totalmente de acuerdo',
        ];
    }
}