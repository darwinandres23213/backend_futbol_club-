<?php

namespace App\Policies\UsuarioPolicy;

use App\Models\Usuario\Usuario;

class UsuarioPolicy
{

    public function create(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }


    public function update(Usuario $user, Usuario $model): bool
    {
        return $this->canModify($user, $model);
    }

    public function delete(Usuario $user, Usuario $model): bool
    {
        return $this->canModify($user, $model);
    }


    public function viewAny(Usuario $user): bool
    {
        return $user->rol === 'administrador';
    }


    public function view(Usuario $user, Usuario $model): bool
    {
        if ($user->rol === 'administrador' || $user->id === $model->id) {
            return true;
        }

        return match ($user->rol) {
            'entrenador' => $this->entrenadorPuedeVerUsuario($user, $model),
            'jugador' => $this->jugadorPuedeVerUsuario($user, $model),
            'acudiente' => $this->acudientePuedeVerUsuario($user, $model),
            default => false,
        };
    }


    private function canModify(Usuario $user, Usuario $model): bool
    {
        if ($user->rol === 'administrador') {
            return true;
        }

        return $user->id === $model->id;
    }

    private function entrenadorPuedeVerUsuario(Usuario $user, Usuario $model): bool
    {
        if ($model->rol !== 'jugador') {
            return false;
        }

        $entrenador = $user->entrenador;
        $jugador = $model->jugador;

        if (!$entrenador || !$jugador || !$jugador->equipo) {
            return false;
        }

        return $entrenador->equipos->contains('id', $jugador->equipo_id);
    }

    private function jugadorPuedeVerUsuario(Usuario $user, Usuario $model): bool
    {
        if ($model->rol !== 'entrenador') {
            return false;
        }

        $jugador = $user->jugador;
        $entrenador = $model->entrenador;

        if (!$jugador || !$jugador->equipo || !$entrenador) {
            return false;
        }

        return $jugador->equipo->entrenador_id === $entrenador->id;
    }

    private function acudientePuedeVerUsuario(Usuario $user, Usuario $model): bool
    {
        if ($model->rol !== 'jugador') {
            return false;
        }

        $acudiente = $user->acudiente;
        $jugador = $model->jugador;

        if (!$acudiente || !$jugador) {
            return false;
        }

        return $acudiente->jugadores->contains('id', $jugador->id);
    }
}

