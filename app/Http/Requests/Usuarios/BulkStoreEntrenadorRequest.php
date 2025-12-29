<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreEntrenadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entrenadores' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'entrenadores.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'entrenadores.*.licencia' => [
                'required',
                'string',
                'max:100',
                'distinct',
            ],
            'entrenadores.*.años_experiencia' => [
                'required',
                'integer',
                'min:0',
                'max:50',
            ],
            'entrenadores.*.especialidad' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'entrenadores.*.certificaciones' => [
                'sometimes',
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'entrenadores.required' => 'El campo entrenadores es obligatorio.',
            'entrenadores.array' => 'El campo entrenadores debe ser un array.',
            'entrenadores.min' => 'Debe incluir al menos un entrenador.',
            'entrenadores.max' => 'No se pueden procesar más de 100 entrenadores a la vez.',

            'entrenadores.*.usuario_id.required' => 'El campo usuario es obligatorio para todos los entrenadores.',
            'entrenadores.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'entrenadores.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'entrenadores.*.licencia.required' => 'El campo licencia es obligatorio para todos los entrenadores.',
            'entrenadores.*.licencia.string' => 'La licencia debe ser una cadena de texto.',
            'entrenadores.*.licencia.max' => 'La licencia no puede tener más de 100 caracteres.',
            'entrenadores.*.licencia.distinct' => 'No se permiten licencias duplicadas en el mismo lote.',

            'entrenadores.*.años_experiencia.required' => 'El campo años de experiencia es obligatorio para todos los entrenadores.',
            'entrenadores.*.años_experiencia.integer' => 'Los años de experiencia deben ser un número entero.',
            'entrenadores.*.años_experiencia.min' => 'Los años de experiencia no pueden ser negativos.',
            'entrenadores.*.años_experiencia.max' => 'Los años de experiencia no pueden ser mayores a 50.',

            'entrenadores.*.especialidad.string' => 'La especialidad debe ser una cadena de texto.',
            'entrenadores.*.especialidad.max' => 'La especialidad no puede tener más de 255 caracteres.',

            'entrenadores.*.certificaciones.string' => 'Las certificaciones deben ser una cadena de texto.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('entrenadores') || ! is_array($this->entrenadores)) {
            return;
        }

        $entrenadoresPreparados = array_map(
            fn ($entrenador) => $this->prepareEntrenador($entrenador),
            $this->entrenadores
        );

        $this->merge(['entrenadores' => $entrenadoresPreparados]);
    }

    private function prepareEntrenador($entrenador): array
    {
        if (! is_array($entrenador)) {
            return $entrenador;
        }

        $preparado = $entrenador;

        if (isset($entrenador['licencia'])) {
            $preparado['licencia'] = trim($entrenador['licencia']);
        }

        if (isset($entrenador['especialidad'])) {
            $preparado['especialidad'] = trim($entrenador['especialidad']);
        }

        if (isset($entrenador['certificaciones'])) {
            $preparado['certificaciones'] = trim($entrenador['certificaciones']);
        }

        return $preparado;
    }
}

