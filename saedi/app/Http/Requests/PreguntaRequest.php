<?php

namespace App\Http\Requests;

use App\Models\Pregunta;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PreguntaRequest extends FormRequest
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
            'enunciado'  => ['required', 'string', 'max:500'],
            'tipo'       => ['required', 'in:multiple,likert,abierta'],
            'opciones'   => ['nullable', 'array'],
            'opciones.*' => ['required', 'string', 'max:255'],
            'orden'      => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'enunciado.required' => 'El enunciado de la pregunta es obligatorio.',
            'tipo.in'            => 'El tipo debe ser opción múltiple, Likert o abierta.',
            'opciones.min'       => 'Las preguntas de opción múltiple requieren al menos 2 opciones.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('tipo') === 'multiple') {
                $opciones = array_filter($this->input('opciones', []), fn ($o) => trim((string) $o) !== '');
                if (count($opciones) < 2) {
                    $validator->errors()->add('opciones', 'Las preguntas de opción múltiple requieren al menos 2 opciones.');
                }
            }
        });
    }

    /**
     * @param  string|null  $key
     * @param  mixed  $default
     * @return array<string, mixed>|mixed
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if ($key !== null) {
            return $validated;
        }

        if ($validated['tipo'] === 'abierta') {
            $validated['opciones'] = null;
        }

        if ($validated['tipo'] === 'likert') {
            $validated['opciones'] = array_values(Pregunta::escalaLikert());
        }

        if ($validated['tipo'] === 'multiple') {
            $validated['opciones'] = array_values(array_filter(
                $validated['opciones'] ?? [],
                fn ($o) => trim((string) $o) !== ''
            ));
        }

        return $validated;
    }
}
