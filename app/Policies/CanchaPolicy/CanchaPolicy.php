<?php

namespace App\Policies\CanchaPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Cancha\Cancha;

class CanchaPolicy
{
    /**
     * Determinar si el usuario puede ver cualquier cancha.
     */
    public function viewAny(Usuario $user): bool
    {
        // Todos los usuarios autenticados pueden ver la lista de canchas
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador', 'jugador', 'acudiente']);
    }

    /**
     * Determinar si el usuario puede ver la cancha.
     */
    public function view(Usuario $user, Cancha $cancha): bool
    {
        // Todos los usuarios autenticados pueden ver una cancha específica
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador', 'jugador', 'acudiente']);
    }

    /**
     * Determinar si el usuario puede crear canchas.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores y directivos pueden crear canchas
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede actualizar la cancha.
     */
    public function update(Usuario $user, Cancha $cancha): bool
    {
        // Solo administradores y directivos pueden actualizar canchas
        return in_array($user->rol, ['administrador', 'directivo']);
    }

    /**
     * Determinar si el usuario puede eliminar la cancha.
     */
    public function delete(Usuario $user, Cancha $cancha): bool
    {
        // Solo administradores pueden eliminar canchas
        return $user->rol === 'administrador';
    }
}

