<?php

namespace App\Http\Requests\Notificaciones;

use App\Models\Notificacion\Notificacion;
use Illuminate\Foundation\Http\FormRequest;

class BulkStoreNotificacionRequest extends FormRequest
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
            'notificaciones' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'notificaciones.*.usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
            'notificaciones.*.titulo' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'notificaciones.*.mensaje' => [
                'required',
                'string',
            ],
            'notificaciones.*.fecha_envio' => [
                'required',
                'date',
            ],
            'notificaciones.*.leida' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'notificaciones.required' => 'El campo notificaciones es obligatorio.',
            'notificaciones.array' => 'El campo notificaciones debe ser un array.',
            'notificaciones.min' => 'Debe incluir al menos una notificación.',
            'notificaciones.max' => 'No se pueden procesar más de 100 notificaciones a la vez.',

            'notificaciones.*.usuario_id.required' => 'El campo usuario es obligatorio para todas las notificaciones.',
            'notificaciones.*.usuario_id.integer' => 'El usuario debe ser un número entero.',
            'notificaciones.*.usuario_id.exists' => 'El usuario seleccionado no existe.',

            'notificaciones.*.titulo.required' => 'El campo título es obligatorio para todas las notificaciones.',
            'notificaciones.*.titulo.string' => 'El título debe ser una cadena de texto.',
            'notificaciones.*.titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'notificaciones.*.titulo.min' => 'El título debe tener al menos 2 caracteres.',

            'notificaciones.*.mensaje.required' => 'El campo mensaje es obligatorio para todas las notificaciones.',
            'notificaciones.*.mensaje.string' => 'El mensaje debe ser una cadena de texto.',

            'notificaciones.*.fecha_envio.required' => 'El campo fecha de envío es obligatorio para todas las notificaciones.',
            'notificaciones.*.fecha_envio.date' => 'La fecha de envío debe ser una fecha válida.',

            'notificaciones.*.leida.boolean' => 'El campo leída debe ser verdadero o falso.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('notificaciones') || ! is_array($this->notificaciones)) {
            return;
        }

        $notificacionesPreparadas = array_map(
            fn ($notificacion) => $this->prepareNotificacion($notificacion),
            $this->notificaciones
        );

        $this->merge(['notificaciones' => $notificacionesPreparadas]);
    }

    private function prepareNotificacion($notificacion): array
    {
        if (! is_array($notificacion)) {
            return $notificacion;
        }

        $preparado = $notificacion;

        if (isset($notificacion['titulo'])) {
            $preparado['titulo'] = trim($notificacion['titulo']);
        }

        if (isset($notificacion['mensaje'])) {
            $preparado['mensaje'] = trim($notificacion['mensaje']);
        }

        return $preparado;
    }
}

