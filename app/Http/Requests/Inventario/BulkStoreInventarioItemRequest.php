<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreInventarioItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items_inventario' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'items_inventario.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'items_inventario.*.categoria_inventario_id' => [
                'required',
                'integer',
                'exists:categorias_inventario,id',
            ],
            'items_inventario.*.stock_actual' => [
                'sometimes',
                'integer',
                'min:0',
            ],
            'items_inventario.*.estado' => [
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
            'items_inventario.required' => 'El campo items de inventario es obligatorio.',
            'items_inventario.array' => 'El campo items de inventario debe ser un array.',
            'items_inventario.min' => 'Debe incluir al menos un item de inventario.',
            'items_inventario.max' => 'No se pueden procesar más de 100 items de inventario a la vez.',

            'items_inventario.*.nombre.required' => 'El campo nombre es obligatorio para todos los items.',
            'items_inventario.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'items_inventario.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'items_inventario.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'items_inventario.*.categoria_inventario_id.required' => 'El campo categoría de inventario es obligatorio para todos los items.',
            'items_inventario.*.categoria_inventario_id.integer' => 'La categoría de inventario debe ser un número entero.',
            'items_inventario.*.categoria_inventario_id.exists' => 'La categoría de inventario seleccionada no existe.',

            'items_inventario.*.stock_actual.integer' => 'El stock actual debe ser un número entero.',
            'items_inventario.*.stock_actual.min' => 'El stock actual no puede ser negativo.',

            'items_inventario.*.estado.required' => 'El campo estado es obligatorio para todos los items.',
            'items_inventario.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'items_inventario.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'items_inventario.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: disponible, agotado, reservado, mantenimiento.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('items_inventario') || ! is_array($this->items_inventario)) {
            return;
        }

        $itemsPreparados = array_map(
            fn ($item) => $this->prepareItem($item),
            $this->items_inventario
        );

        $this->merge(['items_inventario' => $itemsPreparados]);
    }

    private function prepareItem($item): array
    {
        if (! is_array($item)) {
            return $item;
        }

        $preparado = $item;

        if (isset($item['nombre'])) {
            $preparado['nombre'] = trim($item['nombre']);
        }

        if (isset($item['estado'])) {
            $preparado['estado'] = strtolower(trim($item['estado']));
        }

        return $preparado;
    }
}






