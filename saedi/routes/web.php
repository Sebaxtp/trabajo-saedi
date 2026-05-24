<?php

/**
 * Rutas Web de SAEDI
 * 
 * Sistema de Análisis de Encuestas y Dashboards Interactivos.
 * Organización:
 * - Rutas públicas: página de inicio y formularios de respuesta
 * - Rutas autenticadas: CRUD de encuestas, preguntas, respuestas, dashboards y exportación
 */

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JumpController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RespuestaController;
use Illuminate\Support\Facades\Route;

// ─── Página de Inicio (Pública) ────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Rutas Públicas para Responder Encuestas ───────────────────────
Route::get('/encuesta/{encuesta}/responder', [RespuestaController::class, 'crear'])
     ->name('respuestas.crear');

Route::post('/encuesta/{encuesta}/responder', [RespuestaController::class, 'guardar'])
     ->name('respuestas.guardar');

// QR público de encuesta (pantalla completa para Jump)
Route::get('/acceso-jump/encuesta/{encuesta}', [JumpController::class, 'encuesta'])->name('jump.encuesta');

// ─── Rutas Autenticadas ────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal con estadísticas
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Panel Jump con códigos QR (admin)
    Route::get('/acceso-jump', [JumpController::class, 'index'])->name('jump.index');

    // CRUD 1: Gestión de Encuestas
    Route::resource('encuestas', EncuestaController::class);

    // CRUD 2: Gestión de Preguntas (anidado en encuestas)
    Route::resource('encuestas.preguntas', PreguntaController::class);

    // CRUD 3: Gestión de Respuestas (listado y detalle para admin)
    Route::get('/encuestas/{encuesta}/respuestas', [RespuestaController::class, 'index'])
         ->name('encuestas.respuestas.index');

    Route::get('/encuestas/{encuesta}/respuestas/{respuesta}', [RespuestaController::class, 'show'])
         ->name('encuestas.respuestas.show');

    Route::delete('/encuestas/{encuesta}/respuestas/{respuesta}', [RespuestaController::class, 'destroy'])
         ->name('encuestas.respuestas.destroy');

    // CRUD 4: Dashboards y Reportes
    Route::get('/encuestas/{encuesta}/reporte', [DashboardController::class, 'reporte'])
         ->name('encuestas.reporte');

    // Exportación CSV y Excel
    Route::get('/encuestas/{encuesta}/export/csv', [ExportController::class, 'exportCsv'])
         ->name('encuestas.export.csv');

    Route::get('/encuestas/{encuesta}/export/excel', [ExportController::class, 'exportExcel'])
         ->name('encuestas.export.excel');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
