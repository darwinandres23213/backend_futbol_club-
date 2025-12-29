<?php

namespace App\Http\Requests\Usuarios;

use App\Models\Usuario\FotoUsuario;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFotoUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof \App\Models\Usuario\Usuario) {
            return false;
        }

        $fotoId = $this->route('fotoUsuario') ?? $this->route('id') ?? $this->route('foto');
        
        if (!$fotoId) {
            return false;
        }

        $fotoUsuario = FotoUsuario::findOrFail($fotoId);

        return $user->can('update', $fotoUsuario);
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'sometimes',
                'integer',
                'exists:usuarios,id',
            ],
            'url_foto' => [
                'sometimes',
                'string',
                'max:500',
            ],
            'es_principal' => [
                'sometimes',
                'boolean',
            ],
            'fecha_subida' => [
                'sometimes',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'url_foto.string' => 'La URL de foto debe ser una cadena de texto.',
            'url_foto.max' => 'La URL de foto no puede tener más de 500 caracteres.',

            'es_principal.boolean' => 'El campo es principal debe ser verdadero o falso.',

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

