<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Pago\PagoJugador;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class PagoJugadorPolicy
{
    use HasJugadorAccess;

    public function viewAny(Usuario $user): bool
    {
        // Permitir acceso si tiene el rol adecuado
        // La verificación de existencia del registro se hace en el controlador
        return match ($user->rol) {
            'administrador', 'directivo' => true,
            'entrenador', 'acudiente', 'jugador' => true,
            default => false,
        };
    }

    public function view(Usuario $user, PagoJugador $pagoJugador): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        return $this->hasJugadorAccess($user, $pagoJugador->jugador_id);
    }

    public function create(Usuario $user): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        // Permitir si tiene el rol acudiente
        // La verificación de existencia del registro se hace en el controlador/servicio
        return $user->rol === 'acudiente';
    }

    public function update(Usuario $user, PagoJugador $pagoJugador): bool
    {
        return $this->view($user, $pagoJugador);
    }
}

