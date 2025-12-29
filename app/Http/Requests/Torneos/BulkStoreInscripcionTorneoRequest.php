<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreInscripcionTorneoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inscripciones_torneo' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'inscripciones_torneo.*.torneo_id' => [
                'required',
                'integer',
                'exists:torneos,id',
            ],
            'inscripciones_torneo.*.equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'inscripciones_torneo.*.estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['inscrito', 'confirmado', 'retirado', 'descalificado']),
            ],
            'inscripciones_torneo.*.posicion_final' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'inscripciones_torneo.required' => 'El campo inscripciones de torneo es obligatorio.',
            'inscripciones_torneo.array' => 'El campo inscripciones de torneo debe ser un array.',
            'inscripciones_torneo.min' => 'Debe incluir al menos una inscripción de torneo.',
            'inscripciones_torneo.max' => 'No se pueden procesar más de 100 inscripciones de torneo a la vez.',

            'inscripciones_torneo.*.torneo_id.required' => 'El campo torneo es obligatorio para todas las inscripciones.',
            'inscripciones_torneo.*.torneo_id.integer' => 'El torneo debe ser un número entero.',
            'inscripciones_torneo.*.torneo_id.exists' => 'El torneo seleccionado no existe.',

            'inscripciones_torneo.*.equipo_id.required' => 'El campo equipo es obligatorio para todas las inscripciones.',
            'inscripciones_torneo.*.equipo_id.integer' => 'El equipo debe ser un número entero.',
            'inscripciones_torneo.*.equipo_id.exists' => 'El equipo seleccionado no existe.',

            'inscripciones_torneo.*.estado.required' => 'El campo estado es obligatorio para todas las inscripciones.',
            'inscripciones_torneo.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'inscripciones_torneo.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'inscripciones_torneo.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: inscrito, confirmado, retirado, descalificado.',

            'inscripciones_torneo.*.posicion_final.integer' => 'La posición final debe ser un número entero.',
            'inscripciones_torneo.*.posicion_final.min' => 'La posición final debe ser al menos 1.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('inscripciones_torneo') || ! is_array($this->inscripciones_torneo)) {
            return;
        }

        $inscripcionesPreparadas = array_map(
            fn ($inscripcion) => $this->prepareInscripcion($inscripcion),
            $this->inscripciones_torneo
        );

        $this->merge(['inscripciones_torneo' => $inscripcionesPreparadas]);
    }

    private function prepareInscripcion($inscripcion): array
    {
        if (! is_array($inscripcion)) {
            return $inscripcion;
        }

        $preparado = $inscripcion;

        if (isset($inscripcion['estado'])) {
            $preparado['estado'] = strtolower(trim($inscripcion['estado']));
        }

        return $preparado;
    }
}






