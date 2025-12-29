<?php

namespace App\Services\Pagos\Contracts;

use App\Models\Pago\PagoJugador;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PagoJugadorServiceInterface
{
    /**
     * Obtener todos los pagos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener pagos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener pago por ID
     */
    public function getById(int $id, array $with = []): PagoJugador;

    /**
     * Obtener pagos por jugador
     */
    public function getByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Obtener pagos por cuota
     */
    public function getByCuota(int $cuotaId, array $with = []): Collection;

    /**
     * Obtener pagos por mes y año
     */
    public function getByMesAnio(int $mes, int $anio, array $with = []): Collection;

    /**
     * Obtener pago por jugador, mes y año
     */
    public function getByJugadorMesAnio(int $jugadorId, int $mes, int $anio, array $with = []): ?PagoJugador;

    /**
     * Obtener pagos por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Crear un nuevo pago
     */
    public function create(array $data): PagoJugador;

    /**
     * Actualizar un pago
     */
    public function update(int $id, array $data): PagoJugador;

    /**
     * Eliminar un pago
     */
    public function delete(int $id): bool;

    /**
     * Buscar pagos con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

