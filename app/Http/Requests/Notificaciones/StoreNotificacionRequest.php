<?php

namespace App\Http\Requests\Notificaciones;

use App\Models\Notificacion\Notificacion;
use Illuminate\Foundation\Http\FormRequest;

class StoreNotificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof \App\Models\Usuario\Usuario) {
            return false;
        }

        return $user->can('create', Notificacion::class);
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'titulo' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'mensaje' => [
                'required',
                'string',
            ],
            'fecha_envio' => [
                'required',
                'date',
            ],
            'leida' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario_id.required' => 'El campo usuario es obligatorio.',
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'titulo.required' => 'El campo título es obligatorio.',
            'titulo.string' => 'El título debe ser una cadena de texto.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'titulo.min' => 'El título debe tener al menos 2 caracteres.',

            'mensaje.required' => 'El campo mensaje es obligatorio.',
            'mensaje.string' => 'El mensaje debe ser una cadena de texto.',

            'fecha_envio.required' => 'El campo fecha de envío es obligatorio.',
            'fecha_envio.date' => 'La fecha de envío debe ser una fecha válida.',

            'leida.boolean' => 'El campo leída debe ser verdadero o falso.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('titulo')) {
            $this->merge([
                'titulo' => trim($this->titulo),
            ]);
        }

        if ($this->has('mensaje')) {
            $this->merge([
                'mensaje' => trim($this->mensaje),
            ]);
        }
    }
}

