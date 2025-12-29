<?php

namespace App\Http\Requests\Torneos;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInscripcionTorneoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'torneo_id' => [
                'required',
                'integer',
                'exists:torneos,id',
            ],
            'equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['inscrito', 'confirmado', 'retirado', 'descalificado']),
            ],
            'posicion_final' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'torneo_id.required' => 'El campo torneo es obligatorio.',
            'torneo_id.integer' => 'El torneo debe ser un número entero.',
            'torneo_id.exists' => 'El torneo seleccionado no existe.',

            'equipo_id.required' => 'El campo equipo es obligatorio.',
            'equipo_id.integer' => 'El equipo debe ser un número entero.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',

            'estado.required' => 'El campo estado es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: inscrito, confirmado, retirado, descalificado.',

            'posicion_final.integer' => 'La posición final debe ser un número entero.',
            'posicion_final.min' => 'La posición final debe ser al menos 1.',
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






