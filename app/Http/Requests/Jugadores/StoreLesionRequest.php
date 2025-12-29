<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLesionRequest extends FormRequest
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
            'fecha_inicio' => [
                'required',
                'date',
            ],
            'fecha_fin' => [
                'sometimes',
                'nullable',
                'date',
                'after_or_equal:fecha_inicio',
            ],
            'gravedad' => [
                'required',
                'string',
                'max:50',
                Rule::in(['leve', 'moderada', 'grave', 'muy_grave']),
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['activa', 'curada', 'en_tratamiento']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jugador_id.required' => 'El campo jugador es obligatorio.',
            'jugador_id.integer' => 'El jugador debe ser un número entero.',
            'jugador_id.exists' => 'El jugador seleccionado no existe.',

            'fecha_inicio.required' => 'El campo fecha de inicio es obligatorio.',
            'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',

            'fecha_fin.date' => 'La fecha de fin debe ser una fecha válida.',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio.',

            'gravedad.required' => 'El campo gravedad es obligatorio.',
            'gravedad.string' => 'La gravedad debe ser una cadena de texto.',
            'gravedad.max' => 'La gravedad no puede tener más de 50 caracteres.',
            'gravedad.in' => 'La gravedad seleccionada no es válida. Las opciones permitidas son: leve, moderada, grave, muy_grave.',

            'estado.required' => 'El campo estado es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activa, curada, en_tratamiento.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('gravedad')) {
            $this->merge([
                'gravedad' => strtolower(trim($this->gravedad)),
            ]);
        }

        if ($this->has('estado')) {
            $this->merge([
                'estado' => strtolower(trim($this->estado)),
            ]);
        }
    }
}






