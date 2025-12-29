<?php

namespace App\Services\Usuarios\Contracts;

use App\Models\Usuario\Entrenador;
use Illuminate\Database\Eloquent\Collection;

interface EntrenadorServiceInterface
{
    /**
     * Obtener todos los entrenadores
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener entrenador por ID
     */
    public function getById(int $id, array $with = []): Entrenador;

    /**
     * Obtener entrenador por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): ?Entrenador;

    /**
     * Obtener entrenador por licencia
     */
    public function getByLicencia(string $licencia, array $with = []): ?Entrenador;

    /**
     * Crear un nuevo entrenador
     */
    public function create(array $data): Entrenador;

    /**
     * Actualizar un entrenador
     */
    public function update(int $id, array $data): Entrenador;

    /**
     * Eliminar un entrenador
     */
    public function delete(int $id): bool;
}

