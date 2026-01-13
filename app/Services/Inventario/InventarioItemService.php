<?php

namespace App\Services\Inventario;

use App\Models\Inventario\InventarioItem;
use App\Repositories\Inventario\Contracts\InventarioItemRepositoryInterface;
use App\Services\Inventario\Contracts\InventarioItemServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class InventarioItemService implements InventarioItemServiceInterface
{
    public function __construct(
        private readonly InventarioItemRepositoryInterface $inventarioItemRepository
    ) {
    }

    public function getAll(array $with = []): Collection
    {
        $defaultWith = ['categoriaInventario'];
        $with = array_merge($defaultWith, $with);
        return $this->inventarioItemRepository->all($with);
    }

    public function getPaginated(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $defaultWith = ['categoriaInventario'];
        $with = array_merge($defaultWith, $with);
        return $this->inventarioItemRepository->paginate($perPage, $with);
    }

    public function getById(int $id, array $with = []): InventarioItem
    {
        return $this->inventarioItemRepository->findOrFail($id, $with);
    }

    public function getByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->inventarioItemRepository->findByCategoria($categoriaId, $with);
    }

    public function getByEstado(string $estado, array $with = []): Collection
    {
        return $this->inventarioItemRepository->findByEstado($estado, $with);
    }

    public function getStockBajo(int $stockMinimo = 10, array $with = []): Collection
    {
        return $this->inventarioItemRepository->findStockBajo($stockMinimo, $with);
    }

    public function create(array $data): InventarioItem
    {
        // Validar que el stock no sea negativo
        if (isset($data['stock_actual']) && $data['stock_actual'] < 0) {
            throw new \InvalidArgumentException('El stock no puede ser negativo');
        }

        return $this->inventarioItemRepository->create($data);
    }

    public function update(int $id, array $data): InventarioItem
    {
        // Validar que el stock no sea negativo
        if (isset($data['stock_actual']) && $data['stock_actual'] < 0) {
            throw new \InvalidArgumentException('El stock no puede ser negativo');
        }

        $this->inventarioItemRepository->update($id, $data);
        return $this->inventarioItemRepository->findOrFail($id);
    }

    public function delete(int $id): bool
    {
        return $this->inventarioItemRepository->delete($id);
    }

    public function updateStock(int $id, int $cantidad): InventarioItem
    {
        if ($cantidad < 0) {
            throw new \InvalidArgumentException('El stock no puede ser negativo');
        }

        $this->inventarioItemRepository->updateStock($id, $cantidad);
        return $this->inventarioItemRepository->findOrFail($id);
    }
}

