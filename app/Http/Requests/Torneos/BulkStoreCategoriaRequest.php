<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categorias' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'categorias.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'categorias.*.edad_min' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
            'categorias.*.edad_max' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'categorias.required' => 'El campo categorías es obligatorio.',
            'categorias.array' => 'El campo categorías debe ser un array.',
            'categorias.min' => 'Debe incluir al menos una categoría.',
            'categorias.max' => 'No se pueden procesar más de 100 categorías a la vez.',

            'categorias.*.nombre.required' => 'El campo nombre es obligatorio para todas las categorías.',
            'categorias.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'categorias.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'categorias.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'categorias.*.edad_min.required' => 'El campo edad mínima es obligatorio para todas las categorías.',
            'categorias.*.edad_min.integer' => 'La edad mínima debe ser un número entero.',
            'categorias.*.edad_min.min' => 'La edad mínima debe ser al menos 0.',
            'categorias.*.edad_min.max' => 'La edad mínima no puede ser mayor a 100.',

            'categorias.*.edad_max.required' => 'El campo edad máxima es obligatorio para todas las categorías.',
            'categorias.*.edad_max.integer' => 'La edad máxima debe ser un número entero.',
            'categorias.*.edad_max.min' => 'La edad máxima debe ser al menos 0.',
            'categorias.*.edad_max.max' => 'La edad máxima no puede ser mayor a 100.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('categorias') || ! is_array($this->categorias)) {
            return;
        }

        $categoriasPreparadas = array_map(
            fn ($categoria) => $this->prepareCategoria($categoria),
            $this->categorias
        );

        $this->merge(['categorias' => $categoriasPreparadas]);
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

        return $preparado;
    }
}






