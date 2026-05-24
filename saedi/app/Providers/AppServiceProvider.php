<?php

namespace App\Providers;

use App\Models\Pregunta;
use App\Models\RespuestaEncuesta;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Route::bind('pregunta', function (string $value, $route) {
            $encuesta = $route->parameter('encuesta');

            return Pregunta::where('id', $value)
                ->where('encuesta_id', $encuesta instanceof \App\Models\Encuesta ? $encuesta->id : $encuesta)
                ->firstOrFail();
        });

        Route::bind('respuesta', function (string $value, $route) {
            $encuesta = $route->parameter('encuesta');

            return RespuestaEncuesta::where('id', $value)
                ->where('encuesta_id', $encuesta instanceof \App\Models\Encuesta ? $encuesta->id : $encuesta)
                ->firstOrFail();
        });
    }
}
