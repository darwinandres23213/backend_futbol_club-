<?php

namespace App\Services\Inventario\Contracts;

use App\Models\Inventario\MovimientoInventario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MovimientoInventarioServiceInterface
{
    /**
     * Obtener todos los movimientos
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener movimientos paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener movimiento por ID
     */
    public function getById(int $id, array $with = []): MovimientoInventario;

    /**
     * Obtener movimientos por item
     */
    public function getByItem(int $itemId, array $with = []): Collection;

    /**
     * Obtener movimientos por usuario
     */
    public function getByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Obtener movimientos por tipo
     */
    public function getByTipo(string $tipo, array $with = []): Collection;

    /**
     * Obtener movimientos por fecha
     */
    public function getByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Obtener movimientos por rango de fechas
     */
    public function getByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo movimiento
     */
    public function create(array $data): MovimientoInventario;

    /**
     * Actualizar un movimiento
     */
    public function update(int $id, array $data): MovimientoInventario;

    /**
     * Eliminar un movimiento
     */
    public function delete(int $id): bool;
}

