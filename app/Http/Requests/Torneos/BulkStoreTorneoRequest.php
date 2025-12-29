<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreTorneoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'torneos' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'torneos.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'torneos.*.temporada' => [
                'required',
                'string',
                'max:50',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'torneos.required' => 'El campo torneos es obligatorio.',
            'torneos.array' => 'El campo torneos debe ser un array.',
            'torneos.min' => 'Debe incluir al menos un torneo.',
            'torneos.max' => 'No se pueden procesar más de 100 torneos a la vez.',

            'torneos.*.nombre.required' => 'El campo nombre es obligatorio para todos los torneos.',
            'torneos.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'torneos.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'torneos.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'torneos.*.temporada.required' => 'El campo temporada es obligatorio para todos los torneos.',
            'torneos.*.temporada.string' => 'La temporada debe ser una cadena de texto.',
            'torneos.*.temporada.max' => 'La temporada no puede tener más de 50 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('torneos') || ! is_array($this->torneos)) {
            return;
        }

        $torneosPreparados = array_map(
            fn ($torneo) => $this->prepareTorneo($torneo),
            $this->torneos
        );

        $this->merge(['torneos' => $torneosPreparados]);
    }

    private function prepareTorneo($torneo): array
    {
        if (! is_array($torneo)) {
            return $torneo;
        }

        $preparado = $torneo;

        if (isset($torneo['nombre'])) {
            $preparado['nombre'] = trim($torneo['nombre']);
        }

        if (isset($torneo['temporada'])) {
            $preparado['temporada'] = trim($torneo['temporada']);
        }

        return $preparado;
    }
}






