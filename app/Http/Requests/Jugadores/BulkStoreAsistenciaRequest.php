<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asistencias' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'asistencias.*.jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'asistencias.*.fecha' => [
                'required',
                'date',
            ],
            'asistencias.*.estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['presente', 'ausente', 'justificado', 'tardanza']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'asistencias.required' => 'El campo asistencias es obligatorio.',
            'asistencias.array' => 'El campo asistencias debe ser un array.',
            'asistencias.min' => 'Debe incluir al menos una asistencia.',
            'asistencias.max' => 'No se pueden procesar más de 100 asistencias a la vez.',

            'asistencias.*.jugador_id.required' => 'El campo jugador es obligatorio para todas las asistencias.',
            'asistencias.*.jugador_id.integer' => 'El jugador debe ser un número entero.',
            'asistencias.*.jugador_id.exists' => 'El jugador seleccionado no existe.',

            'asistencias.*.fecha.required' => 'El campo fecha es obligatorio para todas las asistencias.',
            'asistencias.*.fecha.date' => 'La fecha debe ser una fecha válida.',

            'asistencias.*.estado.required' => 'El campo estado es obligatorio para todas las asistencias.',
            'asistencias.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'asistencias.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'asistencias.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: presente, ausente, justificado, tardanza.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('asistencias') || ! is_array($this->asistencias)) {
            return;
        }

        $asistenciasPreparadas = array_map(
            fn ($asistencia) => $this->prepareAsistencia($asistencia),
            $this->asistencias
        );

        $this->merge(['asistencias' => $asistenciasPreparadas]);
    }

    private function prepareAsistencia($asistencia): array
    {
        if (! is_array($asistencia)) {
            return $asistencia;
        }

        $preparado = $asistencia;

        if (isset($asistencia['estado'])) {
            $preparado['estado'] = strtolower(trim($asistencia['estado']));
        }

        return $preparado;
    }
}






