<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Partido\DetallePartido;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class DetallePartidoPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, DetallePartido $detallePartido): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        $partido = $detallePartido->partido;

        if (!$partido) {
            return false;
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

