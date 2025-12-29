<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;

class StoreTokenRecuperacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'token' => [
                'required',
                'string',
                'max:255',
                'unique:tokens_recuperacion,token',
            ],
            'fecha_creacion' => [
                'required',
                'date',
            ],
            'expira_en' => [
                'required',
                'date',
                'after_or_equal:fecha_creacion',
            ],
            'usado' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'El campo usuario es obligatorio.',
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'token.required' => 'El campo token es obligatorio.',
            'token.string' => 'El token debe ser una cadena de texto.',
            'token.max' => 'El token no puede tener más de 255 caracteres.',
            'token.unique' => 'Este token ya está registrado.',

            'fecha_creacion.required' => 'El campo fecha de creación es obligatorio.',
            'fecha_creacion.date' => 'La fecha de creación debe ser una fecha válida.',

            'expira_en.required' => 'El campo fecha de expiración es obligatorio.',
            'expira_en.date' => 'La fecha de expiración debe ser una fecha válida.',
            'expira_en.after_or_equal' => 'La fecha de expiración debe ser igual o posterior a la fecha de creación.',

            'usado.boolean' => 'El campo usado debe ser verdadero o falso.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('token')) {
            $this->merge([
                'token' => trim($this->token),
            ]);
        }
    }
}






