<?php

namespace App\Repositories\Partidos\Contracts;

use App\Models\Partido\Partido;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PartidoRepositoryInterface
{
    /**
     * Obtener todos los partidos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener partidos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar partido por ID
     */
    public function find(int $id, array $with = []): ?Partido;

    /**
     * Buscar partido por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Partido;

    /**
     * Buscar partidos por torneo
     */
    public function findByTorneo(int $torneoId, array $with = []): Collection;

    /**
     * Buscar partidos por fecha
     */
    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Buscar partidos por rango de fechas
     */
    public function findByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo partido
     */
    public function create(array $data): Partido;

    /**
     * Actualizar un partido
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un partido
     */
    public function delete(int $id): bool;
}

