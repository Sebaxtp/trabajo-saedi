<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\RespuestaEncuesta;
use App\Models\RespuestaPregunta;
use Illuminate\Http\Request;

/**
 * DashboardController
 * 
 * Controlador para el dashboard principal y los reportes
 * interactivos de cada encuesta. Proporciona datos estadísticos
 * para gráficos de barras, pastel y líneas.
 */
class DashboardController extends Controller
{
    /**
     * Dashboard principal con estadísticas generales.
     */
    public function index()
    {
        $totalEncuestas   = Encuesta::count();
        $encuestasActivas = Encuesta::where('estado', 'activa')->count();
        $totalRespuestas  = RespuestaEncuesta::count();

        // Últimas encuestas con contador de respuestas
        $ultimasEncuestas = Encuesta::withCount('respuestasEncuesta')
                                     ->orderBy('created_at', 'desc')
                                     ->take(5)
                                     ->get();

        // Datos para gráfico de respuestas por día (últimos 30 días)
        $respuestasPorDia = RespuestaEncuesta::selectRaw("DATE(created_at) as fecha, COUNT(*) as total")
                                              ->where('created_at', '>=', now()->subDays(30))
                                              ->groupBy('fecha')
                                              ->orderBy('fecha')
                                              ->get();

        // Distribución de encuestas por estado
        $distribucionEstado = Encuesta::selectRaw("estado, COUNT(*) as total")
                                       ->groupBy('estado')
                                       ->get();

        return view('dashboard', compact(
            'totalEncuestas',
            'encuestasActivas',
            'totalRespuestas',
            'ultimasEncuestas',
            'respuestasPorDia',
            'distribucionEstado'
        ));
    }

    /**
     * Dashboard detallado de una encuesta con gráficos.
     * Proporciona datos para Chart.js (barras, pastel, líneas).
     */
    public function reporte(Encuesta $encuesta)
    {
        $encuesta->load(['preguntas.respuestasPregunta', 'respuestasEncuesta']);

        $datosGraficos = [];

        foreach ($encuesta->preguntas as $pregunta) {
            $respuestas = $pregunta->respuestasPregunta;

            switch ($pregunta->tipo) {
                case 'multiple':
                    // Contar frecuencia de cada opción
                    $conteo = $respuestas->groupBy('valor')->map->count();
                    $datosGraficos[] = [
                        'pregunta'  => $pregunta->enunciado,
                        'tipo'      => 'multiple',
                        'etiquetas' => $pregunta->opciones ?? [],
                        'valores'   => collect($pregunta->opciones ?? [])->map(function ($opcion) use ($conteo) {
                            return $conteo->get($opcion, 0);
                        })->values()->toArray(),
                    ];
                    break;

                case 'likert':
                    // Distribución de respuestas en la escala 1-5
                    $conteo = $respuestas->groupBy('valor')->map->count();
                    $etiquetas = ['1 - Totalmente en desacuerdo', '2 - En desacuerdo', '3 - Neutral', '4 - De acuerdo', '5 - Totalmente de acuerdo'];
                    $valores = [];
                    for ($i = 1; $i <= 5; $i++) {
                        $valores[] = $conteo->get((string)$i, 0);
                    }
                    $promedio = $respuestas->avg('valor');
                    $datosGraficos[] = [
                        'pregunta'  => $pregunta->enunciado,
                        'tipo'      => 'likert',
                        'etiquetas' => $etiquetas,
                        'valores'   => $valores,
                        'promedio'  => round($promedio, 2),
                    ];
                    break;

                case 'abierta':
                    // Lista de respuestas de texto
                    $datosGraficos[] = [
                        'pregunta'   => $pregunta->enunciado,
                        'tipo'       => 'abierta',
                        'respuestas' => $respuestas->pluck('valor')->toArray(),
                        'total'      => $respuestas->count(),
                    ];
                    break;
            }
        }

        // Respuestas por día para esta encuesta
        $respuestasPorDia = $encuesta->respuestasEncuesta()
                                      ->selectRaw("DATE(created_at) as fecha, COUNT(*) as total")
                                      ->groupBy('fecha')
                                      ->orderBy('fecha')
                                      ->get();

        return view('reportes.show', compact('encuesta', 'datosGraficos', 'respuestasPorDia'));
    }
}
