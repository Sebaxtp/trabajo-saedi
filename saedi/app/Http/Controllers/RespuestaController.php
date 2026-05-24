<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\RespuestaEncuesta;
use App\Models\RespuestaPregunta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * RespuestaController
 * 
 * Controlador para la gestión de respuestas a encuestas.
 * Maneja el formulario público de respuesta, la validación
 * de duplicados por IP, y el listado de respuestas para
 * el administrador.
 */
class RespuestaController extends Controller
{
    /**
     * Mostrar el formulario público de respuesta para una encuesta.
     * Accesible sin autenticación.
     */
    public function crear(Encuesta $encuesta)
    {
        // Verificar que la encuesta esté disponible
        if (!$encuesta->esta_disponible) {
            return view('respuestas.no_disponible', compact('encuesta'));
        }

        if ($this->yaRespondioEncuesta($encuesta)) {
            return view('respuestas.ya_respondio', compact('encuesta'));
        }

        $encuesta->load('preguntas');
        return view('respuestas.crear', compact('encuesta'));
    }

    /**
     * Almacenar las respuestas enviadas por un encuestado.
     */
    public function guardar(Request $request, Encuesta $encuesta)
    {
        // Verificar disponibilidad
        if (!$encuesta->esta_disponible) {
            return redirect()->route('respuestas.crear', $encuesta)
                             ->with('error', 'Esta encuesta no está disponible.');
        }

        if ($this->yaRespondioEncuesta($encuesta)) {
            return view('respuestas.ya_respondio', compact('encuesta'));
        }

        $preguntas = $encuesta->preguntas;

        if ($preguntas->isEmpty()) {
            return back()->with('error', 'Esta encuesta aún no tiene preguntas configuradas.');
        }

        $rules = [];
        foreach ($preguntas as $pregunta) {
            $key = 'respuestas.' . $pregunta->id;
            switch ($pregunta->tipo) {
                case 'multiple':
                    $rules[$key] = ['required', 'string', Rule::in($pregunta->opciones ?? [])];
                    break;
                case 'likert':
                    $rules[$key] = 'required|integer|between:1,5';
                    break;
                case 'abierta':
                    $rules[$key] = 'required|string|max:2000';
                    break;
            }
        }

        $validated = $request->validate($rules, [
            'respuestas.*.required' => 'Esta pregunta es obligatoria.',
        ]);

        $ip = $request->ip();
        $sessionKey = 'encuesta_respondida_' . $encuesta->id;
        session([$sessionKey => true]);

        $respuestaEncuesta = RespuestaEncuesta::create([
            'encuesta_id' => $encuesta->id,
            'ip_address'  => $ip,
            'user_id'     => auth()->id(),
        ]);

        // Crear las respuestas individuales por pregunta
        foreach ($preguntas as $pregunta) {
            $valor = $validated['respuestas'][$pregunta->id] ?? null;
            if ($valor !== null) {
                RespuestaPregunta::create([
                    'respuesta_encuesta_id' => $respuestaEncuesta->id,
                    'pregunta_id'           => $pregunta->id,
                    'valor'                 => (string) $valor,
                ]);
            }
        }

        return view('respuestas.gracias', compact('encuesta'));
    }

    /**
     * Listar todas las respuestas de una encuesta (para el admin).
     */
    public function index(Encuesta $encuesta)
    {
        $encuesta->load('preguntas');
        $respuestas = $encuesta->respuestasEncuesta()
                               ->with('respuestasPregunta')
                               ->orderBy('created_at', 'desc')
                               ->paginate(20);

        return view('respuestas.index', compact('encuesta', 'respuestas'));
    }

    /**
     * Ver detalle de una respuesta individual.
     */
    public function show(Encuesta $encuesta, RespuestaEncuesta $respuesta)
    {
        $respuesta->load('respuestasPregunta.pregunta');
        return view('respuestas.show', compact('encuesta', 'respuesta'));
    }

    /**
     * Eliminar una respuesta.
     */
    public function destroy(Encuesta $encuesta, RespuestaEncuesta $respuesta)
    {
        $respuesta->delete();

        return redirect()->route('encuestas.respuestas.index', $encuesta)
                         ->with('success', 'Respuesta eliminada exitosamente.');
    }

    /**
     * Evita respuestas duplicadas por IP o por sesión del navegador.
     */
    private function yaRespondioEncuesta(Encuesta $encuesta): bool
    {
        $sessionKey = 'encuesta_respondida_' . $encuesta->id;

        if (session($sessionKey)) {
            return true;
        }

        return RespuestaEncuesta::where('encuesta_id', $encuesta->id)
            ->where('ip_address', request()->ip())
            ->exists();
    }
}
