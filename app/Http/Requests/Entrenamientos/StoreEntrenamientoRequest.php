<?php

namespace App\Http\Requests\Entrenamientos;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntrenamientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => [
                'required',
                'date',
            ],
            'hora_inicio' => [
                'required',
                'string',
                'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/',
            ],
            'hora_fin' => [
                'required',
                'string',
                'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/',
                'after:hora_inicio',
            ],
            'equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'entrenador_id' => [
                'required',
                'integer',
                'exists:entrenadores,id',
            ],
            'cancha_id' => [
                'required',
                'integer',
                'exists:canchas,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.required' => 'El campo fecha es obligatorio.',
            'fecha.date' => 'La fecha debe ser una fecha válida.',

            'hora_inicio.required' => 'El campo hora de inicio es obligatorio.',
            'hora_inicio.string' => 'La hora de inicio debe ser una cadena de texto.',
            'hora_inicio.regex' => 'La hora de inicio debe tener el formato HH:MM (24 horas).',

            'hora_fin.required' => 'El campo hora de fin es obligatorio.',
            'hora_fin.string' => 'La hora de fin debe ser una cadena de texto.',
            'hora_fin.regex' => 'La hora de fin debe tener el formato HH:MM (24 horas).',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',

            'equipo_id.required' => 'El campo equipo es obligatorio.',
            'equipo_id.integer' => 'El equipo debe ser un número entero.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',

            'entrenador_id.required' => 'El campo entrenador es obligatorio.',
            'entrenador_id.integer' => 'El entrenador debe ser un número entero.',
            'entrenador_id.exists' => 'El entrenador seleccionado no existe.',

            'cancha_id.required' => 'El campo cancha es obligatorio.',
            'cancha_id.integer' => 'La cancha debe ser un número entero.',
            'cancha_id.exists' => 'La cancha seleccionada no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('hora_inicio')) {
            $this->merge([
                'hora_inicio' => trim($this->hora_inicio),
            ]);
        }

        if ($this->has('hora_fin')) {
            $this->merge([
                'hora_fin' => trim($this->hora_fin),
            ]);
        }
    }
}

