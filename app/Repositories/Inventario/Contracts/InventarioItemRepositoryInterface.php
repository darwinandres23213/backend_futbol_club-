<?php

namespace App\Repositories\Inventario\Contracts;

use App\Models\Inventario\InventarioItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface InventarioItemRepositoryInterface
{
    /**
     * Obtener todos los items de inventario
     */
    public function all(array $with = []): Collection;

    /**
     * Obtener items paginados
     */
    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Buscar item por ID
     */
    public function find(int $id, array $with = []): ?InventarioItem;

    /**
     * Buscar item por ID o lanzar excepción
     */
    public function findOrFail(int $id, array $with = []): InventarioItem;

    /**
     * Buscar items por categoría
     */
    public function findByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Buscar items por estado
     */
    public function findByEstado(string $estado, array $with = []): Collection;

    /**
     * Buscar items con stock bajo
     */
    public function findStockBajo(int $stockMinimo = 10, array $with = []): Collection;

    /**
     * Crear un nuevo item
     */
    public function create(array $data): InventarioItem;

    /**
     * Actualizar un item
     */
    public function update(int $id, array $data): bool;

    /**
     * Eliminar un item
     */
    public function delete(int $id): bool;

    /**
     * Actualizar stock de un item
     */
    public function updateStock(int $id, int $cantidad): bool;
}

