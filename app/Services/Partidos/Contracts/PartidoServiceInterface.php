<?php

namespace App\Services\Partidos\Contracts;

use App\Models\Partido\Partido;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PartidoServiceInterface
{
    /**
     * Obtener todos los partidos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener partidos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener partido por ID
     */
    public function getById(int $id, array $with = []): Partido;

    /**
     * Obtener partidos por torneo
     */
    public function getByTorneo(int $torneoId, array $with = []): Collection;

    /**
     * Obtener partidos por fecha
     */
    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Obtener partidos por rango de fechas
     */
    public function getByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo partido
     */
    public function create(array $data): Partido;

    /**
     * Actualizar un partido
     */
    public function update(int $id, array $data): Partido;

    /**
     * Eliminar un partido
     */
    public function delete(int $id): bool;
}

