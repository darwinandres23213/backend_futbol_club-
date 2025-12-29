<?php

namespace App\Repositories\Pagos\Contracts;

use App\Models\Pago\PagoJugador;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PagoJugadorRepositoryInterface
{
    /**
     * Obtener todos los pagos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener pagos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar pago por ID
     */
    public function find(int $id, array $with = []): ?PagoJugador;

    /**
     * Buscar pago por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): PagoJugador;

    /**
     * Buscar pagos por jugador
     */
    public function findByJugador(int $jugadorId, array $with = []): Collection;

    /**
     * Buscar pagos por cuota
     */
    public function findByCuota(int $cuotaId, array $with = []): Collection;

    /**
     * Buscar pagos por mes y año
     */
    public function findByMesAnio(int $mes, int $anio, array $with = []): Collection;

    /**
     * Buscar pagos por jugador, mes y año
     */
    public function findByJugadorMesAnio(int $jugadorId, int $mes, int $anio, array $with = []): ?PagoJugador;

    /**
     * Buscar pagos por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Crear un nuevo pago
     */
    public function create(array $data): PagoJugador;

    /**
     * Actualizar un pago
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un pago
     */
    public function delete(int $id): bool;

    /**
     * Buscar pagos con filtros
     */
    public function search(array $filters, array $with = []): Collection;
}

