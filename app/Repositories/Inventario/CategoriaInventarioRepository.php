<?php

namespace App\Repositories\Inventario;

use App\Models\Inventario\CategoriaInventario;
use App\Repositories\Inventario\Contracts\CategoriaInventarioRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoriaInventarioRepository implements CategoriaInventarioRepositoryInterface
{
    public function __construct(
        private readonly CategoriaInventario $model
    ) {
    }

    public function all(array $with = []): Collection
    {
        return $this->model->with($with)->get();
    }

    public function find(int $id, array $with = []): ?CategoriaInventario
    {
        return $this->model->with($with)->find($id);
    }

    public function findOrFail(int $id, array $with = []): CategoriaInventario
    {
        return $this->model->with($with)->findOrFail($id);
    }

    public function create(array $data): CategoriaInventario
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $categoria = $this->findOrFail($id);
        return $categoria->update($data);
    }

    public function delete(int $id): bool
    {
        $categoria = $this->findOrFail($id);
        return $categoria->delete();
    }
}

