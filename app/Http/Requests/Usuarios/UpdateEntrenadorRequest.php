<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEntrenadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $entrenadorId = $this->route('entrenador') ?? $this->route('id') ?? $this->input('id');

        return [
            'usuario_id' => [
                'sometimes',
                'integer',
                'exists:usuarios,id',
            ],
            'licencia' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('entrenadores', 'licencia')->ignore($entrenadorId),
            ],
            'años_experiencia' => [
                'sometimes',
                'integer',
                'min:0',
                'max:50',
            ],
            'especialidad' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'certificaciones' => [
                'sometimes',
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'licencia.string' => 'La licencia debe ser una cadena de texto.',
            'licencia.max' => 'La licencia no puede tener más de 100 caracteres.',
            'licencia.unique' => 'Esta licencia ya está registrada.',

            'años_experiencia.integer' => 'Los años de experiencia deben ser un número entero.',
            'años_experiencia.min' => 'Los años de experiencia no pueden ser negativos.',
            'años_experiencia.max' => 'Los años de experiencia no pueden ser mayores a 50.',

            'especialidad.string' => 'La especialidad debe ser una cadena de texto.',
            'especialidad.max' => 'La especialidad no puede tener más de 255 caracteres.',

            'certificaciones.string' => 'Las certificaciones deben ser una cadena de texto.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('licencia')) {
            $this->merge([
                'licencia' => trim($this->licencia),
            ]);
        }

        if ($this->has('especialidad')) {
            $this->merge([
                'especialidad' => trim($this->especialidad),
            ]);
        }

        if ($this->has('certificaciones')) {
            $this->merge([
                'certificaciones' => trim($this->certificaciones),
            ]);
        }
    }
}

