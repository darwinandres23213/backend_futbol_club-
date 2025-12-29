<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreDetallePartidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'detalles_partidos' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'detalles_partidos.*.partido_id' => [
                'required',
                'integer',
                'exists:partidos,id',
            ],
            'detalles_partidos.*.equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'detalles_partidos.*.visitante' => [
                'sometimes',
                'boolean',
            ],
            'detalles_partidos.*.goles_local' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'detalles_partidos.*.goles_visitante' => [
                'sometimes',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'detalles_partidos.required' => 'El campo detalles de partidos es obligatorio.',
            'detalles_partidos.array' => 'El campo detalles de partidos debe ser un array.',
            'detalles_partidos.min' => 'Debe incluir al menos un detalle de partido.',
            'detalles_partidos.max' => 'No se pueden procesar más de 100 detalles de partidos a la vez.',

            'detalles_partidos.*.partido_id.required' => 'El campo partido es obligatorio para todos los detalles.',
            'detalles_partidos.*.partido_id.integer' => 'El partido debe ser un número entero.',
            'detalles_partidos.*.partido_id.exists' => 'El partido seleccionado no existe.',

            'detalles_partidos.*.equipo_id.required' => 'El campo equipo es obligatorio para todos los detalles.',
            'detalles_partidos.*.equipo_id.integer' => 'El equipo debe ser un número entero.',
            'detalles_partidos.*.equipo_id.exists' => 'El equipo seleccionado no existe.',

            'detalles_partidos.*.visitante.boolean' => 'El campo visitante debe ser verdadero o falso.',

            'detalles_partidos.*.goles_local.integer' => 'Los goles local deben ser un número entero.',
            'detalles_partidos.*.goles_local.min' => 'Los goles local no pueden ser negativos.',

            'detalles_partidos.*.goles_visitante.integer' => 'Los goles visitante deben ser un número entero.',
            'detalles_partidos.*.goles_visitante.min' => 'Los goles visitante no pueden ser negativos.',
        ];
    }
}






