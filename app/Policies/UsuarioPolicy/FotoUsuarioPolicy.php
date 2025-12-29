<?php

namespace App\Policies\UsuarioPolicy;

use App\Models\Usuario\Usuario;
use App\Models\Usuario\FotoUsuario;

class FotoUsuarioPolicy
{
    public function create(Usuario $user): bool
    {
        // Los administradores pueden crear fotos para cualquier usuario
        if ($user->rol === 'administrador' || $user->rol === 'directivo') {
            return true;
        }
        
        // Los usuarios pueden crear fotos solo para sí mismos
        $usuarioId = request()->input('usuario_id');
        return $usuarioId && (int) $usuarioId === $user->id;
    }

    public function update(Usuario $user, FotoUsuario $fotoUsuario): bool
    {
        return $user->id === $fotoUsuario->usuario_id;
    }

    public function delete(Usuario $user, FotoUsuario $fotoUsuario): bool
    {
        return $user->id === $fotoUsuario->usuario_id;
    }

    public function viewAny(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }

    public function view(Usuario $user, FotoUsuario $fotoUsuario): bool
    {
        if ($user->rol === 'administrador') {
            return true;
        }

        return $user->id === $fotoUsuario->usuario_id;
    }
}

