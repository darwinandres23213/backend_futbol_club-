<?php

namespace App\Policies\PartidoPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Partido\EstadisticaPartido;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class EstadisticaPartidoPolicy
{
    use HasJugadorAccess;

    /**
     * Determinar si el usuario puede ver cualquier estadística.
     */
    public function viewAny(Usuario $user): bool
    {
        // Admin, directivo y entrenador pueden ver todas
        if (in_array($user->rol, ['administrador', 'directivo', 'entrenador'])) {
            return true;
        }

        // Jugador y acudiente pueden ver (pero solo las relacionadas con ellos)
        return in_array($user->rol, ['jugador', 'acudiente']);
    }

    /**
     * Determinar si el usuario puede ver la estadística.
     */
    public function view(Usuario $user, EstadisticaPartido $estadistica): bool
    {
        // Admin y directivo pueden ver todas
        if (in_array($user->rol, ['administrador', 'directivo'])) {
            return true;
        }

        // Entrenador puede ver las estadísticas de sus jugadores
        if ($user->rol === 'entrenador') {
            $entrenador = $user->entrenador;
            if (!$entrenador) {
                return false;
            }

            $jugador = $estadistica->jugador;
            if (!$jugador || !$jugador->equipo) {
                return false;
            }

            // Verificar si el entrenador tiene equipos asignados
            $equiposEntrenador = $entrenador->equipos ?? collect();
            return $equiposEntrenador->contains('id', $jugador->equipo_id);
        }

        // Jugador solo puede ver sus propias estadísticas
        if ($user->rol === 'jugador') {
            $jugador = $user->jugador;
            return $jugador && $jugador->id === $estadistica->jugador_id;
        }

        // Acudiente solo puede ver estadísticas de sus hijos
        if ($user->rol === 'acudiente') {
            return $this->hasJugadorAccess($user, $estadistica->jugador_id);
        }

        return false;
    }

    /**
     * Determinar si el usuario puede crear estadísticas.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores y entrenadores pueden crear estadísticas
        return in_array($user->rol, ['administrador', 'entrenador']);
    }

    /**
     * Determinar si el usuario puede actualizar la estadística.
     */
    public function update(Usuario $user, EstadisticaPartido $estadistica): bool
    {
        // Admin puede actualizar todas
        if ($user->rol === 'administrador') {
            return true;
        }

        // Entrenador puede actualizar estadísticas de sus jugadores
        if ($user->rol === 'entrenador') {
            $entrenador = $user->entrenador;
            if (!$entrenador) {
                return false;
            }

            $jugador = $estadistica->jugador;
            if (!$jugador || !$jugador->equipo) {
                return false;
            }

            $equiposEntrenador = $entrenador->equipos ?? collect();
            return $equiposEntrenador->contains('id', $jugador->equipo_id);
        }

        return false;
    }

    /**
     * Determinar si el usuario puede eliminar la estadística.
     */
    public function delete(Usuario $user, EstadisticaPartido $estadistica): bool
    {
        // Admin puede eliminar todas
        if ($user->rol === 'administrador') {
            return true;
        }

        // Entrenador puede eliminar estadísticas de sus jugadores
        if ($user->rol === 'entrenador') {
            $entrenador = $user->entrenador;
            if (!$entrenador) {
                return false;
            }

            $jugador = $estadistica->jugador;
            if (!$jugador || !$jugador->equipo) {
                return false;
            }

            $equiposEntrenador = $entrenador->equipos ?? collect();
            return $equiposEntrenador->contains('id', $jugador->equipo_id);
        }

        return false;
    }
}

