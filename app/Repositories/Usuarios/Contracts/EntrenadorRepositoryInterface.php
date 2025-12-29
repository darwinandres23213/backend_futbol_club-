<?php

namespace App\Repositories\Usuarios\Contracts;

use App\Models\Usuario\Entrenador;
use Illuminate\Database\Eloquent\Collection;

interface EntrenadorRepositoryInterface
{
    /**
     * Obtener todos los entrenadores
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar entrenador por ID
     */
    public function find(int $id, array $with = []): ?Entrenador;

    /**
     * Buscar entrenador por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Entrenador;

    /**
     * Buscar entrenador por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): ?Entrenador;

    /**
     * Buscar entrenador por licencia
     */
    public function findByLicencia(string $licencia, array $with = []): ?Entrenador;

    /**
     * Crear un nuevo entrenador
     */
    public function create(array $data): Entrenador;

    /**
     * Actualizar un entrenador
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un entrenador
     */
    public function delete(int $id): bool;
}

