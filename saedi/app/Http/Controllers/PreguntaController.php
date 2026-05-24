<?php

namespace App\Http\Controllers;

use App\Http\Requests\PreguntaRequest;
use App\Models\Encuesta;
use App\Models\Pregunta;
use Illuminate\Http\Request;

/**
 * PreguntaController
 * 
 * Controlador CRUD para la gestión de preguntas.
 * Las preguntas siempre están asociadas a una encuesta.
 * Tipos soportados: multiple (opción múltiple), likert (escala 1-5),
 * abierta (texto libre). Incluye filtrado por tipo.
 */
class PreguntaController extends Controller
{
    /**
     * Listar todas las preguntas de una encuesta con filtrado por tipo.
     */
    public function index(Request $request, Encuesta $encuesta)
    {
        $tipo = $request->get('tipo');

        $preguntas = $encuesta->preguntas()
            ->when($tipo, function ($query) use ($tipo) {
                return $query->tipo($tipo);
            })
            ->orderBy('orden')
            ->paginate(15);

        return view('preguntas.index', compact('encuesta', 'preguntas', 'tipo'));
    }

    /**
     * Mostrar formulario de creación de pregunta.
     */
    public function create(Encuesta $encuesta)
    {
        $tipos = Pregunta::tiposDisponibles();
        return view('preguntas.create', compact('encuesta', 'tipos'));
    }

    /**
     * Almacenar una nueva pregunta.
     */
    public function store(PreguntaRequest $request, Encuesta $encuesta)
    {
        $validated = $request->validated();

        if (! isset($validated['orden'])) {
            $validated['orden'] = ($encuesta->preguntas()->max('orden') ?? 0) + 1;
        }

        $encuesta->preguntas()->create($validated);

        return redirect()->route('encuestas.preguntas.index', $encuesta)
                         ->with('success', 'Pregunta creada exitosamente.');
    }

    /**
     * Mostrar detalle de una pregunta.
     */
    public function show(Encuesta $encuesta, Pregunta $pregunta)
    {
        return view('preguntas.show', compact('encuesta', 'pregunta'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Encuesta $encuesta, Pregunta $pregunta)
    {
        $tipos = Pregunta::tiposDisponibles();
        return view('preguntas.edit', compact('encuesta', 'pregunta', 'tipos'));
    }

    /**
     * Actualizar una pregunta existente.
     */
    public function update(PreguntaRequest $request, Encuesta $encuesta, Pregunta $pregunta)
    {
        $pregunta->update($request->validated());

        return redirect()->route('encuestas.preguntas.index', $encuesta)
                         ->with('success', 'Pregunta actualizada exitosamente.');
    }

    /**
     * Eliminar una pregunta.
     */
    public function destroy(Encuesta $encuesta, Pregunta $pregunta)
    {
        $pregunta->delete();

        return redirect()->route('encuestas.preguntas.index', $encuesta)
                         ->with('success', 'Pregunta eliminada exitosamente.');
    }
}
