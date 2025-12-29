<?php

namespace App\Http\Requests\Jugadores;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreJugadorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jugadores' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'jugadores.*.nombre_completo' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'jugadores.*.fecha_nacimiento' => [
                'required',
                'date',
                'before:today',
            ],
            'jugadores.*.edad' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
            'jugadores.*.posicion' => [
                'required',
                'string',
                'max:50',
                Rule::in(['portero', 'defensor', 'mediocampista', 'delantero']),
            ],
            'jugadores.*.estado' => [
                'required',
                'string',
                'max:50',
                Rule::in(['activo', 'lesionado', 'suspendido', 'inactivo']),
            ],
            'jugadores.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'jugadores.*.equipo_id' => [
                'required',
                'integer',
                'exists:equipos,id',
            ],
            'jugadores.*.acudiente_id' => [
                'required',
                'integer',
                'exists:acudientes,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jugadores.required' => 'El campo jugadores es obligatorio.',
            'jugadores.array' => 'El campo jugadores debe ser un array.',
            'jugadores.min' => 'Debe incluir al menos un jugador.',
            'jugadores.max' => 'No se pueden procesar más de 100 jugadores a la vez.',

            'jugadores.*.nombre_completo.required' => 'El campo nombre completo es obligatorio para todos los jugadores.',
            'jugadores.*.nombre_completo.string' => 'El nombre completo debe ser una cadena de texto.',
            'jugadores.*.nombre_completo.max' => 'El nombre completo no puede tener más de 255 caracteres.',
            'jugadores.*.nombre_completo.min' => 'El nombre completo debe tener al menos 2 caracteres.',

            'jugadores.*.fecha_nacimiento.required' => 'El campo fecha de nacimiento es obligatorio para todos los jugadores.',
            'jugadores.*.fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'jugadores.*.fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',

            'jugadores.*.edad.required' => 'El campo edad es obligatorio para todos los jugadores.',
            'jugadores.*.edad.integer' => 'La edad debe ser un número entero.',
            'jugadores.*.edad.min' => 'La edad debe ser al menos 1.',
            'jugadores.*.edad.max' => 'La edad no puede ser mayor a 100.',

            'jugadores.*.posicion.required' => 'El campo posición es obligatorio para todos los jugadores.',
            'jugadores.*.posicion.string' => 'La posición debe ser una cadena de texto.',
            'jugadores.*.posicion.max' => 'La posición no puede tener más de 50 caracteres.',
            'jugadores.*.posicion.in' => 'La posición seleccionada no es válida. Las posiciones permitidas son: portero, defensor, mediocampista, delantero.',

            'jugadores.*.estado.required' => 'El campo estado es obligatorio para todos los jugadores.',
            'jugadores.*.estado.string' => 'El estado debe ser una cadena de texto.',
            'jugadores.*.estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'jugadores.*.estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activo, lesionado, suspendido, inactivo.',

            'jugadores.*.usuario_id.required' => 'El campo usuario es obligatorio para todos los jugadores.',
            'jugadores.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'jugadores.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'jugadores.*.equipo_id.required' => 'El campo equipo es obligatorio para todos los jugadores.',
            'jugadores.*.equipo_id.integer' => 'El equipo debe ser un número entero.',
            'jugadores.*.equipo_id.exists' => 'El equipo seleccionado no existe.',

            'jugadores.*.acudiente_id.required' => 'El campo acudiente es obligatorio para todos los jugadores.',
            'jugadores.*.acudiente_id.integer' => 'El acudiente debe ser un número entero.',
            'jugadores.*.acudiente_id.exists' => 'El acudiente seleccionado no existe.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('jugadores') || ! is_array($this->jugadores)) {
            return;
        }

        $jugadoresPreparados = array_map(
            fn ($jugador) => $this->prepareJugador($jugador),
            $this->jugadores
        );

        $this->merge(['jugadores' => $jugadoresPreparados]);
    }

    private function prepareJugador($jugador): array
    {
        if (! is_array($jugador)) {
            return $jugador;
        }

        $preparado = $jugador;

        if (isset($jugador['nombre_completo'])) {
            $preparado['nombre_completo'] = trim($jugador['nombre_completo']);
        }

        if (isset($jugador['posicion'])) {
            $preparado['posicion'] = strtolower(trim($jugador['posicion']));
        }

        if (isset($jugador['estado'])) {
            $preparado['estado'] = strtolower(trim($jugador['estado']));
        }

        return $preparado;
    }
}

