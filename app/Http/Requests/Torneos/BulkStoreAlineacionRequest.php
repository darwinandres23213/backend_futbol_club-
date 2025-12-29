<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreAlineacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alineaciones' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'alineaciones.*.partido_id' => [
                'required',
                'integer',
                'exists:partidos,id',
            ],
            'alineaciones.*.jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'alineaciones.*.goles' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'alineaciones.*.asistencias' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'alineaciones.*.tarjetas_amarillas' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'alineaciones.*.tarjetas_rojas' => [
                'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'alineaciones.required' => 'El campo alineaciones es obligatorio.',
            'alineaciones.array' => 'El campo alineaciones debe ser un array.',
            'alineaciones.min' => 'Debe incluir al menos una alineación.',
            'alineaciones.max' => 'No se pueden procesar más de 100 alineaciones a la vez.',

            'alineaciones.*.partido_id.required' => 'El campo partido es obligatorio para todas las alineaciones.',
            'alineaciones.*.partido_id.integer' => 'El partido debe ser un número entero.',
            'alineaciones.*.partido_id.exists' => 'El partido seleccionado no existe.',

            'alineaciones.*.jugador_id.required' => 'El campo jugador es obligatorio para todas las alineaciones.',
            'alineaciones.*.jugador_id.integer' => 'El jugador debe ser un número entero.',
            'alineaciones.*.jugador_id.exists' => 'El jugador seleccionado no existe.',

            'alineaciones.*.goles.integer' => 'Los goles deben ser un número entero.',
            'alineaciones.*.goles.min' => 'Los goles no pueden ser negativos.',

            'alineaciones.*.asistencias.integer' => 'Las asistencias deben ser un número entero.',
            'alineaciones.*.asistencias.min' => 'Las asistencias no pueden ser negativas.',

            'alineaciones.*.tarjetas_amarillas.integer' => 'Las tarjetas amarillas deben ser un número entero.',
            'alineaciones.*.tarjetas_amarillas.min' => 'Las tarjetas amarillas no pueden ser negativas.',

            'alineaciones.*.tarjetas_rojas.integer' => 'Las tarjetas rojas deben ser un número entero.',
            'alineaciones.*.tarjetas_rojas.min' => 'Las tarjetas rojas no pueden ser negativas.',
        ];
    }
}






