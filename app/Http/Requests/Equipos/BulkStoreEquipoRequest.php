<?php

namespace App\Http\Requests\Equipos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'equipos' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'equipos.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'equipos.*.categoria_id' => [
                'required',
                'integer',
                'exists:categorias,id',
            ],
            'equipos.*.entrenador_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:entrenadores,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'equipos.required' => 'El campo equipos es obligatorio.',
            'equipos.array' => 'El campo equipos debe ser un array.',
            'equipos.min' => 'Debe incluir al menos un equipo.',
            'equipos.max' => 'No se pueden procesar más de 100 equipos a la vez.',

            'equipos.*.nombre.required' => 'El campo nombre es obligatorio para todos los equipos.',
            'equipos.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'equipos.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'equipos.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'equipos.*.categoria_id.required' => 'El campo categoría es obligatorio para todos los equipos.',
            'equipos.*.categoria_id.integer' => 'La categoría debe ser un número entero.',
            'equipos.*.categoria_id.exists' => 'La categoría seleccionada no existe.',

            'equipos.*.entrenador_id.integer' => 'El entrenador debe ser un número entero.',
            'equipos.*.entrenador_id.exists' => 'El entrenador seleccionado no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('equipos') || ! is_array($this->equipos)) {
            return;
        }

        $equiposPreparados = array_map(
            fn ($equipo) => $this->prepareEquipo($equipo),
            $this->equipos
        );

        $this->merge(['equipos' => $equiposPreparados]);
    }

    private function prepareEquipo($equipo): array
    {
        if (! is_array($equipo)) {
            return $equipo;
        }

        $preparado = $equipo;

        if (isset($equipo['nombre'])) {
            $preparado['nombre'] = trim($equipo['nombre']);
        }

        return $preparado;
    }
}

