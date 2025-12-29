<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreCategoriaInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categorias_inventario' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'categorias_inventario.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'categorias_inventario.*.descripcion' => [
                'sometimes',
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'categorias_inventario.required' => 'El campo categorías de inventario es obligatorio.',
            'categorias_inventario.array' => 'El campo categorías de inventario debe ser un array.',
            'categorias_inventario.min' => 'Debe incluir al menos una categoría de inventario.',
            'categorias_inventario.max' => 'No se pueden procesar más de 100 categorías de inventario a la vez.',

            'categorias_inventario.*.nombre.required' => 'El campo nombre es obligatorio para todas las categorías.',
            'categorias_inventario.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'categorias_inventario.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'categorias_inventario.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'categorias_inventario.*.descripcion.string' => 'La descripción debe ser una cadena de texto.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('categorias_inventario') || ! is_array($this->categorias_inventario)) {
            return;
        }

        $categoriasPreparadas = array_map(
            fn ($categoria) => $this->prepareCategoria($categoria),
            $this->categorias_inventario
        );

        $this->merge(['categorias_inventario' => $categoriasPreparadas]);
    }

    private function prepareCategoria($categoria): array
    {
        if (! is_array($categoria)) {
            return $categoria;
        }

        $preparado = $categoria;

        if (isset($categoria['nombre'])) {
            $preparado['nombre'] = trim($categoria['nombre']);
        }

        if (isset($categoria['descripcion'])) {
            $preparado['descripcion'] = trim($categoria['descripcion']);
        }

        return $preparado;
    }
}






