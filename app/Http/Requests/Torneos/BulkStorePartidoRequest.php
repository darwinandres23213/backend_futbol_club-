<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStorePartidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'partidos' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'partidos.*.torneo_id' => [
                'required',
                'integer',
                'exists:torneos,id',
            ],
            'partidos.*.fecha' => [
                'required',
                'date',
            ],
            'partidos.*.lugar' => [
                'required',
                'string',
                'max:255',
            ],
            'partidos.*.goles_totales' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'partidos.*.hora_inicio' => [
                'required',
                'integer',
                'min:0',
                'max:2359',
            ],
            'partidos.*.hora_fin' => [
                'required',
                'integer',
                'min:0',
                'max:2359',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'partidos.required' => 'El campo partidos es obligatorio.',
            'partidos.array' => 'El campo partidos debe ser un array.',
            'partidos.min' => 'Debe incluir al menos un partido.',
            'partidos.max' => 'No se pueden procesar más de 100 partidos a la vez.',

            'partidos.*.torneo_id.required' => 'El campo torneo es obligatorio para todos los partidos.',
            'partidos.*.torneo_id.integer' => 'El torneo debe ser un número entero.',
            'partidos.*.torneo_id.exists' => 'El torneo seleccionado no existe.',

            'partidos.*.fecha.required' => 'El campo fecha es obligatorio para todos los partidos.',
            'partidos.*.fecha.date' => 'La fecha debe ser una fecha válida.',

            'partidos.*.lugar.required' => 'El campo lugar es obligatorio para todos los partidos.',
            'partidos.*.lugar.string' => 'El lugar debe ser una cadena de texto.',
            'partidos.*.lugar.max' => 'El lugar no puede tener más de 255 caracteres.',

            'partidos.*.goles_totales.integer' => 'Los goles totales deben ser un número entero.',
            'partidos.*.goles_totales.min' => 'Los goles totales no pueden ser negativos.',

            'partidos.*.hora_inicio.required' => 'El campo hora de inicio es obligatorio para todos los partidos.',
            'partidos.*.hora_inicio.integer' => 'La hora de inicio debe ser un número entero (formato HHMM).',
            'partidos.*.hora_inicio.min' => 'La hora de inicio debe ser al menos 0.',
            'partidos.*.hora_inicio.max' => 'La hora de inicio no puede ser mayor a 2359.',

            'partidos.*.hora_fin.required' => 'El campo hora de fin es obligatorio para todos los partidos.',
            'partidos.*.hora_fin.integer' => 'La hora de fin debe ser un número entero (formato HHMM).',
            'partidos.*.hora_fin.min' => 'La hora de fin debe ser al menos 0.',
            'partidos.*.hora_fin.max' => 'La hora de fin no puede ser mayor a 2359.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('partidos') || ! is_array($this->partidos)) {
            return;
        }

        $partidosPreparados = array_map(
            fn ($partido) => $this->preparePartido($partido),
            $this->partidos
        );

        $this->merge(['partidos' => $partidosPreparados]);
    }

    private function preparePartido($partido): array
    {
        if (! is_array($partido)) {
            return $partido;
        }

        $preparado = $partido;

        if (isset($partido['lugar'])) {
            $preparado['lugar'] = trim($partido['lugar']);
        }

        return $preparado;
    }
}






