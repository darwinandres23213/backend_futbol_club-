<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreTokenRecuperacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tokens_recuperacion' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'tokens_recuperacion.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'tokens_recuperacion.*.token' => [
                'required',
                'string',
                'max:255',
                'distinct',
            ],
            'tokens_recuperacion.*.fecha_creacion' => [
                'required',
                'date',
            ],
            'tokens_recuperacion.*.expira_en' => [
                'required',
                'date',
            ],
            'tokens_recuperacion.*.usado' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tokens_recuperacion.required' => 'El campo tokens de recuperación es obligatorio.',
            'tokens_recuperacion.array' => 'El campo tokens de recuperación debe ser un array.',
            'tokens_recuperacion.min' => 'Debe incluir al menos un token de recuperación.',
            'tokens_recuperacion.max' => 'No se pueden procesar más de 100 tokens de recuperación a la vez.',

            'tokens_recuperacion.*.usuario_id.required' => 'El campo usuario es obligatorio para todos los tokens.',
            'tokens_recuperacion.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'tokens_recuperacion.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'tokens_recuperacion.*.token.required' => 'El campo token es obligatorio para todos los tokens.',
            'tokens_recuperacion.*.token.string' => 'El token debe ser una cadena de texto.',
            'tokens_recuperacion.*.token.max' => 'El token no puede tener más de 255 caracteres.',
            'tokens_recuperacion.*.token.distinct' => 'No se permiten tokens duplicados en el mismo lote.',

            'tokens_recuperacion.*.fecha_creacion.required' => 'El campo fecha de creación es obligatorio para todos los tokens.',
            'tokens_recuperacion.*.fecha_creacion.date' => 'La fecha de creación debe ser una fecha válida.',

            'tokens_recuperacion.*.expira_en.required' => 'El campo fecha de expiración es obligatorio para todos los tokens.',
            'tokens_recuperacion.*.expira_en.date' => 'La fecha de expiración debe ser una fecha válida.',

            'tokens_recuperacion.*.usado.boolean' => 'El campo usado debe ser verdadero o falso.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('tokens_recuperacion') || ! is_array($this->tokens_recuperacion)) {
            return;
        }

        $tokensPreparados = array_map(
            fn ($token) => $this->prepareToken($token),
            $this->tokens_recuperacion
        );

        $this->merge(['tokens_recuperacion' => $tokensPreparados]);
    }

    private function prepareToken($token): array
    {
        if (! is_array($token)) {
            return $token;
        }

        $preparado = $token;

        if (isset($token['token'])) {
            $preparado['token'] = trim($token['token']);
        }

        return $preparado;
    }
}






