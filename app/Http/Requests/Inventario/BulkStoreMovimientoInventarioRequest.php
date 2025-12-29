<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreMovimientoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'movimientos_inventario' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'movimientos_inventario.*.item_id' => [
                'required',
                'integer',
                'exists:inventario_items,id',
            ],
            'movimientos_inventario.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'movimientos_inventario.*.tipo' => [
                'required',
                'string',
                'max:50',
                Rule::in(['entrada', 'salida', 'ajuste', 'prestamo', 'devolucion']),
            ],
            'movimientos_inventario.*.cantidad' => [
                'required',
                'integer',
                'min:1',
            ],
            'movimientos_inventario.*.fecha' => [
                'required',
                'date',
            ],
            'movimientos_inventario.*.motivo' => [
                'sometimes',
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'movimientos_inventario.required' => 'El campo movimientos de inventario es obligatorio.',
            'movimientos_inventario.array' => 'El campo movimientos de inventario debe ser un array.',
            'movimientos_inventario.min' => 'Debe incluir al menos un movimiento de inventario.',
            'movimientos_inventario.max' => 'No se pueden procesar más de 100 movimientos de inventario a la vez.',

            'movimientos_inventario.*.item_id.required' => 'El campo item es obligatorio para todos los movimientos.',
            'movimientos_inventario.*.item_id.integer' => 'El item debe ser un número entero.',
            'movimientos_inventario.*.item_id.exists' => 'El item seleccionado no existe.',

            'movimientos_inventario.*.usuario_id.required' => 'El campo usuario es obligatorio para todos los movimientos.',
            'movimientos_inventario.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'movimientos_inventario.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'movimientos_inventario.*.tipo.required' => 'El campo tipo es obligatorio para todos los movimientos.',
            'movimientos_inventario.*.tipo.string' => 'El tipo debe ser una cadena de texto.',
            'movimientos_inventario.*.tipo.max' => 'El tipo no puede tener más de 50 caracteres.',
            'movimientos_inventario.*.tipo.in' => 'El tipo seleccionado no es válido. Los tipos permitidos son: entrada, salida, ajuste, prestamo, devolucion.',

            'movimientos_inventario.*.cantidad.required' => 'El campo cantidad es obligatorio para todos los movimientos.',
            'movimientos_inventario.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
            'movimientos_inventario.*.cantidad.min' => 'La cantidad debe ser al menos 1.',

            'movimientos_inventario.*.fecha.required' => 'El campo fecha es obligatorio para todos los movimientos.',
            'movimientos_inventario.*.fecha.date' => 'La fecha debe ser una fecha válida.',

            'movimientos_inventario.*.motivo.string' => 'El motivo debe ser una cadena de texto.',
            'movimientos_inventario.*.motivo.max' => 'El motivo no puede tener más de 500 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('movimientos_inventario') || ! is_array($this->movimientos_inventario)) {
            return;
        }

        $movimientosPreparados = array_map(
            fn ($movimiento) => $this->prepareMovimiento($movimiento),
            $this->movimientos_inventario
        );

        $this->merge(['movimientos_inventario' => $movimientosPreparados]);
    }

    private function prepareMovimiento($movimiento): array
    {
        if (! is_array($movimiento)) {
            return $movimiento;
        }

        $preparado = $movimiento;

        if (isset($movimiento['tipo'])) {
            $preparado['tipo'] = strtolower(trim($movimiento['tipo']));
        }

        if (isset($movimiento['motivo'])) {
            $preparado['motivo'] = trim($movimiento['motivo']);
        }

        return $preparado;
    }
}






