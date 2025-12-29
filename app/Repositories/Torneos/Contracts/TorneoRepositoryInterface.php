<?php

namespace App\Repositories\Torneos\Contracts;

use App\Models\Torneo\Torneo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TorneoRepositoryInterface
{
    /**
     * Obtener todos los torneos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener torneos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar torneo por ID
     */
    public function find(int $id, array $with = []): ?Torneo;

    /**
     * Buscar torneo por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Torneo;

    /**
     * Buscar torneos por temporada
     */
    public function findByTemporada(string $temporada, array $with = []): Collection;

    /**
     * Crear un nuevo torneo
     */
    public function create(array $data): Torneo;

    /**
     * Actualizar un torneo
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un torneo
     */
    public function delete(int $id): bool;
}

