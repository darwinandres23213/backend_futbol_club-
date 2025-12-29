<?php

namespace App\Repositories\Jugadores\Contracts;

use App\Models\Jugador\Asistencia;
use Illuminate\Database\Eloquent\Collection;

interface AsistenciaRepositoryInterface
{
    /**
     * Obtener todas las asistencias
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar asistencia por ID
     */
    public function find(int $id, array $with = []): ?Asistencia;

    /**
     * Buscar asistencia por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): Asistencia;

    /**
     * Buscar asistencias por jugador
     */
    public function findByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Buscar asistencias por fecha
     */
    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Buscar asistencias por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Buscar asistencias por jugador y rango de fechas
     */
    public function findByJugadorRangoFechas(int $jugadorId, \Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear una nueva asistencia
     */
    public function create(array $data): Asistencia;

    /**
     * Actualizar una asistencia
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una asistencia
     */
    public function delete(int $id): bool;
}

