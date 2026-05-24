<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use Illuminate\Http\Response;

/**
 * ExportController
 * 
 * Controlador para la exportación de datos de encuestas.
 * Genera archivos CSV con las respuestas de cada encuesta.
 * No requiere dependencias externas como maatwebsite/excel.
 */
class ExportController extends Controller
{
    /**
     * Exportar respuestas de una encuesta en formato CSV.
     */
    public function exportCsv(Encuesta $encuesta)
    {
        $encuesta->load(['preguntas', 'respuestasEncuesta.respuestasPregunta']);

        $preguntas = $encuesta->preguntas;

        // Construir cabeceras
        $headers = ['#', 'IP', 'Fecha'];
        foreach ($preguntas as $pregunta) {
            $headers[] = $pregunta->enunciado;
        }

        // Construir filas de datos
        $rows = [];
        $contador = 1;
        foreach ($encuesta->respuestasEncuesta as $re) {
            $row = [
                $contador++,
                $re->ip_address,
                $re->created_at->format('Y-m-d H:i:s'),
            ];
            foreach ($preguntas as $pregunta) {
                $rp = $re->respuestasPregunta->where('pregunta_id', $pregunta->id)->first();
                $row[] = $rp ? $rp->valor : '';
            }
            $rows[] = $row;
        }

        // Generar CSV
        $filename = 'respuestas_encuesta_' . $encuesta->id . '.csv';
        $handle = fopen('php://temp', 'r+');

        // BOM para UTF-8 en Excel
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $headers, ';');

        foreach ($rows as $row) {
            fputcsv($handle, $row, ';');
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Exportar respuestas en formato Excel (.xls compatible).
     */
    public function exportExcel(Encuesta $encuesta)
    {
        $encuesta->load(['preguntas', 'respuestasEncuesta.respuestasPregunta']);
        $preguntas = $encuesta->preguntas;

        $html = '<html><head><meta charset="UTF-8"></head><body><table border="1">';
        $html .= '<tr><th>#</th><th>IP</th><th>Fecha</th>';
        foreach ($preguntas as $pregunta) {
            $html .= '<th>' . htmlspecialchars($pregunta->enunciado, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        $html .= '</tr>';

        $contador = 1;
        foreach ($encuesta->respuestasEncuesta as $re) {
            $html .= '<tr>';
            $html .= '<td>' . $contador++ . '</td>';
            $html .= '<td>' . htmlspecialchars($re->ip_address, ENT_QUOTES, 'UTF-8') . '</td>';
            $html .= '<td>' . $re->created_at->format('Y-m-d H:i:s') . '</td>';
            foreach ($preguntas as $pregunta) {
                $rp = $re->respuestasPregunta->where('pregunta_id', $pregunta->id)->first();
                $html .= '<td>' . htmlspecialchars($rp?->valor ?? '', ENT_QUOTES, 'UTF-8') . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table></body></html>';

        $filename = 'respuestas_encuesta_' . $encuesta->id . '.xls';

        return response($html, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}