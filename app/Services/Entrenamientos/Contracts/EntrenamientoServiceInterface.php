<?php

namespace App\Services\Entrenamientos\Contracts;

use App\Models\Entrenamiento\Entrenamiento;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EntrenamientoServiceInterface
{
    /**
     * Obtener todos los entrenamientos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener entrenamientos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener entrenamiento por ID
     */
    public function getById(int $id, array $with = []): Entrenamiento;

    /**
     * Obtener entrenamientos por equipo
     */
    public function getByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Obtener entrenamientos por entrenador
     */
    public function getByEntrenador(int $entrenadorId, array $with = []): Collection;

    /**
     * Obtener entrenamientos por cancha
     */
    public function getByCancha(int $canchaId, array $with = []): Collection;

    /**
     * Obtener entrenamientos por fecha
     */
    public function getByFecha(string $fecha, array $with = []): Collection;

    /**
     * Obtener entrenamientos por rango de fechas
     */
    public function getByRangoFechas(string $fechaInicio, string $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo entrenamiento
     */
    public function create(array $data): Entrenamiento;

    /**
     * Actualizar un entrenamiento
     */
    public function update(int $id, array $data): Entrenamiento;

    /**
     * Eliminar un entrenamiento
     */
    public function delete(int $id): bool;
}

