<?php

namespace Database\Seeders;

use App\Models\Encuesta;
use App\Models\Pregunta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Datos de demostración para SAEDI.
 */
class SaediSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@saedi.test'],
            [
                'name' => 'Administrador SAEDI',
                'password' => Hash::make('password'),
            ]
        );

        $encuesta = Encuesta::firstOrCreate(
            ['titulo' => 'Encuesta de satisfacción — Demo SAEDI'],
            [
                'descripcion' => 'Instrumento de ejemplo para probar dashboards, exportación y acceso Jump.',
                'fecha_apertura' => now()->subDay(),
                'fecha_cierre' => now()->addMonths(2),
                'estado' => 'activa',
            ]
        );

        if ($encuesta->preguntas()->count() === 0) {
            $encuesta->preguntas()->createMany([
                [
                    'enunciado' => '¿Qué tan satisfecho está con la plataforma SAEDI?',
                    'tipo' => 'likert',
                    'opciones' => array_values(Pregunta::escalaLikert()),
                    'orden' => 1,
                ],
                [
                    'enunciado' => '¿Cuál canal utiliza con más frecuencia?',
                    'tipo' => 'multiple',
                    'opciones' => ['Web móvil', 'Computador', 'Ambos por igual'],
                    'orden' => 2,
                ],
                [
                    'enunciado' => '¿Qué mejoraría del sistema?',
                    'tipo' => 'abierta',
                    'opciones' => null,
                    'orden' => 3,
                ],
            ]);
        }

        $this->command?->info('Usuario admin: admin@saedi.test / password');
        $this->command?->info('Encuesta demo ID: ' . $encuesta->id);
    }
}
