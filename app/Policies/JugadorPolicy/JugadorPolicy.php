<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Jugador\Jugador;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class JugadorPolicy
{
    use HasJugadorAccess;

    public function viewAny(Usuario $user): bool
    {
        // Permitir acceso si tiene el rol adecuado
        // La verificación de existencia del registro se hace en el controlador
        return match ($user->rol) {
            'administrador', 'directivo' => true,
            'entrenador', 'acudiente' => true,
            default => false,
        };
    }

    public function view(Usuario $user, Jugador $jugador): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        return $this->hasJugadorAccess($user, $jugador->id);
    }
}

