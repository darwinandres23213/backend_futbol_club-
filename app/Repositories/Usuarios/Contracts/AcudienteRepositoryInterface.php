<?php

namespace App\Repositories\Usuarios\Contracts;

use App\Models\Usuario\Acudiente;
use Illuminate\Database\Eloquent\Collection;

interface AcudienteRepositoryInterface
{
    /**
     * Obtener todos los acudientes
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar acudiente por ID
     */
    public function find(int $id, array $with = []): ?Acudiente;

    /**
     * Buscar acudiente por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Acudiente;

    /**
     * Buscar acudiente por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): ?Acudiente;

    /**
     * Crear un nuevo acudiente
     */
    public function create(array $data): Acudiente;

    /**
     * Actualizar un acudiente
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un acudiente
     */
    public function delete(int $id): bool;
}

