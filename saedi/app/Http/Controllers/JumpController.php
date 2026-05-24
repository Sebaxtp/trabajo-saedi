<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;

/**
 * JumpController
 *
 * Página de acceso para simular la app con Jump Desktop.
 * Genera códigos QR apuntando a la URL pública configurada en APP_URL.
 */
class JumpController extends Controller
{
    /**
     * Panel principal de acceso Jump (QR del inicio y del panel admin).
     */
    public function index()
    {
        $urlInicio = url('/');
        $urlLogin = route('login');
        $urlDashboard = route('dashboard');

        $encuestasActivas = Encuesta::where('estado', 'activa')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('jump.index', compact(
            'urlInicio',
            'urlLogin',
            'urlDashboard',
            'encuestasActivas'
        ));
    }

    /**
     * QR dedicado para el enlace público de una encuesta.
     */
    public function encuesta(Encuesta $encuesta)
    {
        $urlResponder = route('respuestas.crear', $encuesta);

        return view('jump.encuesta', compact('encuesta', 'urlResponder'));
    }
}
