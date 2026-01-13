<?php

namespace App\Repositories\Canchas\Contracts;

use App\Models\Cancha\Cancha;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CanchaRepositoryInterface
{
    /**
     * Obtener todas las canchas
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener canchas paginadas
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar cancha por ID
     */
    public function find(int $id, array $with = []): ?Cancha;

    /**
     * Buscar cancha por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Cancha;

    /**
     * Buscar canchas por tipo
     */
    public function findByTipo(string $tipo, array $with = []): Collection;

    /**
     * Crear una nueva cancha
     */
    public function create(array $data): Cancha;

    /**
     * Actualizar una cancha
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una cancha
     */
    public function delete(int $id): bool;
}

