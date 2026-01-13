<?php

namespace App\Http\Requests\Usuarios;

use App\Models\Usuario\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Los usuarios pueden actualizar solo su propia información.
     * El administrador puede actualizar cualquier usuario.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof Usuario) {
            return false;
        }

        // Obtener el usuario que se está actualizando desde la ruta
        $usuarioId = $this->route('usuario') ?? $this->route('id');
        
        if (!$usuarioId) {
            return false;
        }

        $usuario = Usuario::findOrFail($usuarioId);

        return $this->user()->can('update', $usuario);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $usuarioId = $this->route('usuario') ?? $this->route('id') ?? $this->input('id');

        return [
            'nombre' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'email' => [
                'sometimes',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($usuarioId),
            ],
            'telefono' => [
                'sometimes',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'password' => [
                'sometimes',
                'nullable',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])/', // Al menos una minúscula, una mayúscula, un número y un carácter especial
            ],
            'rol' => [
                'sometimes',
                'string',
                'max:50',
                Rule::in(['administrador', 'entrenador', 'jugador', 'acudiente', 'directivo']),
            ],
            'estado' => [
                'sometimes',
                'string',
                Rule::in(['activo', 'inactivo', 'bloqueado']),
            ],
            'fecha_creacion' => [
                'sometimes',
                'date',
                'before_or_equal:today',
            ],
            // Campos para jugador
            'fecha_nacimiento' => [
                'sometimes',
                'date',
                'before_or_equal:today',
            ],
            'posicion' => [
                'sometimes',
                'string',
                'max:50',
                Rule::in(['portero', 'defensor', 'mediocampista', 'delantero']),
            ],
            'jugador_estado' => [
                'sometimes',
                'string',
                Rule::in(['optimo', 'lesionado', 'limitado']),
            ],
            'equipo_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:equipos,id',
            ],
            'acudiente_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:acudientes,id',
            ],
            // Campos para entrenador
            'licencia' => [
                'sometimes',
                'string',
                'max:100',
            ],
            'años_experiencia' => [
                'sometimes',
                'integer',
                'min:0',
                'max:50',
            ],
            'especialidad' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'certificaciones' => [
                'sometimes',
                'nullable',
                'string',
            ],
            // Campos para acudiente
            'relacion' => [
                'sometimes',
                'string',
                'max:50',
                Rule::in(['padre', 'madre', 'tutor', 'otro']),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'email.string' => 'El email debe ser una cadena de texto.',
            'email.email' => 'El email debe tener un formato válido.',
            'email.max' => 'El email no puede tener más de 255 caracteres.',
            'email.unique' => 'Este email ya está registrado en el sistema.',

            'telefono.string' => 'El teléfono debe ser una cadena de texto.',
            'telefono.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, guiones y paréntesis.',

            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede tener más de 255 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra minúscula, una mayúscula, un número y un carácter especial (@$!%*#?&).',

            'rol.string' => 'El rol debe ser una cadena de texto.',
            'rol.max' => 'El rol no puede tener más de 50 caracteres.',
            'rol.in' => 'El rol seleccionado no es válido. Los roles permitidos son: administrador, entrenador, jugador, acudiente, directivo.',

            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activo, inactivo, bloqueado.',

            'fecha_creacion.date' => 'La fecha de creación debe ser una fecha válida.',
            'fecha_creacion.before_or_equal' => 'La fecha de creación no puede ser posterior a hoy.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre',
            'email' => 'email',
            'telefono' => 'teléfono',
            'password' => 'contraseña',
            'rol' => 'rol',
            'estado' => 'estado',
            'fecha_creacion' => 'fecha de creación',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Limpiar espacios en blanco al inicio y final
        if ($this->has('nombre')) {
            $this->merge([
                'nombre' => trim($this->nombre),
            ]);
        }

        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->email)),
            ]);
        }

        if ($this->has('telefono')) {
            $this->merge([
                'telefono' => trim($this->telefono),
            ]);
        }

        if ($this->has('rol')) {
            $this->merge([
                'rol' => strtolower(trim($this->rol)),
            ]);
        }
    }
}

