<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Torneo\Torneo;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class TorneoPolicy
{
    use HasJugadorAccess;

    public function view(Usuario $user, Torneo $torneo): bool
    {
        if ($this->isAdministrador($user)) {
            return true;
        }

        $jugadorIds = $this->getJugadorIds($user);

        // Obtener los equipos de los jugadores del usuario (o acudiente) y verificar inscripciones
        $equipoIds = \App\Models\Jugador\Jugador::whereIn('id', $jugadorIds)
            ->whereNotNull('equipo_id')
            ->pluck('equipo_id')
            ->unique()
            ->toArray();

        return !empty($equipoIds) && $torneo->inscripciones()
            ->whereIn('equipo_id', $equipoIds)
            ->exists();
    }
}

