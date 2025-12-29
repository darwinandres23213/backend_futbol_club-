<?php

namespace App\Services\TokenRecuperacion\Contracts;

use App\Models\TokenRecuperacion\TokenRecuperacion;
use Illuminate\Database\Eloquent\Collection;

interface TokenRecuperacionServiceInterface
{
    /**
     * Obtener todos los tokens
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener token por ID
     */
    public function getById(int $id, array $with = []): TokenRecuperacion;

    /**
     * Obtener token por string token
     */
    public function getByToken(string $token, array $with = []): ?TokenRecuperacion;

    /**
     * Obtener tokens por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Obtener token válido (no usado y no expirado)
     */
    public function getTokenValido(string $token, array $with = []): ?TokenRecuperacion;

    /**
     * Obtener tokens expirados
     */
    public function getExpirados(array $with = []): Collection;

    /**
     * Marcar token como usado
     */
    public function marcarComoUsado(int $id): TokenRecuperacion;

    /**
     * Eliminar tokens expirados
     */
    public function eliminarExpirados(): int;

    /**
     * Crear un nuevo token
     */
    public function create(array $data): TokenRecuperacion;

    /**
     * Actualizar un token
     */
    public function update(int $id, array $data): TokenRecuperacion;

    /**
     * Eliminar un token
     */
    public function delete(int $id): bool;
}

