<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "NOW: " . now() . "\n";
echo "Config Timezone: " . config('app.timezone') . "\n";
echo "PHP Timezone: " . date_default_timezone_get() . "\n";

$encuestas = App\Models\Encuesta::where('titulo', 'like', '%cronicas%')->get()->map(function($e) {
    return [
        'id' => $e->id,
        'titulo' => $e->titulo,
        'estado' => $e->estado,
        'fecha_apertura' => $e->fecha_apertura,
        'fecha_cierre' => $e->fecha_cierre,
        'esta_disponible' => $e->esta_disponible,
    ];
})->toArray();

print_r($encuestas);
