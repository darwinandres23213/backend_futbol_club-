<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlineacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'partido_id' => [
                'required',
                'integer',
                'exists:partidos,id',
            ],
            'jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'goles' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'asistencias' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'tarjetas_amarillas' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'tarjetas_rojas' => [
                'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'partido_id.required' => 'El campo partido es obligatorio.',
            'partido_id.integer' => 'El partido debe ser un número entero.',
            'partido_id.exists' => 'El partido seleccionado no existe.',

            'jugador_id.required' => 'El campo jugador es obligatorio.',
            'jugador_id.integer' => 'El jugador debe ser un número entero.',
            'jugador_id.exists' => 'El jugador seleccionado no existe.',

            'goles.integer' => 'Los goles deben ser un número entero.',
            'goles.min' => 'Los goles no pueden ser negativos.',

            'asistencias.integer' => 'Las asistencias deben ser un número entero.',
            'asistencias.min' => 'Las asistencias no pueden ser negativas.',

            'tarjetas_amarillas.integer' => 'Las tarjetas amarillas deben ser un número entero.',
            'tarjetas_amarillas.min' => 'Las tarjetas amarillas no pueden ser negativas.',

            'tarjetas_rojas.integer' => 'Las tarjetas rojas deben ser un número entero.',
            'tarjetas_rojas.min' => 'Las tarjetas rojas no pueden ser negativas.',
        ];
    }
}






