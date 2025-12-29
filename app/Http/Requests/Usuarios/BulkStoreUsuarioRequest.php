<?php

namespace App\Http\Requests\Usuarios;

use App\Models\Usuario\Usuario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Solo el administrador puede registrar usuarios en lote.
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
            'usuarios' => [
                'required',
                'array',
                'min:1',
                'max:100', // Limitar a 100 usuarios por lote para evitar sobrecarga
            ],
            'usuarios.*.nombre' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'usuarios.*.email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'distinct', // Asegurar que no haya emails duplicados en el mismo lote
            ],
            'usuarios.*.telefono' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'usuarios.*.password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])/',
            ],
            'usuarios.*.rol' => [
                'required',
                'string',
                'max:50',
                Rule::in(['administrador', 'entrenador', 'jugador', 'acudiente']),
            ],
            'usuarios.*.fecha_creacion' => [
                'required',
                'date',
                'before_or_equal:today',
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
            'usuarios.required' => 'El campo usuarios es obligatorio.',
            'usuarios.array' => 'El campo usuarios debe ser un array.',
            'usuarios.min' => 'Debe incluir al menos un usuario.',
            'usuarios.max' => 'No se pueden procesar más de 100 usuarios a la vez.',

            'usuarios.*.nombre.required' => 'El campo nombre es obligatorio para todos los usuarios.',
            'usuarios.*.nombre.string' => 'El nombre debe ser una cadena de texto.',
            'usuarios.*.nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'usuarios.*.nombre.min' => 'El nombre debe tener al menos 2 caracteres.',

            'usuarios.*.email.required' => 'El campo email es obligatorio para todos los usuarios.',
            'usuarios.*.email.string' => 'El email debe ser una cadena de texto.',
            'usuarios.*.email.email' => 'El email debe tener un formato válido.',
            'usuarios.*.email.max' => 'El email no puede tener más de 255 caracteres.',
            'usuarios.*.email.distinct' => 'No se permiten emails duplicados en el mismo lote.',

            'usuarios.*.telefono.required' => 'El campo teléfono es obligatorio para todos los usuarios.',
            'usuarios.*.telefono.string' => 'El teléfono debe ser una cadena de texto.',
            'usuarios.*.telefono.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'usuarios.*.telefono.regex' => 'El teléfono solo puede contener números, espacios, guiones y paréntesis.',

            'usuarios.*.password.required' => 'El campo contraseña es obligatorio para todos los usuarios.',
            'usuarios.*.password.string' => 'La contraseña debe ser una cadena de texto.',
            'usuarios.*.password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'usuarios.*.password.max' => 'La contraseña no puede tener más de 255 caracteres.',
            'usuarios.*.password.regex' => 'La contraseña debe contener al menos una letra minúscula, una mayúscula, un número y un carácter especial (@$!%*#?&).',

            'usuarios.*.rol.required' => 'El campo rol es obligatorio para todos los usuarios.',
            'usuarios.*.rol.string' => 'El rol debe ser una cadena de texto.',
            'usuarios.*.rol.max' => 'El rol no puede tener más de 50 caracteres.',
            'usuarios.*.rol.in' => 'El rol seleccionado no es válido. Los roles permitidos son: administrador, entrenador, jugador, acudiente, directivo.',

            'usuarios.*.fecha_creacion.required' => 'El campo fecha de creación es obligatorio para todos los usuarios.',
            'usuarios.*.fecha_creacion.date' => 'La fecha de creación debe ser una fecha válida.',
            'usuarios.*.fecha_creacion.before_or_equal' => 'La fecha de creación no puede ser posterior a hoy.',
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
            'usuarios' => 'usuarios',
            'usuarios.*.nombre' => 'nombre',
            'usuarios.*.email' => 'email',
            'usuarios.*.telefono' => 'teléfono',
            'usuarios.*.password' => 'contraseña',
            'usuarios.*.rol' => 'rol',
            'usuarios.*.fecha_creacion' => 'fecha de creación',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('usuarios') || ! is_array($this->usuarios)) {
            return;
        }

        $usuariosPreparados = array_map(
            fn ($usuario) => $this->prepareUsuario($usuario),
            $this->usuarios
        );

        $this->merge(['usuarios' => $usuariosPreparados]);
    }

    /**
     * Prepare a single usuario data for validation.
     *
     * @param  mixed  $usuario
     * @return array<mixed>
     */
    private function prepareUsuario($usuario): array
    {
        if (! is_array($usuario)) {
            return $usuario;
        }

        $usuarioPreparado = $this->sanitizeUsuarioFields($usuario);

        return array_merge($usuario, $usuarioPreparado);
    }

    /**
     * Sanitize usuario fields.
     *
     * @param  array<string, mixed>  $usuario
     * @return array<string, mixed>
     */
    private function sanitizeUsuarioFields(array $usuario): array
    {
        $sanitized = [];

        if (isset($usuario['nombre'])) {
            $sanitized['nombre'] = trim($usuario['nombre']);
        }

        if (isset($usuario['email'])) {
            $sanitized['email'] = strtolower(trim($usuario['email']));
        }

        if (isset($usuario['telefono'])) {
            $sanitized['telefono'] = trim($usuario['telefono']);
        }

        if (isset($usuario['password'])) {
            $sanitized['password'] = $usuario['password'];
        }

        if (isset($usuario['rol'])) {
            $sanitized['rol'] = strtolower(trim($usuario['rol']));
        }

        if (isset($usuario['fecha_creacion'])) {
            $sanitized['fecha_creacion'] = $usuario['fecha_creacion'];
        }

        return $sanitized;
    }
}

