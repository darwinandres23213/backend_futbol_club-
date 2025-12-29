<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAsistenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jugador_id' => [
                'sometimes',
                'integer',
                'exists:jugadores,id',
            ],
            'fecha' => [
                'sometimes',
                'date',
            ],
            'estado' => [
                'sometimes',
                'string',
                'max:50',
                Rule::in(['presente', 'ausente', 'justificado', 'tardanza']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jugador_id.integer' => 'El jugador debe ser un número entero.',
            'jugador_id.exists' => 'El jugador seleccionado no existe.',

            'fecha.date' => 'La fecha debe ser una fecha válida.',

            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: presente, ausente, justificado, tardanza.',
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






