<?php

namespace App\Repositories\Entrenamientos\Contracts;

use App\Models\Entrenamiento\Entrenamiento;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EntrenamientoRepositoryInterface
{
    /**
     * Obtener todos los entrenamientos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener entrenamientos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar entrenamiento por ID
     */
    public function find(int $id, array $with = []): ?Entrenamiento;

    /**
     * Buscar entrenamiento por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Entrenamiento;

    /**
     * Buscar entrenamientos por equipo
     */
    public function findByEquipo(int $equipoId, array $with = []): Collection;

    /**
     * Buscar entrenamientos por entrenador
     */
    public function findByEntrenador(int $entrenadorId, array $with = []): Collection;

    /**
     * Buscar entrenamientos por cancha
     */
    public function findByCancha(int $canchaId, array $with = []): Collection;

    /**
     * Buscar entrenamientos por fecha
     */
    public function findByFecha(string $fecha, array $with = []): Collection;

    /**
     * Buscar entrenamientos por rango de fechas
     */
    public function findByRangoFechas(string $fechaInicio, string $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo entrenamiento
     */
    public function create(array $data): Entrenamiento;

    /**
     * Actualizar un entrenamiento
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un entrenamiento
     */
    public function delete(int $id): bool;
}

