<?php

namespace App\Repositories\Partidos\Contracts;

use App\Models\Partido\EstadisticaPartido;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

interface EstadisticaPartidoRepositoryInterface
{
    /**
     * Obtener todas las estadísticas
     */
    public function all(array $with = []): Collection;

    /**
     * Buscar estadística por ID
     */
    public function find(int $id, array $with = []): ?EstadisticaPartido;

    /**
     * Buscar estadística por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): EstadisticaPartido;

    /**
     * Buscar estadísticas por partido
     */
    public function findByPartido(int $partidoId, array $with = []): Collection;

    /**
     * Buscar estadísticas por jugador
     */
    public function findByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Buscar estadísticas por jugador con filtro de fechas
     */
    public function findByJugadorRangoFechas(int $jugadorId, ?Carbon $fechaInicio = null, ?Carbon $fechaFin = null, array $with = []): Collection;

    /**
     * Crear una nueva estadística
     */
    public function create(array $data): EstadisticaPartido;

    /**
     * Actualizar una estadística
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar una estadística
     */
    public function delete(int $id): bool;
}

