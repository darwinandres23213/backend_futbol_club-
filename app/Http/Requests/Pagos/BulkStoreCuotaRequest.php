<?php

namespace App\Http\Requests\Pagos;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreCuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cuotas' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'cuotas.*.categoria_id' => [
                'required',
                'integer',
                'exists:categorias,id',
            ],
            'cuotas.*.valor_mensual' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
            ],
            'cuotas.*.fecha_inicio' => [
                'required',
                'date',
            ],
            'cuotas.*.fecha_fin' => [
                'required',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'cuotas.required' => 'El campo cuotas es obligatorio.',
            'cuotas.array' => 'El campo cuotas debe ser un array.',
            'cuotas.min' => 'Debe incluir al menos una cuota.',
            'cuotas.max' => 'No se pueden procesar más de 100 cuotas a la vez.',

            'cuotas.*.categoria_id.required' => 'El campo categoría es obligatorio para todas las cuotas.',
            'cuotas.*.categoria_id.integer' => 'La categoría debe ser un número entero.',
            'cuotas.*.categoria_id.exists' => 'La categoría seleccionada no existe.',

            'cuotas.*.valor_mensual.required' => 'El campo valor mensual es obligatorio para todas las cuotas.',
            'cuotas.*.valor_mensual.numeric' => 'El valor mensual debe ser un número.',
            'cuotas.*.valor_mensual.min' => 'El valor mensual no puede ser negativo.',
            'cuotas.*.valor_mensual.max' => 'El valor mensual no puede ser mayor a 9999999.99.',

            'cuotas.*.fecha_inicio.required' => 'El campo fecha de inicio es obligatorio para todas las cuotas.',
            'cuotas.*.fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',

            'cuotas.*.fecha_fin.required' => 'El campo fecha de fin es obligatorio para todas las cuotas.',
            'cuotas.*.fecha_fin.date' => 'La fecha de fin debe ser una fecha válida.',
        ];
    }
}






