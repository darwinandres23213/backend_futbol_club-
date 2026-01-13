<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Partido\Partido;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class PartidoPolicy
{
    use HasJugadorAccess;

    /**
     * Determinar si el usuario puede ver cualquier partido.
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
     * Determinar si el usuario puede ver el partido.
     */
    public function view(Usuario $user, Partido $partido): bool
    {
        if ($this->isAdministrador($user) || $user->rol === 'directivo') {
            return true;
        }

        // Entrenadores pueden ver partidos de sus equipos
        if ($user->rol === 'entrenador') {
            $entrenador = $user->entrenador()->first();
            if ($entrenador) {
                $equipoIds = $entrenador->equipos()->pluck('id')->toArray();
                return $partido->detallePartidos()
                    ->whereIn('equipo_id', $equipoIds)
                    ->exists();
            }
        }

        // Acudientes y jugadores pueden ver partidos donde participan sus jugadores
        $jugadorIds = $this->getJugadorIds($user);

        if (empty($jugadorIds)) {
            return false;
        }

        return $partido->alineaciones()
            ->whereIn('jugador_id', $jugadorIds)
            ->exists();
    }

    /**
     * Determinar si el usuario puede crear partidos.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores y directivos pueden crear partidos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede actualizar el partido.
     */
    public function update(Usuario $user, Partido $partido): bool
    {
        // Solo administradores y directivos pueden actualizar partidos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede eliminar el partido.
     */
    public function delete(Usuario $user, Partido $partido): bool
    {
        // Solo administradores pueden eliminar partidos
        return $user->rol === 'administrador';
    }
}

