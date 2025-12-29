<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovimientoInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => [
                'required',
                'integer',
                'exists:inventario_items,id',
            ],
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'tipo' => [
                'required',
                'string',
                'max:50',
                Rule::in(['entrada', 'salida', 'ajuste', 'prestamo', 'devolucion']),
            ],
            'cantidad' => [
                'required',
                'integer',
                'min:1',
            ],
            'fecha' => [
                'required',
                'date',
            ],
            'motivo' => [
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
            'item_id.required' => 'El campo item es obligatorio.',
            'item_id.integer' => 'El item debe ser un número entero.',
            'item_id.exists' => 'El item seleccionado no existe.',

            'usuario_id.required' => 'El campo usuario es obligatorio.',
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'tipo.required' => 'El campo tipo es obligatorio.',
            'tipo.string' => 'El tipo debe ser una cadena de texto.',
            'tipo.max' => 'El tipo no puede tener más de 50 caracteres.',
            'tipo.in' => 'El tipo seleccionado no es válido. Los tipos permitidos son: entrada, salida, ajuste, prestamo, devolucion.',

            'cantidad.required' => 'El campo cantidad es obligatorio.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',

            'fecha.required' => 'El campo fecha es obligatorio.',
            'fecha.date' => 'La fecha debe ser una fecha válida.',

            'motivo.string' => 'El motivo debe ser una cadena de texto.',
            'motivo.max' => 'El motivo no puede tener más de 500 caracteres.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('tipo')) {
            $this->merge([
                'tipo' => strtolower(trim($this->tipo)),
            ]);
        }

        if ($this->has('motivo')) {
            $this->merge([
                'motivo' => trim($this->motivo),
            ]);
        }
    }
}






