<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventarioItemRequest extends FormRequest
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
            'categoria_inventario_id' => [
                'required',
                'integer',
                'exists:categorias_inventario,id',
            ],
            'stock_actual' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['disponible', 'agotado', 'reservado', 'mantenimiento']),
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

            'categoria_inventario_id.required' => 'El campo categoría de inventario es obligatorio.',
            'categoria_inventario_id.integer' => 'La categoría de inventario debe ser un número entero.',
            'categoria_inventario_id.exists' => 'La categoría de inventario seleccionada no existe.',

            'stock_actual.integer' => 'El stock actual debe ser un número entero.',
            'stock_actual.min' => 'El stock actual no puede ser negativo.',

            'estado.required' => 'El campo estado es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: disponible, agotado, reservado, mantenimiento.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nombre')) {
            $this->merge([
                'nombre' => trim($this->nombre),
            ]);
        }

        if ($this->has('estado')) {
            $this->merge([
                'estado' => strtolower(trim($this->estado)),
            ]);
        }
    }
}






