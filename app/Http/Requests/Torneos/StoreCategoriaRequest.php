<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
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
            'edad_min' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'edad_max' => [
                'required',
                'integer',
                'min:0',
                'max:100',
                'gte:edad_min',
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

            'edad_min.required' => 'El campo edad mínima es obligatorio.',
            'edad_min.integer' => 'La edad mínima debe ser un número entero.',
            'edad_min.min' => 'La edad mínima debe ser al menos 0.',
            'edad_min.max' => 'La edad mínima no puede ser mayor a 100.',

            'edad_max.required' => 'El campo edad máxima es obligatorio.',
            'edad_max.integer' => 'La edad máxima debe ser un número entero.',
            'edad_max.min' => 'La edad máxima debe ser al menos 0.',
            'edad_max.max' => 'La edad máxima no puede ser mayor a 100.',
            'edad_max.gte' => 'La edad máxima debe ser mayor o igual a la edad mínima.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nombre')) {
            $this->merge([
                'nombre' => trim($this->nombre),
            ]);
        }
    }
}






