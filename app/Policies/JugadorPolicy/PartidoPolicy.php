<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Partido\Partido;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class PartidoPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Partido $partido): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        $jugadorIds = $this->getJugadorIds($user);

        if (empty($jugadorIds)) {
            return false;
        }

        return $partido->alineaciones()
            ->whereIn('jugador_id', $jugadorIds)
            ->exists();
    }
}

