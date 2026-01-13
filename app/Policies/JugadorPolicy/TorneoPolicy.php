<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Torneo\Torneo;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class TorneoPolicy
{
    use HasJugadorAccess;

    /**
     * Determinar si el usuario puede ver cualquier torneo.
     */
    public function viewAny(Usuario $user): bool
    {
        // Permitir acceso si tiene el rol adecuado
        return match ($user->rol) {
            'administrador', 'directivo' => true,
            'entrenador', 'acudiente', 'jugador' => true,
            default => false,
        };
    }

    /**
     * Determinar si el usuario puede ver el torneo.
     */
    public function view(Usuario $user, Torneo $torneo): bool
    {
        if ($this->isAdministrador($user) || $user->rol === 'directivo') {
            return true;
        }

        // Entrenadores pueden ver torneos donde participan sus equipos
        if ($user->rol === 'entrenador') {
            $entrenador = $user->entrenador()->first();
            if ($entrenador) {
                $equipoIds = $entrenador->equipos()->pluck('id')->toArray();
                return $torneo->inscripciones()
                    ->whereIn('equipo_id', $equipoIds)
                    ->exists();
            }
        }

        $jugadorIds = $this->getJugadorIds($user);

        if (empty($jugadorIds)) {
            return false;
        }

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

    /**
     * Determinar si el usuario puede crear torneos.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores y directivos pueden crear torneos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede actualizar el torneo.
     */
    public function update(Usuario $user, Torneo $torneo): bool
    {
        // Solo administradores y directivos pueden actualizar torneos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede eliminar el torneo.
     */
    public function delete(Usuario $user, Torneo $torneo): bool
    {
        // Solo administradores pueden eliminar torneos
        return $user->rol === 'administrador';
    }
}

