<?php

namespace App\Services\Inventario\Contracts;

use App\Models\Inventario\InventarioItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface InventarioItemServiceInterface
{
    /**
     * Obtener todos los items de inventario
     */
    public function getAll(array $with = []): Collection;

    /**
     * Obtener items paginados
     */
    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator;

    /**
     * Obtener item por ID
     */
    public function getById(int $id, array $with = []): InventarioItem;

    /**
     * Obtener items por categoría
     */
    public function getByCategoria(int $categoriaId, array $with = []): Collection;

    /**
     * Obtener items por estado
     */
    public function getByEstado(string $estado, array $with = []): Collection;

    /**
     * Obtener items con stock bajo
     */
    public function getStockBajo(int $stockMinimo = 10, array $with = []): Collection;

    /**
     * Crear un nuevo item
     */
    public function create(array $data): InventarioItem;

    /**
     * Actualizar un item
     */
    public function update(int $id, array $data): InventarioItem;

    /**
     * Eliminar un item
     */
    public function delete(int $id): bool;

    /**
     * Actualizar stock de un item
     */
    public function updateStock(int $id, int $cantidad): InventarioItem;
}

