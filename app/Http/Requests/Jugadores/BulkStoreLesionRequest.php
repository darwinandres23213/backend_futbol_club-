<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreLesionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesiones' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'lesiones.*.jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'lesiones.*.fecha_inicio' => [
                'required',
                'date',
            ],
            'lesiones.*.fecha_fin' => [
                'sometimes',
                'nullable',
                'date',
            ],
            'lesiones.*.gravedad' => [
                'required',
                'string',
                'max:50',
                Rule::in(['leve', 'moderada', 'grave', 'muy_grave']),
            ],
            'lesiones.*.estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['activa', 'curada', 'en_tratamiento']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'lesiones.required' => 'El campo lesiones es obligatorio.',
            'lesiones.array' => 'El campo lesiones debe ser un array.',
            'lesiones.min' => 'Debe incluir al menos una lesión.',
            'lesiones.max' => 'No se pueden procesar más de 100 lesiones a la vez.',

            'lesiones.*.jugador_id.required' => 'El campo jugador es obligatorio para todas las lesiones.',
            'lesiones.*.jugador_id.integer' => 'El jugador debe ser un número entero.',
            'lesiones.*.jugador_id.exists' => 'El jugador seleccionado no existe.',

            'lesiones.*.fecha_inicio.required' => 'El campo fecha de inicio es obligatorio para todas las lesiones.',
            'lesiones.*.fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',

            'lesiones.*.fecha_fin.date' => 'La fecha de fin debe ser una fecha válida.',

            'lesiones.*.gravedad.required' => 'El campo gravedad es obligatorio para todas las lesiones.',
            'lesiones.*.gravedad.string' => 'La gravedad debe ser una cadena de texto.',
            'lesiones.*.gravedad.max' => 'La gravedad no puede tener más de 50 caracteres.',
            'lesiones.*.gravedad.in' => 'La gravedad seleccionada no es válida. Las opciones permitidas son: leve, moderada, grave, muy_grave.',

            'lesiones.*.estado.required' => 'El campo estado es obligatorio para todas las lesiones.',
            'lesiones.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'lesiones.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'lesiones.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activa, curada, en_tratamiento.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('lesiones') || ! is_array($this->lesiones)) {
            return;
        }

        $lesionesPreparadas = array_map(
            fn ($lesion) => $this->prepareLesion($lesion),
            $this->lesiones
        );

        $this->merge(['lesiones' => $lesionesPreparadas]);
    }

    private function prepareLesion($lesion): array
    {
        if (! is_array($lesion)) {
            return $lesion;
        }

        $preparado = $lesion;

        if (isset($lesion['gravedad'])) {
            $preparado['gravedad'] = strtolower(trim($lesion['gravedad']));
        }

        if (isset($lesion['estado'])) {
            $preparado['estado'] = strtolower(trim($lesion['estado']));
        }

        return $preparado;
    }
}






