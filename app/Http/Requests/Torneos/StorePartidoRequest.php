<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class StorePartidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'torneo_id' => [
                'required',
                'integer',
                'exists:torneos,id',
            ],
            'fecha' => [
                'required',
                'date',
            ],
            'lugar' => [
                'required',
                'string',
                'max:255',
            ],
            'goles_totales' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'hora_inicio' => [
                'required',
                'integer',
                'min:0',
                'max:2359',
            ],
            'hora_fin' => [
                'required',
                'integer',
                'min:0',
                'max:2359',
                'gt:hora_inicio',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'torneo_id.required' => 'El campo torneo es obligatorio.',
            'torneo_id.integer' => 'El torneo debe ser un número entero.',
            'torneo_id.exists' => 'El torneo seleccionado no existe.',

            'fecha.required' => 'El campo fecha es obligatorio.',
            'fecha.date' => 'La fecha debe ser una fecha válida.',

            'lugar.required' => 'El campo lugar es obligatorio.',
            'lugar.string' => 'El lugar debe ser una cadena de texto.',
            'lugar.max' => 'El lugar no puede tener más de 255 caracteres.',

            'goles_totales.integer' => 'Los goles totales deben ser un número entero.',
            'goles_totales.min' => 'Los goles totales no pueden ser negativos.',

            'hora_inicio.required' => 'El campo hora de inicio es obligatorio.',
            'hora_inicio.integer' => 'La hora de inicio debe ser un número entero (formato HHMM).',
            'hora_inicio.min' => 'La hora de inicio debe ser al menos 0.',
            'hora_inicio.max' => 'La hora de inicio no puede ser mayor a 2359.',

            'hora_fin.required' => 'El campo hora de fin es obligatorio.',
            'hora_fin.integer' => 'La hora de fin debe ser un número entero (formato HHMM).',
            'hora_fin.min' => 'La hora de fin debe ser al menos 0.',
            'hora_fin.max' => 'La hora de fin no puede ser mayor a 2359.',
            'hora_fin.gt' => 'La hora de fin debe ser mayor a la hora de inicio.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('lugar')) {
            $this->merge([
                'lugar' => trim($this->lugar),
            ]);
        }
    }
}






