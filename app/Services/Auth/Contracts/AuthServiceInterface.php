<?php

namespace App\Services\Auth\Contracts;

use App\Models\Usuario\Usuario;

interface AuthServiceInterface
{
    /**
     * Autenticar usuario y generar token
     */
    public function login(string $email, string $password): Usuario;

    /**
     * Registrar nuevo usuario
     */
    public function register(array $data): Usuario;

    /**
     * Cerrar sesión (invalidar token)
     */
    public function logout(): bool;

    /**
     * Refrescar token
     */
    public function refresh(): string;

    /**
     * Obtener usuario autenticado
     */
    public function me(): ?Usuario;
}

