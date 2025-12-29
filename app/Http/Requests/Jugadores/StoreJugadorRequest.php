<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJugadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_completo' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'fecha_nacimiento' => [
                'required',
                'date',
                'before:today',
            ],
            'edad' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
            'posicion' => [
                'required',
                'string',
                'max:50',
                Rule::in(['portero', 'defensor', 'mediocampista', 'delantero']),
            ],
            'estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['activo', 'lesionado', 'suspendido', 'inactivo']),
            ],
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'acudiente_id' => [
                'required',
                'integer',
                'exists:acudientes,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'El campo nombre completo es obligatorio.',
            'nombre_completo.string' => 'El nombre completo debe ser una cadena de texto.',
            'nombre_completo.max' => 'El nombre completo no puede tener más de 255 caracteres.',
            'nombre_completo.min' => 'El nombre completo debe tener al menos 2 caracteres.',

            'fecha_nacimiento.required' => 'El campo fecha de nacimiento es obligatorio.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',

            'edad.required' => 'El campo edad es obligatorio.',
            'edad.integer' => 'La edad debe ser un número entero.',
            'edad.min' => 'La edad debe ser al menos 1.',
            'edad.max' => 'La edad no puede ser mayor a 100.',

            'posicion.required' => 'El campo posición es obligatorio.',
            'posicion.string' => 'La posición debe ser una cadena de texto.',
            'posicion.max' => 'La posición no puede tener más de 50 caracteres.',
            'posicion.in' => 'La posición seleccionada no es válida. Las posiciones permitidas son: portero, defensor, mediocampista, delantero.',

            'estado.required' => 'El campo estado es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activo, lesionado, suspendido, inactivo.',

            'usuario_id.required' => 'El campo usuario es obligatorio.',
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'equipo_id.required' => 'El campo equipo es obligatorio.',
            'equipo_id.integer' => 'El equipo debe ser un número entero.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',

            'acudiente_id.required' => 'El campo acudiente es obligatorio.',
            'acudiente_id.integer' => 'El acudiente debe ser un número entero.',
            'acudiente_id.exists' => 'El acudiente seleccionado no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nombre_completo')) {
            $this->merge([
                'nombre_completo' => trim($this->nombre_completo),
            ]);
        }

        if ($this->has('posicion')) {
            $this->merge([
                'posicion' => strtolower(trim($this->posicion)),
            ]);
        }

        if ($this->has('estado')) {
            $this->merge([
                'estado' => strtolower(trim($this->estado)),
            ]);
        }
    }
}






