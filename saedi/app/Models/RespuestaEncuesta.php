<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo RespuestaEncuesta
 * 
 * Representa un intento/sesión de respuesta a una encuesta.
 * Cada registro vincula una IP (y opcionalmente un usuario)
 * con una encuesta específica. La restricción UNIQUE en 
 * (encuesta_id, ip_address) previene respuestas duplicadas.
 * 
 * Relaciones:
 * - belongsTo Encuesta
 * - belongsTo User (opcional)
 * - hasMany RespuestaPregunta
 */
class RespuestaEncuesta extends Model
{
    use HasFactory;

    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'respuestas_encuesta';

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'encuesta_id',
        'ip_address',
        'user_id',
    ];

    // ─── Relaciones ────────────────────────────────────────────────

    /**
     * Encuesta a la que pertenece esta respuesta.
     */
    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    /**
     * Usuario que respondió (puede ser null si es anónimo).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Respuestas individuales a cada pregunta.
     */
    public function respuestasPregunta()
    {
        return $this->hasMany(RespuestaPregunta::class);
    }
}