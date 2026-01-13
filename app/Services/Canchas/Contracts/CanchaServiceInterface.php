<?php

namespace App\Services\Canchas\Contracts;

use App\Models\Cancha\Cancha;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CanchaServiceInterface
{
    /**
     * Obtener todas las canchas
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener canchas paginadas
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener cancha por ID
     */
    public function getById(int $id, array $with = []): Cancha;

    /**
     * Obtener canchas por tipo
     */
    public function getByTipo(string $tipo, array $with = []): Collection;

    /**
     * Crear una nueva cancha
     */
    public function create(array $data): Cancha;

    /**
     * Actualizar una cancha
     */
    public function update(int $id, array $data): Cancha;

    /**
     * Eliminar una cancha
     */
    public function delete(int $id): bool;
}

