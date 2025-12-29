<?php

namespace App\Http\Requests\Usuarios;

use App\Models\Usuario\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Solo el administrador puede registrar usuarios.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof Usuario) {
            return false;
        }

        return $this->user()->can('create', Usuario::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:usuarios,email',
            ],
            'telefono' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])/',
            ],
            'rol' => [
                'required',
                'string',
                'max:50',
                Rule::in(['administrador', 'entrenador', 'jugador', 'acudiente', 'directivo']),
            ],
            'estado' => [
                'sometimes',
                'string',
                Rule::in(['activo', 'inactivo', 'bloqueado']),
            ],
            // fecha_creacion se establece automáticamente en el backend, no debe enviarse desde el frontend
            'fecha_creacion' => [
                'sometimes',
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            // Campos requeridos para jugador
            'nombre_completo' => [
                'required_if:rol,jugador',
                'string',
                'max:255',
                'min:2',
            ],
            'fecha_nacimiento' => [
                'required_if:rol,jugador',
                'date',
                'before_or_equal:today',
            ],
            'posicion' => [
                'required_if:rol,jugador',
                'string',
                'max:50',
                Rule::in(['portero', 'defensor', 'mediocampista', 'delantero']),
            ],
            'jugador_estado' => [
                'required_if:rol,jugador',
                'string',
                Rule::in(['optimo', 'lesionado', 'limitado']),
            ],
            'equipo_id' => [
                'required_if:rol,jugador',
                'integer',
                'exists:equipos,id',
            ],
            'acudiente_id' => [
                'required_if:rol,jugador',
                'integer',
                'exists:acudientes,id',
            ],
            // Campos requeridos para entrenador
            'licencia' => [
                'required_if:rol,entrenador',
                'string',
                'max:255',
                'unique:entrenadores,licencia',
            ],
            'años_experiencia' => [
                'required_if:rol,entrenador',
                'integer',
                'min:0',
                'max:50',
            ],
            // Campos opcionales para entrenador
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
            // Campos requeridos para acudiente
            'relacion' => [
                'required_if:rol,acudiente',
                'string',
                'max:50',
                Rule::in(['padre', 'madre', 'tutor', 'abuelo', 'abuela', 'tio', 'tia', 'otro']),
            ],
            // Campo opcional para foto de perfil
            'foto_url' => [
                'sometimes',
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }


    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'email.required' => 'El campo email es obligatorio.',
            'email.string' => 'El email debe ser una cadena de texto.',
            'email.email' => 'El email debe tener un formato válido.',
            'email.max' => 'El email no puede tener más de 255 caracteres.',
            'email.unique' => 'Este email ya está registrado en el sistema.',

            'telefono.required' => 'El campo teléfono es obligatorio.',
            'telefono.string' => 'El teléfono debe ser una cadena de texto.',
            'telefono.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, guiones y paréntesis.',

            'password.required' => 'El campo contraseña es obligatorio.',
            'password.string' => 'La contraseña debe ser una cadena de texto.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña no puede tener más de 255 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra minúscula, una mayúscula, un número y un carácter especial (@$!%*#?&).',

            'rol.required' => 'El campo rol es obligatorio.',
            'rol.string' => 'El rol debe ser una cadena de texto.',
            'rol.max' => 'El rol no puede tener más de 50 caracteres.',
            'rol.in' => 'El rol seleccionado no es válido. Los roles permitidos son: administrador, entrenador, jugador, acudiente, directivo.',

            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: activo, inactivo, bloqueado.',

            'fecha_creacion.date' => 'La fecha de creación debe ser una fecha válida.',
            'fecha_creacion.before_or_equal' => 'La fecha de creación no puede ser posterior a hoy.',

            // Mensajes para campos de jugador
            'nombre_completo.required_if' => 'El campo nombre completo es obligatorio para jugadores.',
            'nombre_completo.string' => 'El nombre completo debe ser una cadena de texto.',
            'nombre_completo.max' => 'El nombre completo no puede tener más de 255 caracteres.',
            'nombre_completo.min' => 'El nombre completo debe tener al menos 2 caracteres.',

            'fecha_nacimiento.required_if' => 'El campo fecha de nacimiento es obligatorio para jugadores.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento debe ser una fecha válida.',
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser mayor a la fecha actual.',

            'posicion.required_if' => 'El campo posición es obligatorio para jugadores.',
            'posicion.string' => 'La posición debe ser una cadena de texto.',
            'posicion.max' => 'La posición no puede tener más de 50 caracteres.',
            'posicion.in' => 'La posición seleccionada no es válida. Las posiciones permitidas son: portero, defensor, mediocampista, delantero.',

            'jugador_estado.required_if' => 'El campo estado es obligatorio para jugadores.',
            'jugador_estado.string' => 'El estado debe ser una cadena de texto.',
            'jugador_estado.in' => 'El estado seleccionado no es válido. Los estados permitidos son: optimo, lesionado, limitado.',

            'equipo_id.required_if' => 'El campo equipo es obligatorio para jugadores.',
            'equipo_id.integer' => 'El equipo debe ser un número entero.',
            'equipo_id.exists' => 'El equipo seleccionado no existe.',

            'acudiente_id.required_if' => 'El campo acudiente es obligatorio para jugadores.',
            'acudiente_id.integer' => 'El acudiente debe ser un número entero.',
            'acudiente_id.exists' => 'El acudiente seleccionado no existe.',

            // Mensajes para campos de entrenador
            'licencia.required_if' => 'El campo licencia es obligatorio para entrenadores.',
            'licencia.string' => 'La licencia debe ser una cadena de texto.',
            'licencia.max' => 'La licencia no puede tener más de 255 caracteres.',
            'licencia.unique' => 'Esta licencia ya está registrada.',

            'años_experiencia.required_if' => 'El campo años de experiencia es obligatorio para entrenadores.',
            'años_experiencia.integer' => 'Los años de experiencia deben ser un número entero.',
            'años_experiencia.min' => 'Los años de experiencia no pueden ser negativos.',
            'años_experiencia.max' => 'Los años de experiencia no pueden ser mayores a 50.',

            'especialidad.string' => 'La especialidad debe ser una cadena de texto.',
            'especialidad.max' => 'La especialidad no puede tener más de 255 caracteres.',

            'certificaciones.string' => 'Las certificaciones deben ser una cadena de texto.',

            // Mensajes para campos de acudiente
            'relacion.required_if' => 'El campo relación es obligatorio para acudientes.',
            'relacion.string' => 'La relación debe ser una cadena de texto.',
            'relacion.max' => 'La relación no puede tener más de 50 caracteres.',
            'relacion.in' => 'La relación seleccionada no es válida. Las relaciones permitidas son: padre, madre, tutor, abuelo, abuela, tio, tia, otro.',
        ];
    }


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

    protected function prepareForValidation(): void
    {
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

