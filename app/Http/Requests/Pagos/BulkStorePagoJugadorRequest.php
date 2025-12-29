<?php

namespace App\Http\Requests\Pagos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStorePagoJugadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pagos_jugador' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'pagos_jugador.*.jugador_id' => [
                'required',
                'integer',
                'exists:jugadores,id',
            ],
            'pagos_jugador.*.cuota_id' => [
                'required',
                'integer',
                'exists:cuotas,id',
            ],
            'pagos_jugador.*.mes' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
            'pagos_jugador.*.anio' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],
            'pagos_jugador.*.valor_pagado' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
            ],
            'pagos_jugador.*.estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['pendiente', 'pagado', 'cancelado', 'vencido']),
            ],
            'pagos_jugador.*.fecha_pago' => [
                'required',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'pagos_jugador.required' => 'El campo pagos de jugador es obligatorio.',
            'pagos_jugador.array' => 'El campo pagos de jugador debe ser un array.',
            'pagos_jugador.min' => 'Debe incluir al menos un pago de jugador.',
            'pagos_jugador.max' => 'No se pueden procesar más de 100 pagos de jugador a la vez.',

            'pagos_jugador.*.jugador_id.required' => 'El campo jugador es obligatorio para todos los pagos.',
            'pagos_jugador.*.jugador_id.integer' => 'El jugador debe ser un número entero.',
            'pagos_jugador.*.jugador_id.exists' => 'El jugador seleccionado no existe.',

            'pagos_jugador.*.cuota_id.required' => 'El campo cuota es obligatorio para todos los pagos.',
            'pagos_jugador.*.cuota_id.integer' => 'La cuota debe ser un número entero.',
            'pagos_jugador.*.cuota_id.exists' => 'La cuota seleccionada no existe.',

            'pagos_jugador.*.mes.required' => 'El campo mes es obligatorio para todos los pagos.',
            'pagos_jugador.*.mes.integer' => 'El mes debe ser un número entero.',
            'pagos_jugador.*.mes.min' => 'El mes debe ser al menos 1.',
            'pagos_jugador.*.mes.max' => 'El mes no puede ser mayor a 12.',

            'pagos_jugador.*.anio.required' => 'El campo año es obligatorio para todos los pagos.',
            'pagos_jugador.*.anio.integer' => 'El año debe ser un número entero.',
            'pagos_jugador.*.anio.min' => 'El año debe ser al menos 2000.',
            'pagos_jugador.*.anio.max' => 'El año no puede ser mayor a 2100.',

            'pagos_jugador.*.valor_pagado.required' => 'El campo valor pagado es obligatorio para todos los pagos.',
            'pagos_jugador.*.valor_pagado.numeric' => 'El valor pagado debe ser un número.',
            'pagos_jugador.*.valor_pagado.min' => 'El valor pagado no puede ser negativo.',
            'pagos_jugador.*.valor_pagado.max' => 'El valor pagado no puede ser mayor a 9999999.99.',

            'pagos_jugador.*.estado.required' => 'El campo estado es obligatorio para todos los pagos.',
            'pagos_jugador.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'pagos_jugador.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'pagos_jugador.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: pendiente, pagado, cancelado, vencido.',

            'pagos_jugador.*.fecha_pago.required' => 'El campo fecha de pago es obligatorio para todos los pagos.',
            'pagos_jugador.*.fecha_pago.date' => 'La fecha de pago debe ser una fecha válida.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('pagos_jugador') || ! is_array($this->pagos_jugador)) {
            return;
        }

        $pagosPreparados = array_map(
            fn ($pago) => $this->preparePago($pago),
            $this->pagos_jugador
        );

        $this->merge(['pagos_jugador' => $pagosPreparados]);
    }

    private function preparePago($pago): array
    {
        if (! is_array($pago)) {
            return $pago;
        }

        $preparado = $pago;

        if (isset($pago['estado'])) {
            $preparado['estado'] = strtolower(trim($pago['estado']));
        }

        return $preparado;
    }
}






