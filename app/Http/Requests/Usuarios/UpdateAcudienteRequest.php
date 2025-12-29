<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAcudienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'sometimes',
                'integer',
                'exists:usuarios,id',
            ],
            'relacion' => [
                'sometimes',
                'string',
                'max:50',
                Rule::in(['padre', 'madre', 'tutor', 'abuelo', 'abuela', 'tio', 'tia', 'otro']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'relacion.string' => 'La relación debe ser una cadena de texto.',
            'relacion.max' => 'La relación no puede tener más de 50 caracteres.',
            'relacion.in' => 'La relación seleccionada no es válida. Las relaciones permitidas son: padre, madre, tutor, abuelo, abuela, tio, tia, otro.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('relacion')) {
            $this->merge([
                'relacion' => strtolower(trim($this->relacion)),
            ]);
        }
    }
}






