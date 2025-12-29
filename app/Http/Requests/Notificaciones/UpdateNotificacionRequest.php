<?php

namespace App\Http\Requests\Notificaciones;

use App\Models\Notificacion\Notificacion;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (!$user instanceof \App\Models\Usuario\Usuario) {
            return false;
        }

        $notificacionId = $this->route('notificacion') ?? $this->route('id');
        
        if (!$notificacionId) {
            return false;
        }

        $notificacion = Notificacion::findOrFail($notificacionId);

        return $user->can('update', $notificacion);
    }

    public function rules(): array
    {
        return [
            'usuario_id' => [
                'sometimes',
                'integer',
                'exists:usuarios,id',
            ],
            'titulo' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'mensaje' => [
                'sometimes',
                'string',
            ],
            'fecha_envio' => [
                'sometimes',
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
            'usuario_id.integer' => 'El usuario debe ser un número entero.',
            'usuario_id.exists' => 'El usuario seleccionado no existe.',

            'titulo.string' => 'El título debe ser una cadena de texto.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'titulo.min' => 'El título debe tener al menos 2 caracteres.',

            'mensaje.string' => 'El mensaje debe ser una cadena de texto.',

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

