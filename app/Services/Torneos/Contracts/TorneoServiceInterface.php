<?php

namespace App\Services\Torneos\Contracts;

use App\Models\Torneo\Torneo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TorneoServiceInterface
{
    /**
     * Obtener todos los torneos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener torneos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener torneo por ID
     */
    public function getById(int $id, array $with = []): Torneo;

    /**
     * Obtener torneos por temporada
     */
    public function getByTemporada(string $temporada, array $with = []): Collection;

    /**
     * Crear un nuevo torneo
     */
    public function create(array $data): Torneo;

    /**
     * Actualizar un torneo
     */
    public function update(int $id, array $data): Torneo;

    /**
     * Eliminar un torneo
     */
    public function delete(int $id): bool;
}

