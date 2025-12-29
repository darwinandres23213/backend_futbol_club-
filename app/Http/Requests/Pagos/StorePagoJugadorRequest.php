<?php

namespace App\Http\Requests\Pagos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePagoJugadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'cuota_id' => [
                'required',
                'integer',
                'exists:cuotas,id',
            ],
            'mes' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
            'anio' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
            'valor_pagado' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['pendiente', 'pagado', 'cancelado', 'vencido']),
            ],
            'fecha_pago' => [
                'required',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jugador_id.required' => 'El campo jugador es obligatorio.',
            'jugador_id.integer' => 'El jugador debe ser un número entero.',
            'jugador_id.exists' => 'El jugador seleccionado no existe.',

            'cuota_id.required' => 'El campo cuota es obligatorio.',
            'cuota_id.integer' => 'La cuota debe ser un número entero.',
            'cuota_id.exists' => 'La cuota seleccionada no existe.',

            'mes.required' => 'El campo mes es obligatorio.',
            'mes.integer' => 'El mes debe ser un número entero.',
            'mes.min' => 'El mes debe ser al menos 1.',
            'mes.max' => 'El mes no puede ser mayor a 12.',

            'anio.required' => 'El campo año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año debe ser al menos 2000.',
            'anio.max' => 'El año no puede ser mayor a 2100.',

            'valor_pagado.required' => 'El campo valor pagado es obligatorio.',
            'valor_pagado.numeric' => 'El valor pagado debe ser un número.',
            'valor_pagado.min' => 'El valor pagado no puede ser negativo.',
            'valor_pagado.max' => 'El valor pagado no puede ser mayor a 9999999.99.',

            'estado.required' => 'El campo estado es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: pendiente, pagado, cancelado, vencido.',

            'fecha_pago.required' => 'El campo fecha de pago es obligatorio.',
            'fecha_pago.date' => 'La fecha de pago debe ser una fecha válida.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('estado')) {
            $this->merge([
                'estado' => strtolower(trim($this->estado)),
            ]);
        }
    }
}






