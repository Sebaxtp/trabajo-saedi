<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EncuestaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo'         => ['required', 'string', 'max:255'],
            'descripcion'    => ['nullable', 'string'],
            'fecha_apertura' => ['required', 'date'],
            'fecha_cierre'   => ['required', 'date', 'after:fecha_apertura'],
            'estado'         => ['required', 'in:borrador,activa,cerrada'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required'         => 'El título de la encuesta es obligatorio.',
            'fecha_apertura.required' => 'La fecha de apertura es obligatoria.',
            'fecha_cierre.required'   => 'La fecha de cierre es obligatoria.',
            'fecha_cierre.after'      => 'La fecha de cierre debe ser posterior a la de apertura.',
            'estado.in'               => 'El estado debe ser borrador, activa o cerrada.',
        ];
    }
}
