<?php

namespace App\Http\Requests\Pagos;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id' => [
                'sometimes',
                'integer',
                'exists:categorias,id',
            ],
            'valor_mensual' => [
                'sometimes',
                'numeric',
                'min:0',
                'max:9999999.99',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.integer' => 'La categoría debe ser un número entero.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',

            'valor_mensual.numeric' => 'El valor mensual debe ser un número.',
            'valor_mensual.min' => 'El valor mensual no puede ser negativo.',
            'valor_mensual.max' => 'El valor mensual no puede ser mayor a 9999999.99.',
        ];
    }
}






