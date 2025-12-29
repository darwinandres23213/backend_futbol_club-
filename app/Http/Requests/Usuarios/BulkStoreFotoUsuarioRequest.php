<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreFotoUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fotos_usuario' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'fotos_usuario.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'fotos_usuario.*.url_foto' => [
                'required',
                'string',
                'max:500',
            ],
            'fotos_usuario.*.es_principal' => [
                'sometimes',
                'boolean',
            ],
            'fotos_usuario.*.fecha_subida' => [
                'required',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'fotos_usuario.required' => 'El campo fotos de usuario es obligatorio.',
            'fotos_usuario.array' => 'El campo fotos de usuario debe ser un array.',
            'fotos_usuario.min' => 'Debe incluir al menos una foto de usuario.',
            'fotos_usuario.max' => 'No se pueden procesar más de 100 fotos de usuario a la vez.',

            'fotos_usuario.*.usuario_id.required' => 'El campo usuario es obligatorio para todas las fotos.',
            'fotos_usuario.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'fotos_usuario.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'fotos_usuario.*.url_foto.required' => 'El campo URL de foto es obligatorio para todas las fotos.',
            'fotos_usuario.*.url_foto.string' => 'La URL de foto debe ser una cadena de texto.',
            'fotos_usuario.*.url_foto.max' => 'La URL de foto no puede tener más de 500 caracteres.',

            'fotos_usuario.*.es_principal.boolean' => 'El campo es principal debe ser verdadero o falso.',

            'fotos_usuario.*.fecha_subida.required' => 'El campo fecha de subida es obligatorio para todas las fotos.',
            'fotos_usuario.*.fecha_subida.date' => 'La fecha de subida debe ser una fecha válida.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('fotos_usuario') || ! is_array($this->fotos_usuario)) {
            return;
        }

        $fotosPreparadas = array_map(
            fn ($foto) => $this->prepareFoto($foto),
            $this->fotos_usuario
        );

        $this->merge(['fotos_usuario' => $fotosPreparadas]);
    }

    private function prepareFoto($foto): array
    {
        if (! is_array($foto)) {
            return $foto;
        }

        $preparado = $foto;

        if (isset($foto['url_foto'])) {
            $preparado['url_foto'] = trim($foto['url_foto']);
        }

        return $preparado;
    }
}






