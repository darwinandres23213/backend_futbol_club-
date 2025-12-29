<?php

namespace App\Repositories\Inventario;

use App\Models\Inventario\InventarioItem;
use App\Repositories\Inventario\Contracts\InventarioItemRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class InventarioItemRepository implements InventarioItemRepositoryInterface
{
    public function __construct(
        private readonly InventarioItem $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->model->with($with)->paginate($perPage);
    }

    public function find(int $id, array $with = []): ?InventarioItem
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): InventarioItem
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function findByCategoria(int $categoriaId, array $with = []): Collection
    {
        return $this->model->with($with)->where('categoria_inventario_id', $categoriaId)->get();
    }

    public function findByEstado(string $estado, array $with = []): Collection
    {
        return $this->model->with($with)->where('estado', $estado)->get();
    }

    public function findStockBajo(int $stockMinimo = 10, array $with = []): Collection
    {
        return $this->model->with($with)->where('stock_actual', '<=', $stockMinimo)->get();
    }

    public function create(array $data): InventarioItem
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = $this->findOrFail($id);
        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = $this->findOrFail($id);
        return $item->delete();
    }

    public function updateStock(int $id, int $cantidad): bool
    {
        $item = $this->findOrFail($id);
        return $item->update(['stock_actual' => $cantidad]);
    }
}

