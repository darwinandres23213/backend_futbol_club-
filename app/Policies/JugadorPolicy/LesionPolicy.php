<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Jugador\Lesion;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class LesionPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Lesion $lesion): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        return $this->hasJugadorAccess($user, $lesion->jugador_id);
    }
}

