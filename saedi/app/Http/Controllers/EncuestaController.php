<?php

namespace App\Http\Controllers;

use App\Http\Requests\EncuestaRequest;
use App\Models\Encuesta;
use Illuminate\Http\Request;

/**
 * EncuestaController
 * 
 * Controlador CRUD para la gestión de encuestas.
 * Permite crear, leer, actualizar y eliminar encuestas,
 * con filtrado por estado (borrador, activa, cerrada).
 */
class EncuestaController extends Controller
{
    /**
     * Listar todas las encuestas con filtrado por estado.
     */
    public function index(Request $request)
    {
        $estado = $request->get('estado');

        $encuestas = Encuesta::when($estado, function ($query) use ($estado) {
                return $query->estado($estado);
            })
            ->withCount('respuestasEncuesta')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('encuestas.index', compact('encuestas', 'estado'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('encuestas.create');
    }

    /**
     * Almacenar una nueva encuesta.
     */
    public function store(EncuestaRequest $request)
    {
        Encuesta::create($request->validated());

        return redirect()->route('encuestas.index')
                         ->with('success', 'Encuesta creada exitosamente.');
    }

    /**
     * Mostrar una encuesta específica con sus preguntas.
     */
    public function show(Encuesta $encuesta)
    {
        $encuesta->load(['preguntas', 'respuestasEncuesta']);
        return view('encuestas.show', compact('encuesta'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Encuesta $encuesta)
    {
        return view('encuestas.edit', compact('encuesta'));
    }

    /**
     * Actualizar una encuesta existente.
     */
    public function update(EncuestaRequest $request, Encuesta $encuesta)
    {
        $encuesta->update($request->validated());

        return redirect()->route('encuestas.index')
                         ->with('success', 'Encuesta actualizada exitosamente.');
    }

    /**
     * Eliminar una encuesta.
     */
    public function destroy(Encuesta $encuesta)
    {
        $encuesta->delete();

        return redirect()->route('encuestas.index')
                         ->with('success', 'Encuesta eliminada exitosamente.');
    }
}
