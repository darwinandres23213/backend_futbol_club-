<?php

namespace App\Services\Jugadores\Contracts;

use App\Models\Jugador\Asistencia;
use Illuminate\Database\Eloquent\Collection;

interface AsistenciaServiceInterface
{
    /**
     * Obtener todas las asistencias
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener asistencia por ID
     */
    public function getById(int $id, array $with = []): Asistencia;

    /**
     * Obtener asistencias por jugador
     */
    public function getByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Obtener asistencias por fecha
     */
    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Obtener asistencias por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Obtener asistencias por jugador y rango de fechas
     */
    public function getByJugadorRangoFechas(int $jugadorId, \Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear una nueva asistencia
     */
    public function create(array $data): Asistencia;

    /**
     * Actualizar una asistencia
     */
    public function update(int $id, array $data): Asistencia;

    /**
     * Eliminar una asistencia
     */
    public function delete(int $id): bool;
}

