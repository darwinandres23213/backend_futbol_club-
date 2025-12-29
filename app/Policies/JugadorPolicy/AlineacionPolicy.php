<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Partido\Alineacion;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class AlineacionPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Alineacion $alineacion): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        return $this->hasJugadorAccess($user, $alineacion->jugador_id);
    }
}

