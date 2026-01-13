<?php

namespace App\Policies\EntrenamientoPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Entrenamiento\Entrenamiento;

class EntrenamientoPolicy
{
    /**
     * Determinar si el usuario puede ver cualquier entrenamiento.
     */
    public function viewAny(Usuario $user): bool
    {
        // Todos los usuarios autenticados pueden ver la lista de entrenamientos
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador', 'jugador', 'acudiente']);
    }

    /**
     * Determinar si el usuario puede ver el entrenamiento.
     */
    public function view(Usuario $user, Entrenamiento $entrenamiento): bool
    {
        // Todos los usuarios autenticados pueden ver un entrenamiento específico
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador', 'jugador', 'acudiente']);
    }

    /**
     * Determinar si el usuario puede crear entrenamientos.
     */
    public function create(Usuario $user): bool
    {
        // Solo administradores, directivos y entrenadores pueden crear entrenamientos
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador']);
    }

    /**
     * Determinar si el usuario puede actualizar el entrenamiento.
     */
    public function update(Usuario $user, Entrenamiento $entrenamiento): bool
    {
        // Solo administradores, directivos y entrenadores pueden actualizar entrenamientos
        return in_array($user->rol, ['administrador', 'directivo', 'entrenador']);
    }

    /**
     * Determinar si el usuario puede eliminar el entrenamiento.
     */
    public function delete(Usuario $user, Entrenamiento $entrenamiento): bool
    {
        // Solo administradores y directivos pueden eliminar entrenamientos
        return in_array($user->rol, ['administrador', 'directivo']);
    }
}

