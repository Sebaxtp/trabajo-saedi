<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Encuesta
 * 
 * Representa una encuesta del sistema SAEDI.
 * Cada encuesta tiene un título, descripción, fechas de apertura/cierre
 * y un estado que puede ser: borrador, activa o cerrada.
 * 
 * Relaciones:
 * - hasMany Pregunta (preguntas asociadas)
 * - hasMany RespuestaEncuesta (respuestas recibidas)
 */
class Encuesta extends Model
{
    use HasFactory;

    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'encuestas';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_apertura',
        'fecha_cierre',
        'estado',
    ];

    /**
     * Casting de atributos.
     */
    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre'   => 'datetime',
    ];

    // ─── Relaciones ────────────────────────────────────────────────

    /**
     * Preguntas que pertenecen a esta encuesta.
     */
    public function preguntas()
    {
        return $this->hasMany(Pregunta::class)->orderBy('orden');
    }

    /**
     * Respuestas de encuesta (cada intento de un usuario/IP).
     */
    public function respuestasEncuesta()
    {
        return $this->hasMany(RespuestaEncuesta::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────

    /**
     * Filtrar encuestas por estado.
     */
    public function scopeEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Encuestas activas (estado = activa y dentro de las fechas).
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa')
                     ->where('fecha_apertura', '<=', now())
                     ->where('fecha_cierre', '>=', now());
    }

    // ─── Accessors ─────────────────────────────────────────────────

    /**
     * Verificar si la encuesta está disponible para responder.
     */
    public function getEstaDisponibleAttribute(): bool
    {
        return $this->estado === 'activa'
            && $this->fecha_apertura <= now()
            && $this->fecha_cierre >= now();
    }

    /**
     * Obtener el total de respuestas.
     */
    public function getTotalRespuestasAttribute(): int
    {
        return $this->respuestasEncuesta()->count();
    }
}