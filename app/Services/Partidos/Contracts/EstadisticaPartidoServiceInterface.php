<?php

namespace App\Services\Partidos\Contracts;

use App\Models\Partido\EstadisticaPartido;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

interface EstadisticaPartidoServiceInterface
{
    /**
     * Obtener todas las estadísticas
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener estadística por ID
     */
    public function getById(int $id, array $with = []): EstadisticaPartido;

    /**
     * Obtener estadísticas por partido
     */
    public function getByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Obtener estadísticas por jugador
     */
    public function getByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Obtener estadísticas por jugador con filtro de fechas
     */
    public function getByJugadorRangoFechas(int $jugadorId, ?Carbon $fechaInicio = null, ?Carbon $fechaFin = null, array $with = []): Collection;

    /**
     * Crear una nueva estadística
     */
    public function create(array $data): EstadisticaPartido;

    /**
     * Actualizar una estadística
     */
    public function update(int $id, array $data): EstadisticaPartido;

    /**
     * Eliminar una estadística
     */
    public function delete(int $id): bool;
}

