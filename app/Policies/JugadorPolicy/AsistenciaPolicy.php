<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Jugador\Asistencia;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class AsistenciaPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Asistencia $asistencia): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        return $this->hasJugadorAccess($user, $asistencia->jugador_id);
    }
}

