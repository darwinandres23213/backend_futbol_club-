<?php

namespace App\Repositories\TokenRecuperacion\Contracts;

use App\Models\TokenRecuperacion\TokenRecuperacion;
use Illuminate\Database\Eloquent\Collection;

interface TokenRecuperacionRepositoryInterface
{
    /**
     * Obtener todos los tokens
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar token por ID
     */
    public function find(int $id, array $with = []): ?TokenRecuperacion;

    /**
     * Buscar token por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): TokenRecuperacion;

    /**
     * Buscar token por string token
     */
    public function findByToken(string $token, array $with = []): ?TokenRecuperacion;

    /**
     * Buscar tokens por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Buscar token válido (no usado y no expirado) por token string
     */
    public function findTokenValido(string $token, array $with = []): ?TokenRecuperacion;

    /**
     * Buscar tokens expirados
     */
    public function findExpirados(array $with = []): Collection;

    /**
     * Marcar token como usado
     */
    public function marcarComoUsado(int $id): bool;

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
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un token
     */
    public function delete(int $id): bool;
}

