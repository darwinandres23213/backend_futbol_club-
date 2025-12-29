<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreAcudienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'acudientes' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'acudientes.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'acudientes.*.relacion' => [
                'required',
                'string',
                'max:50',
                Rule::in(['padre', 'madre', 'tutor', 'abuelo', 'abuela', 'tio', 'tia', 'otro']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'acudientes.required' => 'El campo acudientes es obligatorio.',
            'acudientes.array' => 'El campo acudientes debe ser un array.',
            'acudientes.min' => 'Debe incluir al menos un acudiente.',
            'acudientes.max' => 'No se pueden procesar más de 100 acudientes a la vez.',

            'acudientes.*.usuario_id.required' => 'El campo usuario es obligatorio para todos los acudientes.',
            'acudientes.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'acudientes.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'acudientes.*.relacion.required' => 'El campo relación es obligatorio para todos los acudientes.',
            'acudientes.*.relacion.string' => 'La relación debe ser una cadena de texto.',
            'acudientes.*.relacion.max' => 'La relación no puede tener más de 50 caracteres.',
            'acudientes.*.relacion.in' => 'La relación seleccionada no es válida. Las relaciones permitidas son: padre, madre, tutor, abuelo, abuela, tio, tia, otro.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('acudientes') || ! is_array($this->acudientes)) {
            return;
        }

        $acudientesPreparados = array_map(
            fn ($acudiente) => $this->prepareAcudiente($acudiente),
            $this->acudientes
        );

        $this->merge(['acudientes' => $acudientesPreparados]);
    }

    private function prepareAcudiente($acudiente): array
    {
        if (! is_array($acudiente)) {
            return $acudiente;
        }

        $preparado = $acudiente;

        if (isset($acudiente['relacion'])) {
            $preparado['relacion'] = strtolower(trim($acudiente['relacion']));
        }

        return $preparado;
    }
}






