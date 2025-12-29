<?php

namespace App\Http\Requests\Usuarios;

use App\Models\Usuario\FotoUsuario;
use Illuminate\Foundation\Http\FormRequest;

class StoreFotoUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof \App\Models\Usuario\Usuario) {
            return false;
        }

        return $user->can('create', FotoUsuario::class);
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'url_foto' => [
                'required',
                'string',
                'max:500',
            ],
            // fecha_subida se establece automáticamente en el backend, no debe enviarse desde el frontend
            'fecha_subida' => [
                'sometimes',
                'nullable',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'El campo usuario es obligatorio.',
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'url_foto.required' => 'El campo URL de foto es obligatorio.',
            'url_foto.string' => 'La URL de foto debe ser una cadena de texto.',
            'url_foto.max' => 'La URL de foto no puede tener más de 500 caracteres.',

            'fecha_subida.date' => 'La fecha de subida debe ser una fecha válida.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('url_foto')) {
            $this->merge([
                'url_foto' => trim($this->url_foto),
            ]);
        }
    }
}

