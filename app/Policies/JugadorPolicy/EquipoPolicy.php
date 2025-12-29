<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Equipo\Equipo;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class EquipoPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Equipo $equipo): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        $jugadorIds = $this->getJugadorIds($user);

        if (empty($jugadorIds)) {
            return false;
        }

        // Verificar si alguno de los jugadores del usuario (o acudiente) pertenece al equipo
        return $equipo->jugadores()
            ->whereIn('jugadores.id', $jugadorIds)
            ->exists();
    }
}

