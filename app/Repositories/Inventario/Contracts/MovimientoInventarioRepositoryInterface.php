<?php

namespace App\Repositories\Inventario\Contracts;

use App\Models\Inventario\MovimientoInventario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface MovimientoInventarioRepositoryInterface
{
    /**
     * Obtener todos los movimientos
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener movimientos paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar movimiento por ID
     */
    public function find(int $id, array $with = []): ?MovimientoInventario;

    /**
     * Buscar movimiento por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): MovimientoInventario;

    /**
     * Buscar movimientos por item
     */
    public function findByItem(int $itemId, array $with = []): Collection;

    /**
     * Buscar movimientos por usuario
     */
    public function findByUsuario(int $usuarioId, array $with = []): Collection;

    /**
     * Buscar movimientos por tipo
     */
    public function findByTipo(string $tipo, array $with = []): Collection;

    /**
     * Buscar movimientos por fecha
     */
    public function findByFecha(\Carbon\Carbon $fecha, array $with = []): Collection;

    /**
     * Buscar movimientos por rango de fechas
     */
    public function findByRangoFechas(\Carbon\Carbon $fechaInicio, \Carbon\Carbon $fechaFin, array $with = []): Collection;

    /**
     * Crear un nuevo movimiento
     */
    public function create(array $data): MovimientoInventario;

    /**
     * Actualizar un movimiento
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un movimiento
     */
    public function delete(int $id): bool;
}

