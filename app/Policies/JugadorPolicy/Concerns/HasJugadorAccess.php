<?php

namespace App\Policies\JugadorPolicy\Concerns;

use App\Models\Usuario\Usuario;

trait HasJugadorAccess
{
    /**
     * Verifica si el usuario es administrador
     */
    protected function isAdministrador(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }

    /**
     * Verifica si el usuario tiene acceso a un jugador específico
     * (ya sea porque es el jugador mismo o porque es acudiente del jugador)
     */
    protected function hasJugadorAccess(Usuario $user, int $jugadorId): bool
    {
        // Si es jugador y el jugador es el mismo
        if ($user->rol === 'jugador' && $user->jugador && $user->jugador->id === $jugadorId) {
            return true;
        }

        // Si es acudiente y tiene a cargo este jugador
        if ($user->rol === 'acudiente' && $user->acudiente) {
            return $user->acudiente->jugadores()
                ->where('id', $jugadorId)
                ->exists();
        }

        return false;
    }

    /**
     * Verifica si alguno de los jugadores del acudiente cumple una condición
     */
    protected function hasJugadorMatching(Usuario $user, callable $callback): bool
    {
        if ($user->rol === 'jugador' && $user->jugador) {
            return $callback($user->jugador);
        }

        if ($user->rol === 'acudiente' && $user->acudiente) {
            return $user->acudiente->jugadores()
                ->get()
                ->contains($callback);
        }

        return false;
    }

    /**
     * Obtiene los IDs de los jugadores a los que el usuario tiene acceso
     */
    protected function getJugadorIds(Usuario $user): array
    {
        if ($user->rol === 'jugador' && $user->jugador) {
            return [$user->jugador->id];
        }

        if ($user->rol === 'acudiente' && $user->acudiente) {
            return $user->acudiente->jugadores()->pluck('id')->toArray();
        }

        return [];
    }
}

