<?php

namespace App\Policies\NotificacionPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Notificacion\Notificacion;

class NotificacionPolicy
{
    public function create(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }

    public function update(Usuario $user, Notificacion $notificacion): bool
    {
        return $user->rol === 'administrador';
    }

    public function delete(Usuario $user, Notificacion $notificacion): bool
    {
        return $user->rol === 'administrador';
    }

    public function viewAny(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }

    public function view(Usuario $user, Notificacion $notificacion): bool
    {
        if ($user->rol === 'administrador') {
            return true;
        }

        return $user->id === $notificacion->usuario_id;
    }
}

