<?php

namespace App\Policies\JugadorPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Equipo\Equipo;
use App\Policies\JugadorPolicy\Concerns\HasJugadorAccess;

class EquipoPolicy
{
    use HasJugadorAccess;

    public function viewAny(Usuario $user): bool
    {
        // Permitir acceso si tiene el rol adecuado
        // La verificación de existencia del registro se hace en el controlador
        return match ($user->rol) {
            'administrador', 'directivo' => true,
            'entrenador', 'acudiente' => true,
            default => false,
        };
    }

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

    /**
     * Determinar si el usuario puede crear equipos.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores y directivos pueden crear equipos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede actualizar el equipo.
     */
    public function update(Usuario $user, Equipo $equipo): bool
    {
        // Solo administradores y directivos pueden actualizar equipos
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede eliminar el equipo.
     */
    public function delete(Usuario $user, Equipo $equipo): bool
    {
        // Solo administradores pueden eliminar equipos
        return $user->rol === 'administrador';
    }
}

