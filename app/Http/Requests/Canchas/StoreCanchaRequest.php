<?php

namespace App\Http\Requests\Canchas;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCanchaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'direccion' => [
                'required',
                'string',
                'max:500',
                'min:5',
            ],
            'tipo' => [
                'required',
                'string',
                'max:50',
                Rule::in(['futbol_11', 'futbol_8', 'futbol_5', 'futbol_sala']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'direccion.required' => 'El campo dirección es obligatorio.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 500 caracteres.',
            'direccion.min' => 'La dirección debe tener al menos 5 caracteres.',

            'tipo.required' => 'El campo tipo es obligatorio.',
            'tipo.string' => 'El tipo debe ser una cadena de texto.',
            'tipo.max' => 'El tipo no puede tener más de 50 caracteres.',
            'tipo.in' => 'El tipo debe ser uno de los siguientes: futbol_11, futbol_8, futbol_5, futbol_sala.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nombre')) {
            $this->merge([
                'nombre' => trim($this->nombre),
            ]);
        }

        if ($this->has('direccion')) {
            $this->merge([
                'direccion' => trim($this->direccion),
            ]);
        }

        if ($this->has('tipo')) {
            $this->merge([
                'tipo' => trim($this->tipo),
            ]);
        }
    }
}

