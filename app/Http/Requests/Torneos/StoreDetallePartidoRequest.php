<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class StoreDetallePartidoRequest extends FormRequest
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
            'equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'visitante' => [
                'sometimes',
                'boolean',
            ],
            'goles_local' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'goles_visitante' => [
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

            'equipo_id.required' => 'El campo equipo es obligatorio.',
            'equipo_id.integer' => 'El equipo debe ser un número entero.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',

            'visitante.boolean' => 'El campo visitante debe ser verdadero o falso.',

            'goles_local.integer' => 'Los goles local deben ser un número entero.',
            'goles_local.min' => 'Los goles local no pueden ser negativos.',

            'goles_visitante.integer' => 'Los goles visitante deben ser un número entero.',
            'goles_visitante.min' => 'Los goles visitante no pueden ser negativos.',
        ];
    }
}






